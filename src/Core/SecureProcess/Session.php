<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

use Anthropic\Core\SecureFs\SubprocessPath;
use Anthropic\Core\SecureFs\TrustedPath;

/**
 * A program that stays, such as a shell, and answers one exchange after the other.
 *
 * @internal
 */
final class Session
{
    private function __construct(private readonly string $name, private readonly Child $child) {}

    /** Throws if the child cannot be started. */
    public static function start(Program $program, Args $args, Env $env, TrustedPath|SubprocessPath $cwd): self
    {
        return new self($program->name, new Child($program, $args, $env->sessionEnv(), $cwd->value(), true));
    }

    /**
     * True from a time limit, close() or the exit of the child on.
     * The call that notices the exit also stops what the child left behind.
     */
    public function closed(): bool
    {
        $this->child->look();

        return $this->child->stopped || $this->child->exited;
    }

    /**
     * Writes what input returns, then reads stdout and stderr, each up to the marker and the end of its line.
     * A time limit or the end of the child closes the session.
     *
     * @param \Closure(string): string $input
     * @param float $timeout in seconds
     */
    public function exchange(\Closure $input, int $maxBytes, float $timeout): Exchange|TruncatedExchange
    {
        SecureProcess::checkTimeout($timeout, $this->name);
        SecureProcess::checkMaxBytes($maxBytes, $this->name);
        // Fresh for every call, and nothing in it needs quoting in a shell. This rules out a match by accident, not one
        // on purpose: the child can read the marker, and so can whatever an earlier call left running.
        $marker = 'end-'.bin2hex(random_bytes(16));
        $text = $input($marker);
        if ($this->closed()) {
            $this->close();

            throw new SecureProcessException(ErrorCode::Closed, $this->name);
        }
        // Nobody reads between calls, so what arrived since the last one waits in the two pipes. They hold no more than
        // this, and a writer that goes on must not hold up the call.
        for ($room = 2 << 20; $room > 0 && ($got = $this->child->step(0)) > 0; $room -= $got);
        $stdout = new Answer($marker, $maxBytes);
        $stderr = new Answer($marker, $maxBytes);
        $done = static fn () => null !== $stdout->rest && null !== $stderr->rest;
        $this->child->takes = [1 => $stdout->add(...), 2 => $stderr->add(...)];

        try {
            $this->child->write($text);
            $end = Child::now() + $timeout;
            $this->child->readUntil($done, $end);
            $late = Child::now() >= $end;
            $output = $stdout->text();
            $said = $stderr->text();
            if ($done()) {
                return $stdout->output->overflowed || $stderr->output->overflowed
                    ? new TruncatedExchange($output, $said, (string) $stdout->rest)
                    : new Exchange($output, $said, (string) $stdout->rest);
            }
            [$code, $fact] = match (true) {
                // A signal handler has called close.
                [] === $this->child->takes => [ErrorCode::Closed, null],
                $late => [ErrorCode::TimedOut, null],
                null === $this->child->exitCode => [ErrorCode::Killed, $this->child->signal ?? 'unknown'],
                default => [ErrorCode::UnexpectedExit, $this->child->exitCode],
            };

            throw new SecureProcessException($code, $this->name, $fact, stderr: $said, output: $output);
        } finally {
            $this->child->takes = [];
            $done() || $this->close();
        }
    }

    /** Stops the child and what it started, any number of times. Returns once they are gone, and never throws. */
    public function close(): void
    {
        $this->child->takes = [];
        $this->child->stop();
    }
}
