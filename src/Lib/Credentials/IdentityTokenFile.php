<?php

declare(strict_types=1);

namespace Anthropic\Lib\Credentials;

use Anthropic\Core\SecureFs\SecureFs;
use Anthropic\Core\SecureFs\SecureFsException;
use Anthropic\Core\SecureFs\TrustedPath;

final class IdentityTokenFile implements IdentityTokenProvider
{
    public function __construct(private readonly string $path) {}

    public function getIdentityToken(): string
    {
        try {
            $token = SecureFs::readUncheckedFile(TrustedPath::trust($this->path));
        } catch (SecureFsException $e) {
            throw new \RuntimeException("Failed to read identity token from {$this->path}", previous: $e);
        }
        if (null === $token) {
            throw new \RuntimeException("Failed to read identity token from {$this->path}");
        }

        return trim($token);
    }
}
