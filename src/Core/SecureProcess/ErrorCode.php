<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * @internal
 */
enum ErrorCode: string
{
    case InvalidArgument = 'invalid-argument';
    case CannotStart = 'cannot-start';
    case TimedOut = 'timed-out';
    case UnexpectedExit = 'unexpected-exit';
    case Killed = 'killed';
    case Closed = 'closed';

    public function message(): string
    {
        return match ($this) {
            self::InvalidArgument => 'not an argument this module accepts',
            self::CannotStart => 'could not be started',
            self::TimedOut => 'ran longer than its time limit',
            self::UnexpectedExit => 'ended with an exit code that is not expected',
            self::Killed => 'was ended by a signal',
            self::Closed => 'is not running any more',
        };
    }
}
