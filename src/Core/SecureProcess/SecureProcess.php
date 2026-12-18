<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

use Anthropic\Core\SecureFs\SubprocessPath;
use Anthropic\Core\SecureFs\TrustedPath;

/**
 * The one way to start a process and to signal one. There is no shell, no bare program name, no inherited environment
 * and no call without a time limit and a cap on the output.
 * POSIX only: on Windows every start is refused.
 * A start needs ext-posix, and /proc/self/fd or /dev/fd. Without ext-pcntl a child ignores SIGPIPE.
 * The pipes of a child are read, and its exit is noticed, only while run, exchange, closed or close is running.
 * Without the setsid program (macOS) a stop misses a process whose parent has ended, the child keeps the terminal, and
 * a signal that kills this process ends only the child itself.
 *
 * @internal
 */
final class SecureProcess
{
    private const STDERR_MAX_BYTES = 8 * 1024;

    /** In seconds. */
    private const MAX_TIMEOUT = (2 ** 31 - 1) / 1000;

    // String sequences (DCS, SOS, OSC, PM, APC) end at BEL, at ST or with their line, so none swallows the rest.
    // Every ESC and C1 character is matched by some branch, so the text that is left cannot form a sequence again.
    private const UNPRINTABLE = '/'
        .'\x1b[PX\]^_][^\x07\x1b\x{9c}\n]*+(?:\x07|\x1b\\\|\x{9c})?'
        .'|\x1b\[[0-?]*+[ -\/]*+[@-~]' // CSI
        .'|\x1b[ -\/]*+[0-~]' // every other escape
        .'|[\x00-\x08\x0b-\x1f\x7f-\x{9f}]/u'; // control characters, except tab and newline

    /**
     * Starts the program with an empty stdin, a short list of variables and a fixed PATH, and waits for its end.
     *
     * @template Word of string
     *
     * @param float $timeout in seconds
     * @param int $maxBytes The cap on stdout. At the cap the child is stopped, and the result is the head.
     * @param array<int, Word> $exits The expected exit codes, and what each one means: [0 => 'found', 1 => 'nothing'].
     *                                Any other one throws.
     *
     * @return RunResult<Word>|Truncated
     */
    public static function run(
        Program $program,
        Args $args,
        TrustedPath|SubprocessPath $cwd,
        float $timeout,
        int $maxBytes,
        array $exits,
    ): RunResult|Truncated {
        $name = $program->name;
        self::checkTimeout($timeout, $name);
        self::checkMaxBytes($maxBytes, $name);

        $stdout = new Head($maxBytes);
        $stderr = new Head(self::STDERR_MAX_BYTES);
        // stderr is read to the end even when full, so that a noisy child never blocks on a full pipe.
        $takes = [1 => $stdout->add(...), 2 => $stderr->add(...)];
        $child = new Child($program, $args, Env::minimalEnv(), $cwd->value(), false, $takes);

        try {
            $end = Child::now() + $timeout;
            $child->readUntil(static fn () => $stdout->overflowed, $end);
            $timedOut = !$stdout->overflowed && Child::now() >= $end;
        } finally {
            $child->stop();
        }

        $said = $stderr->text();
        if ($timedOut) {
            throw new SecureProcessException(ErrorCode::TimedOut, $name, stderr: $said, output: $stdout->text());
        }
        if ($stdout->overflowed) {
            return new Truncated($stdout->text());
        }
        if (null === $child->exitCode) {
            throw new SecureProcessException(ErrorCode::Killed, $name, $child->signal ?? 'unknown', stderr: $said);
        }
        if (!array_key_exists($child->exitCode, $exits)) {
            throw new SecureProcessException(ErrorCode::UnexpectedExit, $name, $child->exitCode, stderr: $said);
        }

        return new RunResult($exits[$child->exitCode], $stdout->text());
    }

    public static function toText(string $bytes): string
    {
        // Invalid UTF-8 becomes U+FFFD, and no extension is needed.
        // @phpstan-ignore cast.string
        $text = (string) json_decode((string) json_encode($bytes, JSON_INVALID_UTF8_SUBSTITUTE));

        // No repeat gives back what it took (*+), so PCRE's limits are not reached.
        return preg_replace(self::UNPRINTABLE, '', $text) ?? '';
    }

    public static function checkTimeout(float $timeout, string $program): void
    {
        if (!($timeout >= 0.001 && $timeout <= self::MAX_TIMEOUT)) {
            $detail = 'timeout must be a number of seconds from 0.001 to '.self::MAX_TIMEOUT;

            throw SecureProcessException::invalid($detail, $program);
        }
    }

    /** 0 is a cap like any other. */
    public static function checkMaxBytes(int $maxBytes, string $program): void
    {
        if ($maxBytes < 0) {
            throw SecureProcessException::invalid('maxBytes must be a whole number that is not negative', $program);
        }
    }
}
