<?php

declare(strict_types=1);

namespace Tests\Core\SecureProcess;

use Anthropic\Core\SecureFs\TrustedPath;
use Anthropic\Core\SecureProcess\Args;
use Anthropic\Core\SecureProcess\Env;
use Anthropic\Core\SecureProcess\ErrorCode;
use Anthropic\Core\SecureProcess\Program;
use Anthropic\Core\SecureProcess\Programs;
use Anthropic\Core\SecureProcess\RunResult;
use Anthropic\Core\SecureProcess\SecureProcess;
use Anthropic\Core\SecureProcess\SecureProcessException;
use Anthropic\Core\SecureProcess\Session;
use Anthropic\Core\SecureProcess\Truncated;
use Anthropic\Core\SecureProcess\TruncatedExchange;
use Tests\Core\SecureFs\RunCase as FileSystemCase;

/**
 * Runs the cases of cases.json. What the child got is read back from a file that it writes, because the module takes
 * escape sequences and control characters out of output.
 */
final class RunCase
{
    /** In seconds. Ends a call that hangs, and measures nothing. */
    public const LONG = 20.0;

    private readonly string $base;
    private readonly string $out;
    private readonly Program $sh;

    /** Prints what the marker cases say. */
    private readonly Session $shell;

    public function __construct()
    {
        $this->base = FileSystemCase::makeTempDir('secure-process-');
        $this->out = $this->base.'/out';
        foreach (self::table()['tree'] as $entry) {
            if (isset($entry['dir'])) {
                mkdir($this->base.'/'.$entry['dir'], 0777, true);
            } elseif (isset($entry['link'])) {
                symlink($entry['to'], $this->base.'/'.$entry['link']);
            } else {
                file_put_contents($this->base.'/'.$entry['file'], "#!/bin/sh\n".$entry['script']."\n");
                chmod($this->base.'/'.$entry['file'], $entry['executable'] ? 0755 : 0644);
            }
        }
        $this->sh = Programs::notInside([])->at('/bin/sh');
        $this->shell = Session::start($this->sh, Args::of(''), Env::exactly([]), TrustedPath::trust($this->base));
    }

    /** @return array<string, list<array<string, mixed>>> */
    public static function table(): array
    {
        return json_decode((string) file_get_contents(__DIR__.'/cases.json'), true, flags: JSON_THROW_ON_ERROR);
    }

    public function close(): void
    {
        $this->shell->close();
        FileSystemCase::removeTree($this->base);
    }

    /**
     * @param string $area the key of the table that holds the case
     *
     * @return array{mixed, mixed} what the module did, and what the case expects
     */
    public function run(string $area, array $case): array
    {
        $c = FileSystemCase::fill($case, $this->base);
        $host = getenv();
        self::setHost($c['host'] ?? $host);
        file_exists($this->out) && unlink($this->out);

        try {
            return match ($area) {
                'args' => $this->args($c),
                'env' => $this->env($c),
                'programs' => $this->programs($c),
                'clean' => $this->clean($c),
                'marker' => $this->marker($c),
            };
        } finally {
            self::setHost($host);
        }
    }

    private static function octal(string $hex): string
    {
        $bytes = array_values((array) unpack('C*', (string) hex2bin($hex)));

        return implode('', array_map(static fn (int $byte) => sprintf('\%03o', $byte), $bytes));
    }

    private static function refusal(SecureProcessException $e): string
    {
        return ErrorCode::InvalidArgument === $e->errorCode ? 'refused' : throw $e;
    }

    private static function setHost(array $vars): void
    {
        foreach (array_keys(getenv()) as $name) {
            putenv((string) $name);
        }
        foreach ($vars as $name => $value) {
            putenv($name.'='.$value);
        }
    }

    private static function tag(array $strings, array $values): Args
    {
        $of = static fn (array $part) => $part['value'] ?? $part['listAsValue'] ?? TrustedPath::trust($part['path']);

        return Args::of(implode('{}', $strings), ...array_map($of, $values));
    }

    /** Parts stand apart, with one space between them. */
    private static function build(array $parts): Args
    {
        $words = array_map(static fn (array $part) => $part['literal'] ?? ($part['attached'] ?? '').'{}', $parts);
        $values = array_values(array_filter($parts, static fn (array $part) => !isset($part['literal'])));

        return self::tag(explode('{}', implode(' ', $words)), $values);
    }

    private function options(int $maxBytes = 1 << 20): array
    {
        return [TrustedPath::trust($this->base), self::LONG, $maxBytes, [0 => 'ok']];
    }

    /** @return list<string> */
    private function written(): array
    {
        return array_slice(explode("\0", (string) file_get_contents($this->out)), 0, -1);
    }

    private function args(array $c): array
    {
        $want = ($c['refused'] ?? false) ? 'refused' : $c['argv'];
        $dump = ['value' => 'out=$1; shift; for a; do printf "%s\0" "$a"; done > "$out"'];
        $out = ['path' => $this->out];

        try {
            $built = isset($c['parts'])
                ? self::build([['literal' => '-c'], $dump, ['literal' => 'sh'], $out, ...$c['parts']])
                : self::tag(
                    ['-c ', ' sh ', ' '.$c['template'][0], ...array_slice($c['template'], 1)],
                    [$dump, $out, ...$c['values']],
                );
        } catch (SecureProcessException $e) {
            return [self::refusal($e), $want];
        } catch (\TypeError $e) {
            // The parameter type of Args::of refuses a list in the place of one value.
            return [[] !== array_column($c['parts'] ?? [], 'listAsValue') ? 'refused' : throw $e, $want];
        }
        SecureProcess::run($this->sh, $built, ...$this->options());

        return [$this->written(), $want];
    }

    private function env(array $c): array
    {
        $want = ($c['refused'] ?? false) ? 'refused' : $c['sees'];
        // With no shell in between: a shell adds variables of its own.
        $cp = Programs::notInside([])->at('/usr/bin/cp');
        $argv = Args::of('/proc/self/environ {}', TrustedPath::trust($this->out));
        $call = $c['call'];
        if ('run' === $call['kind']) {
            SecureProcess::run($cp, $argv, ...$this->options());
        } else {
            $env = 'exactly' === $call['kind']
                ? Env::exactly($call['vars'])
                : Env::hostWithout($call['names'], $call['add'] ?? []);

            try {
                $session = Session::start($cp, $argv, $env, TrustedPath::trust($this->base));
            } catch (SecureProcessException $e) {
                return [self::refusal($e), $want];
            }

            try {
                $session->exchange(static fn () => '', 10, self::LONG);
            } catch (SecureProcessException $e) {
                // Closed: cp was gone before the call.
                if (!in_array($e->errorCode, [ErrorCode::UnexpectedExit, ErrorCode::Closed], true)) {
                    throw $e;
                }
            } finally {
                $session->close();
            }
        }
        $sees = [];
        foreach ($this->written() as $line) {
            [$name, $value] = explode('=', $line, 2);
            $sees[$name] = $value;
        }
        ksort($sees);
        ksort($want);

        return [$sees, $want];
    }

    private function programs(array $c): array
    {
        $want = ($c['refused'] ?? false) ? 'refused' : $c['answer'] ?? $c['prints'];

        try {
            $programs = Programs::notInside(array_map(TrustedPath::trust(...), $c['notInside'] ?? []));
            $program = isset($c['find']) ? $programs->find($c['find']) : $programs->at($c['at']);
            if (null === $program) {
                return ['none', $want];
            }
            $result = SecureProcess::run($program, self::build($c['parts'] ?? []), ...$this->options());

            return [$result instanceof RunResult && 'ok' === $result->exit ? $result->stdout : $result, $want];
        } catch (SecureProcessException $e) {
            return [ErrorCode::CannotStart === $e->errorCode ? $e->errorCode->value : self::refusal($e), $want];
        }
    }

    private function clean(array $c): array
    {
        $print = Args::of('-c {}', "printf '".self::octal($c['hex'])."'");
        $result = SecureProcess::run($this->sh, $print, ...$this->options($c['maxBytes'] ?? 1 << 20));
        $got = $result instanceof Truncated ? ['head' => $result->head] : ['text' => $result->stdout];

        return [$got, array_intersect_key($c, ['text' => 1, 'head' => 1])];
    }

    private function marker(array $c): array
    {
        $previous = $marker = '';
        $filled = static function (string $text) use (&$previous, &$marker): string {
            $part = static fn (array $m) => isset($m[1]) ? substr($marker, (int) $m[1], $m[2] - $m[1]) : $marker;
            $text = str_replace('{PREVIOUS}', $previous, $text);

            return (string) preg_replace_callback('/\{MARK(?::(\d+):(\d+))?\}/', $part, $text);
        };
        // The call before this one, so that there is a marker that no longer counts. It also takes in whatever followed
        // the marker's line in the case before.
        $this->shell->exchange(static function (string $made) use (&$previous): string {
            $previous = $made;

            return "echo {$made}; echo {$made} >&2\n";
        }, 10, self::LONG);
        $answer = $this->shell->exchange(static function (string $made) use (&$marker, $filled, $c): string {
            $marker = $made;
            $print = static fn (string $w) => "printf '".(str_starts_with($w, '{') ? $filled($w) : self::octal($w))."'";
            $toStderr = static fn (string $w) => $print($w).' >&2';
            $writes = [...array_map($print, $c['stdout']), ...array_map($toStderr, $c['stderr'])];

            return implode(($c['pause'] ?? false) ? '; /bin/sleep 0.02; ' : '; ', $writes)."\n";
        }, $c['maxBytes'], self::LONG);

        return [
            get_object_vars($answer) + ['truncated' => $answer instanceof TruncatedExchange],
            json_decode($filled((string) json_encode($c['answer'])), true),
        ];
    }
}
