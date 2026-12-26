<?php

declare(strict_types=1);

namespace Anthropic\Lib\Credentials;

use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\SecureFs\ErrorCode;
use Anthropic\Core\SecureFs\SecureFsException;
use Anthropic\Core\SecureFs\TrustedPath;

/**
 * @internal
 */
final class ProfileFile
{
    /**
     * @param \Closure(TrustedPath): (string|null) $read
     *
     * @return string|null null if the file is missing or cannot be read
     *
     * @throws AnthropicException if the file's owner or permissions are unsafe
     */
    public static function read(\Closure $read, TrustedPath $path): ?string
    {
        try {
            return $read($path);
        } catch (SecureFsException $e) {
            if (ErrorCode::InsecurePermissions !== $e->errorCode) {
                return null;
            }

            throw new AnthropicException("Failed to read profile file: {$e->getMessage()}", previous: $e);
        }
    }

    /**
     * @param \Closure(TrustedPath): (string|null) $read
     *
     * @return array<string,mixed>|null null also if the file does not hold JSON
     *
     * @throws AnthropicException if the file's owner or permissions are unsafe
     */
    public static function readJson(\Closure $read, TrustedPath $path): ?array
    {
        /** @var array<string,mixed>|scalar|null $data */
        $data = json_decode(self::read($read, $path) ?? '', associative: true);

        return is_array($data) ? $data : null;
    }
}
