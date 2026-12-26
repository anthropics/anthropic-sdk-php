<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * @internal
 */
final class SecureProcessException extends \RuntimeException
{
    /** Of UnexpectedExit. */
    public readonly ?int $exitCode;

    /**
     * @param ErrorCode $errorCode not $code: \Exception already has one, and it is an int
     * @param string $program the file name only. Empty in Args::of
     * @param int|string|null $fact the exit code, the signal, the errno or the system's words for it, for the message
     * @param string $stderr Bounded and terminal-safe. It may contain host paths.
     * @param string $output What stdout brought before an exchange failed or a run hit its time limit.
     *                       Bounded and terminal-safe.
     */
    public function __construct(
        public readonly ErrorCode $errorCode,
        string $program,
        int|string|null $fact = null,
        ?string $detail = null,
        public readonly string $stderr = '',
        public readonly string $output = '',
    ) {
        $this->exitCode = ErrorCode::UnexpectedExit === $errorCode ? (int) $fact : null;
        parent::__construct(
            ('' === $program ? '' : $program.' ')
            .$errorCode->message()
            .(null === $fact ? '' : " ({$fact})")
            .(null === $detail ? '' : ': '.$detail)
        );
    }

    public static function invalid(string $detail, string $program = ''): self
    {
        return new self(ErrorCode::InvalidArgument, $program, detail: $detail);
    }

    public static function cannotStart(string $program, ?string $fact = null, ?string $detail = null): self
    {
        return new self(ErrorCode::CannotStart, $program, $fact, $detail);
    }
}
