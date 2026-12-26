<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

use Anthropic\Core\SecureFs\Os;

/**
 * One spawned process and what it started.
 *
 * @phpstan-type Proc array{ppid: int, session: int, start: string, over: bool}
 *
 * @internal
 */
final class Child
{
    private const LINUX = 'Linux' === PHP_OS_FAMILY;

    /** It makes the child the leader of a session and a group of its own, and then becomes the program. */
    private const SETSID = ['/usr/bin/setsid', '/bin/setsid'];
    private const SIGKILL = 9;
    private const SIGPIPE = 13;

    /** In seconds. How long a process outside the group may hold the pipes open after the child has exited. */
    private const DRAIN = 2.0;

    /** How long what got SIGKILL has to disappear before the call returns without it. */
    private const REAP = 2.0;

    /** How often that wait looks whether they are gone. */
    private const POLL = 0.02;

    /** How long the listing may take where it needs a process of its own. */
    private const PS = 0.5;

    /** True from the moment the child itself is known to be gone, even if something else still holds its pipes. */
    public bool $exited = false;

    /** A stop has begun. It runs once. */
    public bool $stopped = false;
    public ?int $exitCode = null;
    public ?int $signal = null;

    /** @var \SplObjectStorage<self, true>|null */
    private static ?\SplObjectStorage $live = null;

    /** @var resource */
    private $process;
    private int $pid;
    private int $owner;
    private bool $leads;
    private float $exitedAt = 0.0;

    /** @var array<int, resource> our ends: 0 is the child's stdin, 1 its stdout, 2 its stderr */
    private array $pipes = [];
    private string $input = '';

    /** @var array<int, string> what the sweep signaled: pid => start */
    private array $found = [];

    /** @var resource|null kills the group once this process is gone */
    private $watchdog;

    /**
     * @param array<string, string> $env
     * @param bool $isSession stdin is a pipe, and a stop also finds what has left the group. Else stdin is empty.
     * @param array<int, \Closure(string): void> $takes Who gets stdout (1) and stderr (2). The rest is dropped.
     */
    public function __construct(
        Program $program,
        Args $args,
        array $env,
        string $cwd,
        private readonly bool $isSession,
        public array $takes = [],
    ) {
        $name = $program->name;
        if ('Windows' === PHP_OS_FAMILY) {
            throw SecureProcessException::cannotStart($name, detail: 'Windows is not supported');
        }
        if (!function_exists('posix_kill')) {
            throw SecureProcessException::cannotStart($name, detail: 'a stop needs ext-posix');
        }
        clearstatcache(true);
        // Looked at first, because setsid reports a failure as exit 127, and so does PHP where it has no posix_spawn.
        if (!is_dir($cwd)) {
            throw SecureProcessException::cannotStart($name, detail: 'the working directory is missing');
        }
        if (!Programs::isExecutableFile($program->file)) {
            throw SecureProcessException::cannotStart($name, file_exists($program->file) ? 'EACCES' : 'ENOENT');
        }
        $setsid = array_slice(array_filter(self::SETSID, Programs::isExecutableFile(...)), 0, 1);
        $spec = [$isSession ? ['pipe', 'r'] : ['null'], ['pipe', 'w'], ['pipe', 'w']];
        // PHP opens files and sockets without close-on-exec and cannot close them in the child. So each number is
        // covered with /dev/null.
        $open = Os::ignore(null, static fn () => scandir(is_dir('/proc/self/fd') ? '/proc/self/fd' : '/dev/fd'));
        if (null === $open) {
            $detail = 'covering the open files needs /proc/self/fd or /dev/fd';

            throw SecureProcessException::cannotStart($name, detail: $detail);
        }
        $inherited = array_filter(array_map(intval(...), $open), static fn (int $fd) => $fd > 2);
        $spec += array_fill_keys($inherited, fopen('/dev/null', 'r'));
        // Only the array form never means a shell.
        $command = [...$setsid, $program->file, ...$args->list];
        // Of a map PHP leaves out a variable whose value is empty.
        $pairs = array_map(static fn (int|string $name, string $value) => $name.'='.$value, array_keys($env), $env);
        // PHP ignores SIGPIPE, and a child inherits that: the first program of "yes | head" then ends with a complaint,
        // or not at all. Only ext-pcntl can change it.
        $handler = function_exists('pcntl_signal') ? pcntl_signal_get_handler(self::SIGPIPE) : null;
        null === $handler || pcntl_signal(self::SIGPIPE, \SIG_DFL);

        try {
            // @phpstan-ignore argument.type, argument.type
            $warning = Os::warningOf(fn () => proc_open($command, $spec, $this->pipes, $cwd, $pairs), $process);
        } finally {
            // The extension does not know what PHP itself has set, and calls that the default.
            // @phpstan-ignore argument.type
            null === $handler || pcntl_signal(self::SIGPIPE, \SIG_DFL === $handler ? \SIG_IGN : $handler);
        }
        if (!is_resource($process)) {
            // PHP's warning ends with the system's words for the error, which hold no path.
            $fact = substr((string) $warning, (int) strrpos((string) $warning, ': ') + 2);

            throw SecureProcessException::cannotStart($name, '' === $fact ? null : $fact);
        }
        $this->process = $process;
        $this->owner = (int) getmypid();
        $this->leads = [] !== $setsid;
        foreach ($this->pipes as $pipe) {
            stream_set_blocking($pipe, false);
        }
        if (null === self::$live) {
            self::$live = new \SplObjectStorage;
            // The children have a session of their own, so the end of the host does not reach them by itself. The exit
            // hook stops them, and the watchdogs do if a signal kills the host: a signal handler would change what the
            // signal does to it.
            register_shutdown_function(static function (): void {
                $children = [...self::$live ?? []];
                self::sweepAll($children, [] !== $children);
                foreach ($children as $child) {
                    $child->endWatchdog();
                }
            });
        }
        self::$live[$this] = true;
        $this->look();
        if (!$this->exited) {
            // Its stdin ends once this process and its forked copies have, whatever ends them. Until then the resource
            // keeps the pipe open. It keeps the output open too, because a pipe that nobody reads ends a writer with
            // SIGPIPE, and the shell that started it then goes on.
            $script = 'read _; kill -KILL -$0 || kill -KILL $0';
            $command = [...$setsid, '/bin/sh', '-c', $script, (string) $this->pid];
            $spec = [['pipe', 'r'], $this->pipes[1], $this->pipes[2]] + $spec;
            // @phpstan-ignore argument.type
            $this->watchdog = Os::ignore(null, static fn () => proc_open($command, $spec, $pipes, '/', []));
        }
    }

    public static function now(): float
    {
        return hrtime(true) / 1e9;
    }

    public function write(string $input): void
    {
        $this->input .= $input;
    }

    /**
     * Reads until done says so, until the child is gone and its pipes have ended, or until the time is up.
     *
     * @param \Closure(): bool $done
     * @param float $end on the clock of now
     */
    public function readUntil(\Closure $done, float $end): void
    {
        while (!$done() && !$this->exited && self::now() < $end) {
            $this->step($end - self::now());
        }
        // What the child wrote last is still in the pipes, and they end once it is read. Only a process that no sweep
        // finds can keep them open.
        $drain = min($end, $this->exitedAt + self::DRAIN);
        while (!$done() && [] !== array_diff_key($this->pipes, [0 => true]) && self::now() < $drain) {
            $this->step(self::POLL);
        }
    }

    /**
     * Waits for at most that long for something to read or write, does it, and looks whether the child is still there.
     *
     * @return int how many bytes were read
     */
    public function step(float $seconds): int
    {
        $read = array_diff_key($this->pipes, [0 => true]);
        $write = '' !== $this->input && isset($this->pipes[0]) ? [$this->pipes[0]] : [];
        $except = null;
        $got = 0;
        // The exit of a child wakes nobody up here, so the wait is short. The end of the pipes does.
        $seconds = max(0.0, min($seconds, self::POLL));
        if ([] === $read && [] === $write) {
            // The pipes have ended, so the exit is a matter of a moment.
            usleep((int) (min($seconds, 0.001) * 1e6));
        } elseif ((int) @stream_select($read, $write, $except, 0, (int) ($seconds * 1e6)) > 0) {
            foreach ($read as $pipe) {
                $number = (int) array_search($pipe, $this->pipes, true);
                $chunk = (string) fread($pipe, 65536);
                if ('' !== $chunk) {
                    $got += strlen($chunk);
                    isset($this->takes[$number]) && ($this->takes[$number])($chunk);
                } elseif (feof($pipe)) {
                    fclose($pipe);
                    unset($this->pipes[$number]);
                }
            }
            foreach ($write as $pipe) {
                // 0: the pipe filled up again. Null: nobody reads it any more, so the rest has nowhere to go. Kept, it
                // would make every wait end at once.
                $wrote = Os::ignore(null, fn () => fwrite($pipe, $this->input));
                $this->input = null === $wrote ? '' : substr($this->input, $wrote);
            }
        }
        $this->look();

        return $got;
    }

    /** Only the first answer after the exit says how it ended, so it is kept. */
    public function look(): void
    {
        if ($this->exited) {
            return;
        }
        // A forked copy of the host is not the parent of the child and gets "not running". So a stop there finds
        // nothing left: it neither waits nor reads from the pipes, which the host still uses.
        $status = proc_get_status($this->process);
        $this->pid = $status['pid'];
        if ($status['running']) {
            return;
        }
        $this->exited = true;
        $this->exitedAt = self::now();
        $this->signal = $status['signaled'] ? $status['termsig'] : null;
        $this->exitCode = $status['signaled'] || $status['exitcode'] < 0 ? null : $status['exitcode'];
        $this->stopTree();
    }

    /** Stops the child and what it started, any number of times. */
    public function stop(): void
    {
        $this->look();
        $this->stopTree();
        // The pipes stay open until the end: a writer would die of a broken pipe, and the shell that started it would
        // go on.
        foreach ($this->pipes as $pipe) {
            fclose($pipe);
        }
        $this->pipes = [];
    }

    /**
     * A listing misses what starts while it is made. So on Linux another one follows until it adds nothing, because a
     * process that got SIGKILL starts no more.
     *
     * @param list<self> $children
     */
    private static function sweepAll(array $children, bool $lists): void
    {
        $end = self::now() + self::REAP;
        do {
            $table = $lists ? self::processTable() : [];
            $more = array_filter($children, static fn (self $child) => $child->sweep($table));
        } while ([] !== $more && self::LINUX && self::now() < $end);
    }

    /**
     * Sends SIGKILL to the group and to every process in the table that descends from the leader or (Linux) is in its
     * session. For a Session, returns whether one of them is new.
     *
     * @param array<int, Proc> $table
     */
    private function sweep(array $table): bool
    {
        // After a fork of the host the child belongs to the process that started it, and only that one may end it.
        if ($this->owner !== getmypid()) {
            return false;
        }
        $leader = $this->pid;
        // Until the leader is reaped the number is ours. After that it stays reserved while its group or its session
        // has members, so a process that answers to it now is a stranger.
        if ($this->exited && self::send($leader, 0)) {
            return false;
        }
        // Between the start and the call of setsid the child is still in the group of this process.
        $grouped = $this->leads && in_array(posix_getpgid($leader), [$leader, false], true);
        $found = [];
        do {
            $before = count($found);
            foreach ($table as $pid => $proc) {
                if (isset($found[$proc['ppid']]) || $proc['ppid'] === $leader || $proc['session'] === $leader) {
                    $found[$pid] = $proc['start'];
                }
            }
        } while (count($found) !== $before);
        $before = $this->found;
        $this->found = $found + $before;
        // To each by its own number as well, or one that leaves the group right after the listing would get none.
        $targets = array_keys($found);
        if ($grouped) {
            array_unshift($targets, -$leader);
        } elseif (!$this->exited) {
            array_unshift($targets, $leader);
        }
        // One that belongs to another user does not count: it goes on, and so would the listings.
        $sent = array_filter($targets, static fn (int $pid) => self::send($pid, self::SIGKILL) || !self::send($pid, 0));

        return $this->isSession && [] !== array_diff_key(array_intersect_key($found, array_flip($sent)), $before);
    }

    private function stopTree(): void
    {
        if ($this->stopped) {
            return;
        }
        $this->stopped = true;
        // Once a parent is gone, nothing leads to a child that left the group, and a ps has nothing to go by. Without a
        // group the listing is all there is.
        $lists = ($this->isSession || !$this->leads) && (self::LINUX || !$this->exited);
        self::sweepAll([$this], $lists);
        // So that the leader and what was listed are gone when the call returns. A process that is stuck in the kernel
        // does not die on time, and the caller's time limit still has to hold.
        for ($end = self::now() + self::REAP; $this->left() && self::now() < $end;) {
            $this->step(self::POLL);
        }
        unset(self::$live[$this]);
        $this->endWatchdog();
    }

    private function endWatchdog(): void
    {
        // A forked copy of the host has the resource too.
        if (null === $this->watchdog || $this->owner !== getmypid()) {
            return;
        }
        proc_terminate($this->watchdog, self::SIGKILL);
        // proc_close has no time limit.
        for ($end = self::now() + self::REAP; proc_get_status($this->watchdog)['running'] && self::now() < $end;) {
            usleep(100);
        }
    }

    /** Whether the leader, or something that the sweep signaled, is still running. */
    private function left(): bool
    {
        foreach ($this->found as $pid => $start) {
            // A process that has ended answers to signal 0 until it is reaped, and in a container nobody may ever reap
            // it. So Linux looks at the state.
            $proc = self::LINUX ? self::readProc($pid) : null;
            if (self::LINUX ? $start === ($proc['start'] ?? null) && !$proc['over'] : self::send($pid, 0)) {
                return true;
            }
        }

        return !$this->exited || (!self::LINUX && $this->leads && self::send(-$this->pid, 0));
    }

    /**
     * start tells a process from a later one with the same pid. over: it has ended and only waits to be reaped.
     *
     * @return Proc|null null: it is gone
     */
    private static function readProc(int $pid): ?array
    {
        $stat = Os::ignore(null, static fn () => file_get_contents("/proc/{$pid}/stat"));
        if (null === $stat || '' === $stat) {
            return null;
        }
        // The name, in brackets, can hold anything. After the last bracket come the state, the parent, the group and
        // the session. The start time is the 20th.
        $fields = explode(' ', substr($stat, (int) strrpos($stat, ')') + 2));

        return [
            'ppid' => (int) $fields[1],
            'session' => (int) $fields[3],
            'start' => $fields[19],
            'over' => 'Z' === $fields[0] || 'X' === $fields[0],
        ];
    }

    /** @return array<int, Proc> every process of the system, by pid */
    private static function processTable(): array
    {
        $table = [];
        if (self::LINUX) {
            // A /proc that was mounted for another pid namespace has other numbers for the same processes, so a signal
            // would go to a stranger.
            $own = Os::ignore(null, static fn () => readlink('/proc/self')) === (string) getmypid();
            foreach ($own ? scandir('/proc') ?: [] : [] as $name) {
                if ((int) $name > 0 && null !== $proc = self::readProc((int) $name)) {
                    $table[(int) $name] = $proc;
                }
            }

            return $table;
        }
        // Some ps read "pid=,ppid=" as one column with a heading, so each has its own -o.
        $command = ['/bin/ps', '-A', '-o', 'pid=', '-o', 'ppid=', '-o', 'lstart='];
        $ps = @proc_open($command, [['null'], ['pipe', 'w'], ['null']], $pipes, '/', ['LC_ALL' => 'C', 'TZ' => 'UTC']);
        if (!is_resource($ps)) {
            return [];
        }
        stream_set_blocking($pipes[1], false);
        $text = '';
        for ($end = self::now() + self::PS; !feof($pipes[1]) && self::now() < $end;) {
            $read = [$pipes[1]];
            $none = null;
            if ((int) @stream_select($read, $none, $none, 0, (int) (self::POLL * 1e6)) > 0) {
                $text .= fread($pipes[1], 65536);
            }
        }
        fclose($pipes[1]);
        proc_terminate($ps, self::SIGKILL);
        proc_close($ps);
        preg_match_all('/^\s*(\d+)\s+(\d+)\s+(.+)$/m', $text, $rows, PREG_SET_ORDER);
        foreach ($rows as [, $pid, $ppid, $start]) {
            $table[(int) $pid] = [
                'ppid' => (int) $ppid,
                'session' => -1,
                'start' => $start,
                'over' => false,
            ];
        }

        return $table;
    }

    /** False: it did not get the signal. With 0, which only asks: nobody is there. */
    private static function send(int $pid, int $signal): bool
    {
        // 0 is this process's own group, 1 is init, -1 is everything this user runs.
        if (abs($pid) <= 1) {
            return false;
        }

        // 1 is EPERM: somebody is there, and belongs to another user.
        return posix_kill($pid, $signal) || (0 === $signal && 1 === posix_get_last_error());
    }
}
