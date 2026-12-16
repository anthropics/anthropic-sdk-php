<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * @internal
 */
final class SecureFsException extends \RuntimeException
{
    /** C0, DEL, C1, the line separators and the characters that reorder text. */
    public const UNPRINTABLE = '/[\x{00}-\x{1f}\x{7f}-\x{9f}\x{61c}\x{200e}\x{200f}\x{2028}-\x{202e}\x{2066}-\x{2069}]/u';

    /** The path as the caller wrote it, made printable. */
    public readonly string $path;

    /**
     * @param ErrorCode $errorCode not $code: \Exception already has one, and it is an int
     * @param string|null $errno the name of the OS error, such as EACCES. Only with ErrorCode::Io
     */
    public function __construct(
        public readonly ErrorCode $errorCode,
        string $path,
        public readonly ?string $errno = null,
        ?string $detail = null,
    ) {
        // Through JSON and back, because that puts U+FFFD where the bytes are not UTF-8 with no extension.
        // @phpstan-ignore cast.string
        $text = (string) json_decode((string) json_encode($path, JSON_INVALID_UTF8_SUBSTITUTE));
        $this->path = (string) preg_replace(self::UNPRINTABLE, "\u{FFFD}", $text);
        $quoted = json_encode($this->path, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $reason = $errorCode->message().(null !== $errno ? " ({$errno})" : '');
        parent::__construct($reason.': '.$quoted.(null !== $detail ? '. '.$detail : ''));
    }
}
