<?php

namespace Tests\Core\SecureProcess;

use Anthropic\Core\SecureFs\ReplacedFiles;
use Anthropic\Core\SecureFs\Root;
use Anthropic\Core\SecureFs\SubprocessPath;
use Anthropic\Core\SecureFs\TrustedPath;
use Anthropic\Core\SecureProcess\Args;
use Anthropic\Core\SecureProcess\Env;
use Anthropic\Core\SecureProcess\ErrorCode;
use Anthropic\Core\SecureProcess\Exchange;
use Anthropic\Core\SecureProcess\Program;
use Anthropic\Core\SecureProcess\Programs;
use Anthropic\Core\SecureProcess\RunResult;
use Anthropic\Core\SecureProcess\SecureProcess;
use Anthropic\Core\SecureProcess\SecureProcessException;
use Anthropic\Core\SecureProcess\Session;
use Anthropic\Core\SecureProcess\Truncated;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\Core\SecureFs\RunCase as FileSystemCase;

/**
 * @internal
 */
#[CoversNothing]
class SecureProcessTest extends TestCase
{
    private static ?RunCase $runner = null;
    private string $base;

    /** @var list<Session> */
    private array $sessions = [];

    public static function tearDownAfterClass(): void
    {
        self::$runner?->close();
        self::$runner = null;

        parent::tearDownAfterClass();
    }

    protected function setUp(): void
    {
        parent::setUp();

        // The tests read /proc and have only been run on Linux.
        if ('Linux' !== PHP_OS_FAMILY) {
            $this->markTestSkipped('only on Linux');
        }
        $this->base = FileSystemCase::makeTempDir('secure-process-');
    }

    protected function tearDown(): void
    {
        foreach ($this->sessions as $session) {
            $session->close();
        }
        // It also runs after a skip in setUp.
        if (isset($this->base)) {
            FileSystemCase::removeTree($this->base);
        }

        parent::tearDown();
    }

    /** @param array{requires?: list<string>} $case */
    #[Test]
    #[DataProvider('cases')]
    public function testCase(string $area, array $case): void
    {
        $unmet = ['argv0', ...(function_exists('pcntl_signal') ? [] : ['sigpipe'])];
        foreach (array_intersect($case['requires'] ?? [], $unmet) as $need) {
            $this->markTestSkipped('needs '.$need);
        }
        self::$runner ??= new RunCase;

        [$got, $want] = self::$runner->run($area, $case);

        $this->assertSame($want, $got);
    }

    /** @return iterable<string, array{string, array<string, mixed>}> */
    public static function cases(): iterable
    {
        foreach (['args', 'env', 'programs', 'clean', 'marker'] as $area) {
            foreach (RunCase::table()[$area] as $case) {
                /** @var string $name */
                $name = $case['name'];

                yield $area.': '.$name => [$area, $case];
            }
        }
    }

    #[Test]
    public function testWhatPathForSubprocessReturnsIsAWorkingDirectoryOrAnArgument(): void
    {
        $this->plant('work/tool', 'true');
        $root = Root::at(TrustedPath::trust($this->base), ReplacedFiles::OwnerOnly);
        $work = $root->pathForSubprocess('work');
        $tool = $root->pathForSubprocess('work/tool');

        $result = $this->runBasic($this->script('pwd; echo "$1"'), Args::of('{}', $tool), cwd: $work);

        $this->assertEquals(new RunResult('ok', "{$this->base}/work\n{$this->base}/work/tool\n"), $result);
    }

    #[Test]
    public function testAnExpectedExitCodeComesBackAsTheCallersWordAndAnyOtherThrowsWithATerminalSafeStderr(): void
    {
        $program = $this->script('printf "\033[31mproblem\n" >&2; exit "$1"');
        $exits = [0 => 'found', 1 => 'nothing'];

        $result = $this->runBasic($program, Args::of('1'), exits: $exits);
        $error = $this->failure(fn () => $this->runBasic($program, Args::of('3'), exits: $exits));

        $this->assertEquals(new RunResult('nothing', ''), $result);
        $this->assertSame(ErrorCode::UnexpectedExit, $error->errorCode);
        $this->assertSame('script ended with an exit code that is not expected (3)', $error->getMessage());
        $this->assertSame(3, $error->exitCode);
        $this->assertSame("problem\n", $error->stderr);
    }

    #[Test]
    public function testTheEndByASignalIsNotAnExitCode(): void
    {
        $error = $this->failure(fn () => $this->runBasic($this->script('kill -KILL $$')));

        $this->assertSame(ErrorCode::Killed, $error->errorCode);
        $this->assertStringContainsString('(9)', $error->getMessage());
    }

    #[Test]
    #[RequiresPhpExtension('pcntl')]
    public function testALostExitStatusIsKilledAndNotASuccess(): void
    {
        $program = $this->script('exit 1');
        pcntl_signal(SIGCHLD, SIG_IGN);

        try {
            $error = $this->failure(fn () => $this->runBasic($program, exits: [0 => 'found', 1 => 'nothing']));
        } finally {
            pcntl_signal(SIGCHLD, SIG_DFL);
        }

        $this->assertSame(ErrorCode::Killed, $error->errorCode);
        $this->assertStringEndsWith('(unknown)', $error->getMessage());
    }

    #[Test]
    public function testAChildProcessThatRunStartsReadsNothingFromStdin(): void
    {
        $result = $this->runBasic(self::anywhere()->at('/bin/cat'));

        $this->assertEquals(new RunResult('ok', ''), $result);
    }

    #[Test]
    public function testAtTheTimeLimitTheChildAndItsChildrenAreGoneAndTheErrorHasWhatWasReadTerminalSafe(): void
    {
        $program = $this->script('/bin/sleep 60 & printf "\033[31m$!\n"; wait');

        $error = $this->failure(fn () => $this->runBasic($program, timeout: 5.0));

        $this->assertSame(ErrorCode::TimedOut, $error->errorCode);
        $this->assertMatchesRegularExpression('/^\d+\n$/D', $error->output);
        $this->assertGone((int) $error->output);
    }

    #[Test]
    public function testAtTheCapTheChildIsStoppedAndTheResultHasAHeadAndNoStdout(): void
    {
        $program = $this->script('echo $$ > pid; while :; do echo 123456789; done');

        $cut = $this->runBasic($program, maxBytes: 15);

        $this->assertEquals(new Truncated("123456789\n12345"), $cut);
        $this->assertFalse(self::isRunning((int) $this->written('pid')));
    }

    #[Test]
    public function testAfterTheExitOfTheChildItsOutputIsReadToTheEndOfThePipesForAtMost2SAndNeverPastTheTimeLimit(): void
    {
        $this->needs('setsid');
        $program = $this->script(<<<'SH'
            setsid /bin/sh -c 'echo $$ > "$0"; while kill -0 "$1" 2> /dev/null; do /bin/sleep 0.01; done
            echo late; exec /bin/sleep 30' "$1" $$ & until [ -s "$1" ]; do /bin/sleep 0.01; done; echo bye
            SH);

        $result = $this->runBasic($program, Args::of('one'));
        $start = hrtime(true);
        $error = $this->failure(fn () => $this->runBasic($program, Args::of('two'), timeout: 1.0));
        $took = (hrtime(true) - $start) / 1e9;
        // On a slow machine the second background process can be gone already, or its file missing.
        $this->runBasic($this->script('kill -KILL $(cat one two); true'));

        $this->assertEquals(new RunResult('ok', "bye\nlate\n"), $result);
        $this->assertSame(ErrorCode::TimedOut, $error->errorCode);
        $this->assertLessThan(2.0, $took);
    }

    #[Test]
    public function testAMissingWorkingDirectoryIsToldApartFromAMissingProgram(): void
    {
        $program = $this->script('true');
        $missing = TrustedPath::trust($this->base.'/missing');

        $noDirectory = $this->failure(fn () => $this->runBasic($program, cwd: $missing));
        unlink($this->base.'/bin/script');
        $noProgram = $this->failure(fn () => $this->runBasic($program));

        $this->assertSame(ErrorCode::CannotStart, $noDirectory->errorCode);
        $this->assertSame(ErrorCode::CannotStart, $noProgram->errorCode);
        $this->assertStringContainsString('the working directory is missing', $noDirectory->getMessage());
        $this->assertStringNotContainsString('the working directory is missing', $noProgram->getMessage());
    }

    #[Test]
    public function testATimeLimitClosesTheSessionAndStopsWhatTheShellStartedAlsoOutsideItsGroup(): void
    {
        $this->needs('setsid');
        $session = $this->shell(Env::hostWithout([]));
        $input = 'setsid /bin/sh -c \'setsid /bin/sleep 60 & printf "\033[31m$!\n"; wait\' & wait'."\n";

        $error = $this->failure(fn () => $this->ask($session, $input, 5.0));
        $next = $this->failure(fn () => $this->ask($session, ''));

        $this->assertSame(ErrorCode::TimedOut, $error->errorCode);
        $this->assertMatchesRegularExpression('/^\d+\n$/D', $error->output);
        $this->assertFalse(self::isRunning((int) $error->output));
        $this->assertTrue($session->closed());
        $this->assertSame(ErrorCode::Closed, $next->errorCode);
    }

    #[Test]
    public function testAShellThatEndsInTheMiddleOfAnExchangeIsAnErrorWithWhatItSaid(): void
    {
        $session = $this->shell();

        $input = 'printf "a\033[31mb\n"; printf "c\033[31md\n" >&2; exit 3'."\n";
        $error = $this->failure(fn () => $this->ask($session, $input));
        $killed = $this->failure(fn () => $this->ask($this->shell(), "echo out; kill -KILL \$\$\n"));

        $this->assertSame(ErrorCode::UnexpectedExit, $error->errorCode);
        $this->assertSame(3, $error->exitCode);
        $this->assertSame("ab\n", $error->output);
        $this->assertSame("cd\n", $error->stderr);
        $this->assertTrue($session->closed());
        $this->assertSame(ErrorCode::Killed, $killed->errorCode);
        $this->assertNull($killed->exitCode);
        $this->assertSame("out\n", $killed->output);
        $this->assertStringContainsString('(9)', $killed->getMessage());
    }

    #[Test]
    #[RequiresPhpExtension('pcntl')]
    public function testACloseInTheMiddleOfAnExchangeIsToldApartFromTheEndOfTheChild(): void
    {
        $said = $this->php(<<<'PHP'
            $ask("END\n");
            pcntl_async_signals(true);
            pcntl_signal(SIGUSR1, $session->close(...));

            try {
                $ask('kill -USR1 '.getmypid()."\n");
            } catch (SecureProcessException $e) {
                echo $e->errorCode->value;
            }
            PHP);

        $this->assertSame('closed', $said);
    }

    #[Test]
    public function testInputForAChildThatNeverReadsDoesNotOutlastTheTimeLimit(): void
    {
        $session = $this->sessionOf($this->script('exec /bin/sleep 60'));

        $error = $this->failure(static fn () => $session->exchange(static fn () => str_repeat('x', 4 << 20), 10, 1.0));

        $this->assertSame(ErrorCode::TimedOut, $error->errorCode);
    }

    #[Test]
    public function testASessionThatCannotStartSaysSoAtTheStart(): void
    {
        $error = $this->failure(fn () => $this->shell(cwd: $this->base.'/missing'));

        $this->assertSame(ErrorCode::CannotStart, $error->errorCode);
        $this->assertSame('sh could not be started: the working directory is missing', $error->getMessage());
    }

    #[Test]
    public function testAnEmptyOrRelativePathEntryIsNotSearchedAlthoughTheWorkingDirectoryHasTheProgram(): void
    {
        $this->plant('tool', 'true');
        $before = [(string) getcwd(), (string) getenv('PATH')];
        chdir($this->base);
        putenv('PATH=:.:');

        try {
            $found = self::anywhere()->find('tool');
        } finally {
            chdir($before[0]);
            putenv('PATH='.$before[1]);
        }

        $this->assertNull($found);
    }

    #[Test]
    public function testATemplateHasAsManyPlacesAsValues(): void
    {
        $fewer = $this->failure(static fn () => Args::of('x {}'));
        $more = $this->failure(static fn () => Args::of('x {}', 'a', 'b'));

        $this->assertSame(ErrorCode::InvalidArgument, $fewer->errorCode);
        $this->assertSame(ErrorCode::InvalidArgument, $more->errorCode);
    }

    #[Test]
    public function testTimeoutAndMaxBytesAreCheckedBeforeAnythingStarts(): void
    {
        $program = $this->script('echo > started');
        $session = $this->shell();
        $called = false;
        $input = static function () use (&$called): string {
            $called = true;

            return '';
        };
        $wrong = [[0.0, 10], [-1.0, 10], [0.0005, 10], [NAN, 10], [2 ** 31 / 1000, 10], [1.0, -1]];

        $errors = [];
        foreach ($wrong as [$timeout, $maxBytes]) {
            $errors[] = $this->failure(fn () => $this->runBasic($program, timeout: $timeout, maxBytes: $maxBytes));
            $errors[] = $this->failure(static fn () => $session->exchange($input, $maxBytes, $timeout));
        }

        $this->assertSame(array_fill(0, 12, ErrorCode::InvalidArgument), array_column($errors, 'errorCode'));
        $this->assertFileDoesNotExist($this->base.'/started');
        $this->assertFalse($called);
    }

    #[Test]
    public function testOnWindowsEveryStartIsRefused(): void
    {
        // The module finds a constant of that name in its namespace first.
        $said = $this->php("const PHP_OS_FAMILY = 'Windows'; \$ask('');");

        $this->assertStringContainsString('sh could not be started: Windows is not supported', $said);
    }

    #[Test]
    public function testWithoutExtPosixEveryStartIsRefused(): void
    {
        // The calls of the module find a function of that name in its namespace first.
        $said = $this->php(<<<'PHP'
            function function_exists(string $name): bool
            {
                return 'posix_kill' !== $name && \function_exists($name);
            }
            $ask('');
            PHP);

        $this->assertStringContainsString('sh could not be started: a stop needs ext-posix', $said);
    }

    #[Test]
    public function testAStopSendsNothingButSigkillToTheGroupAndToEachProcessByItsOwnNumber(): void
    {
        // The calls of the module find a function of that name in its namespace first.
        $said = $this->php(<<<'PHP'
            function posix_kill(int $pid, int $signal): bool
            {
                $GLOBALS['sent'][$signal][] = $pid;

                return \posix_kill($pid, $signal);
            }
            $job = "/bin/sh -c 'echo \$PPID \$\$; END; exec /bin/sleep 60' &\n";
            [$leader, $job] = explode(' ', trim($ask($job)));
            $session->close();
            unset($sent[0]);
            echo json_encode([array_keys($sent), in_array(-$leader, $sent[9]), in_array((int) $job, $sent[9])]);
            PHP);

        $this->assertSame('[[9],true,true]', $said);
    }

    #[Test]
    public function testAStopFindsAProcessInTheSessionOfTheChildThatHasLeftTheGroupAndLostItsParent(): void
    {
        $this->needs('timeout');
        $session = $this->shell(Env::hostWithout([]));
        // timeout makes a group of its own, and the shell in brackets is gone at once.
        $job = "(timeout 60 /bin/sh -c 'echo \$\$; END; exec /bin/sleep 60 > /dev/null 2>&1' &)\n";
        $pid = (int) $this->ask($session, $job);

        $session->close();

        $this->assertGreaterThan(1, $pid);
        $this->assertFalse(self::isRunning($pid));
    }

    #[Test]
    public function testAStopFindsWhatStartsWhileItListsTheProcesses(): void
    {
        $this->needs('timeout');
        $session = $this->shell(Env::hostWithout([]));
        $loop = 'while :; do (sleep 0.3; echo >> late) & /bin/true; done';
        $this->ask($session, "echo > late; timeout 60 /bin/sh -c '{$loop}' > /dev/null 2>&1 & END\n");

        $session->close();

        $before = filesize($this->base.'/late');
        usleep(600_000);
        clearstatcache();
        $this->assertSame($before, filesize($this->base.'/late'));
    }

    #[Test]
    public function testAProcOfAnotherPidNamespaceIsNotUsedSoNobodyOutsideTheGroupGetsASignal(): void
    {
        $this->needs('setsid');
        // The calls of the module find a function of that name in its namespace first.
        $pid = (int) $this->php(<<<'PHP'
            function readlink(string $path): string
            {
                return '1';
            }
            echo $ask("setsid /bin/sh -c 'echo \$\$; END; exec /bin/sleep 60 > /dev/null 2>&1' &\n");
            $session->close();
            PHP);

        $this->assertGreaterThan(1, $pid);
        $runs = self::isRunning($pid);
        posix_kill($pid, 9);

        $this->assertTrue($runs);
    }

    #[Test]
    public function testWhenTheHostProcessExitsTheChildrenAndWhatTheyStartedAreStoppedAlsoOutsideTheGroup(): void
    {
        $this->needs('setsid');
        $said = $this->php(<<<'PHP'
            echo $ask("setsid /bin/sh -c 'echo \$PPID \$\$; END; exec /bin/sleep 60 > /dev/null 2>&1' &\n");
            PHP);

        $this->assertSame(1, preg_match('/^(\d+) (\d+)$/m', $said, $pids));
        $this->assertGone((int) $pids[1]);
        $this->assertGone((int) $pids[2]);
    }

    #[Test]
    public function testWhenASignalKillsTheHostProcessTheChildIsStopped(): void
    {
        $this->needs('setsid');
        $pid = (int) $this->php(<<<'PHP'
            echo $ask("/bin/sleep 60 & echo \$!; END\n");
            posix_kill(getmypid(), 9);
            PHP);

        $this->assertGreaterThan(1, $pid);
        $this->assertGone($pid);
    }

    #[Test]
    #[RequiresPhpExtension('pcntl')]
    public function testAForkedCopyOfTheHostProcessSendsNoSignal(): void
    {
        $said = $this->php(<<<'PHP'
            $ask("END\n");
            $start = microtime(true);
            foreach ([false, true] as $closes) {
                $copy = pcntl_fork();
                if (0 === $copy) {
                    $closes && $session->close();
                    exit(0);
                }
                pcntl_waitpid($copy, $status);
            }
            echo microtime(true) - $start < 1 ? '' : "slow\n", $ask("echo still here; END\n");
            PHP);

        $this->assertSame("still here\n", $said);
    }

    #[Test]
    public function testAChildProcessGetsNoneOfTheFilesThatTheHostHasOpen(): void
    {
        $held = [fopen(__FILE__, 'r'), tmpfile(), stream_socket_server('tcp://127.0.0.1:0')];
        // The shell's own descriptor for the listing is in the list, and closed by the time of its readlink.
        $list = 'for f in /proc/$$/fd/*; do readlink "$f"; done; :';

        $result = $this->runBasic(self::anywhere()->at('/bin/sh'), Args::of('-c {}', $list));

        $this->assertInstanceOf(RunResult::class, $result);
        $this->assertGreaterThan(3 + count($held), substr_count($result->stdout, "\n"));
        $this->assertMatchesRegularExpression('#^((/dev/null|pipe:.*)\n)+$#D', $result->stdout);
        $this->assertSame(2, substr_count($result->stdout, 'pipe:'));
    }

    #[Test]
    public function testPhpGoesOnIgnoringSigpipeAfterAStart(): void
    {
        $this->shell();

        $own = (string) file_get_contents('/proc/self/status');
        $this->assertMatchesRegularExpression('/^SigIgn:\s\w+[13579bdf]\w{3}$/m', $own);
    }

    private static function anywhere(): Programs
    {
        return Programs::notInside([]);
    }

    private static function isRunning(int $pid): bool
    {
        $stat = is_readable("/proc/{$pid}/stat") ? (string) file_get_contents("/proc/{$pid}/stat") : '';

        return '' !== $stat && !in_array($stat[(int) strrpos($stat, ')') + 2], ['Z', 'X'], true);
    }

    /** @param literal-string $program */
    private function needs(string $program): void
    {
        if (null === self::anywhere()->find($program)) {
            $this->markTestSkipped("no {$program} on the PATH");
        }
    }

    private function plant(string $file, string $body): string
    {
        $path = $this->base.'/'.$file;
        is_dir(dirname($path)) || mkdir(dirname($path), 0777, true);
        file_put_contents($path, "#!/bin/sh\n".$body."\n");
        chmod($path, 0755);

        return $path;
    }

    /** The tests build their programs, so these paths are no literals. */
    private function script(string $body): Program
    {
        return self::anywhere()->at($this->plant('bin/script', $body)); // @phpstan-ignore argument.type
    }

    /**
     * @param array<int, string> $exits
     *
     * @return RunResult<string>|Truncated
     */
    private function runBasic(
        Program $program,
        ?Args $args = null,
        TrustedPath|SubprocessPath|null $cwd = null,
        float $timeout = RunCase::LONG,
        int $maxBytes = 1000,
        array $exits = [0 => 'ok'],
    ): RunResult|Truncated {
        $cwd ??= TrustedPath::trust($this->base);

        return SecureProcess::run($program, $args ?? Args::of(''), $cwd, $timeout, $maxBytes, $exits);
    }

    /** Closed when the test is over, however it ends. */
    private function sessionOf(Program $program, ?Env $env = null, ?string $cwd = null): Session
    {
        $cwd = TrustedPath::trust($cwd ?? $this->base);

        return $this->sessions[] = Session::start($program, Args::of(''), $env ?? Env::exactly([]), $cwd);
    }

    private function shell(?Env $env = null, ?string $cwd = null): Session
    {
        return $this->sessionOf(self::anywhere()->at('/bin/sh'), $env, $cwd);
    }

    /** The stdout of a whole answer. The input has END where the answer ends. */
    private function ask(Session $session, string $input, float $timeout = RunCase::LONG): string
    {
        $filled = static fn (string $mark) => str_replace('END', "echo {$mark}; echo {$mark} >&2", $input);
        $answer = $session->exchange($filled, 100, $timeout);
        $this->assertInstanceOf(Exchange::class, $answer);

        return $answer->stdout;
    }

    /**
     * What code prints in a PHP of its own. The code is in the namespace of the module, and has the ask of this class
     * in $ask and, after the first call of that, its /bin/sh in $session.
     */
    private function php(string $code): string
    {
        $core = substr(SecureProcess::class, 0, -strlen('\SecureProcess\SecureProcess'));
        $autoload = dirname(__DIR__, 3).'/vendor/autoload.php';
        file_put_contents($this->base.'/program.php', <<<PHP
            <?php
            namespace {$core}\\SecureProcess;
            require '{$autoload}';
            \$session = null;
            \$ask = static function (string \$input) use (&\$session): string {
                \$sh = Programs::notInside([])->at('/bin/sh');
                \$cwd = \\{$core}\\SecureFs\\TrustedPath::trust('/');
                \$session ??= Session::start(\$sh, Args::of(''), Env::hostWithout([]), \$cwd);
                \$filled = static fn (string \$mark) => str_replace('END', "echo \$mark; echo \$mark >&2", \$input);

                return \$session->exchange(\$filled, 100, 20.0)->stdout;
            };
            {$code}
            PHP);
        $command = escapeshellarg(PHP_BINARY).' -d display_errors=1 '.escapeshellarg($this->base.'/program.php');

        return (string) shell_exec($command.' 2>&1');
    }

    /** What the file in base holds, once it holds something. */
    private function written(string $file): string
    {
        $path = $this->base.'/'.$file;
        for ($end = hrtime(true) + RunCase::LONG * 1e9; !is_file($path) || 0 === filesize($path); usleep(10000)) {
            $this->assertLessThan($end, hrtime(true), 'never written: '.$file);
            clearstatcache();
        }

        return (string) file_get_contents($path);
    }

    private function failure(\Closure $call): SecureProcessException
    {
        try {
            $call();
        } catch (SecureProcessException $e) {
            return $e;
        }
        $this->fail('the call succeeded');
    }

    private function assertGone(int $pid): void
    {
        for ($end = hrtime(true) + RunCase::LONG * 1e9; self::isRunning($pid); usleep(10000)) {
            $this->assertLessThan($end, hrtime(true), $pid.' still runs');
        }
        $this->addToAssertionCount(1);
    }
}
