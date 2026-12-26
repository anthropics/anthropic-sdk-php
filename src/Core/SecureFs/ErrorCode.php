<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * The value is the spelling in the shared case table.
 *
 * @internal
 */
enum ErrorCode: string
{
    case InvalidPath = 'invalid-path';
    case EscapesRoot = 'escapes-root';
    case NotFound = 'not-found';
    case Exists = 'exists';
    case NotAFile = 'not-a-file';
    case NotADirectory = 'not-a-directory';
    case ReadOnly = 'read-only';
    case TooLarge = 'too-large';
    case LimitExceeded = 'limit-exceeded';
    case InsecurePermissions = 'insecure-permissions';
    case Io = 'io';

    public function message(): string
    {
        return match ($this) {
            self::InvalidPath => 'not a path this module accepts',
            self::EscapesRoot => 'path leads outside the root',
            self::NotFound => 'no such file or directory',
            self::Exists => 'already exists',
            self::NotAFile => 'not a regular file',
            self::NotADirectory => 'not a directory',
            self::ReadOnly => 'inside a read-only directory',
            self::TooLarge => 'larger than the limit',
            self::LimitExceeded => 'more entries or bytes than the limit',
            self::InsecurePermissions => 'owner or permissions are too open',
            self::Io => 'file system error',
        };
    }
}
