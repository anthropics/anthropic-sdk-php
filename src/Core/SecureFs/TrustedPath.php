<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

use Anthropic\Core\Util;

/**
 * A location chosen by someone the program trusts. The only way to name a place that is not inside a Root.
 *
 * The path is always absolute, so PHP never reads it as a stream wrapper such as php:// or phar://.
 *
 * @internal
 */
final class TrustedPath
{
    private readonly string $path;

    /** Absolute, with no '.', no '..' and no doubled separator, by text alone: realpath needs the file to exist. */
    private function __construct(string $path)
    {
        $windows = Lookup::WINDOWS;
        if ($windows) {
            $path = str_replace('\\', '/', $path);
        }
        if (!Lookup::isAbsolute($path)) {
            $base = getcwd();
            if (false === $base) {
                throw new SecureFsException(ErrorCode::Io, $path, 'UNKNOWN', 'the working directory is not known');
            }
            $path = ($windows ? str_replace('\\', '/', $base) : $base).'/'.$path;
        }
        // C: or the first slash of //host/share. Empty on POSIX.
        $prefix = '';
        if ($windows && 1 === preg_match('#^([A-Za-z]:|/(?=/))#', $path, $match)) {
            $prefix = $match[0];
            $path = substr($path, strlen($prefix));
        }
        $this->path = str_replace('/', DIRECTORY_SEPARATOR, $prefix.'/'.implode('/', Lookup::collapse($path)));
    }

    /** States that whoever chose this string may point anywhere the process can reach. */
    public static function trust(string $path): self
    {
        return new self($path);
    }

    /** The value of an environment variable, trimmed. Unset or empty is null. */
    public static function fromEnv(string $variable): ?self
    {
        $value = trim(Util::getenv($variable) ?? '', " \t\r\n");

        return '' === $value ? null : new self($value);
    }

    public static function home(): self
    {
        $home = Util::getenv('HOME') ?? $_SERVER['HOME'] ?? null;
        if (!is_string($home) || !Lookup::isAbsolute($home)) {
            throw new SecureFsException(ErrorCode::InvalidPath, '~', detail: 'the home directory is not known');
        }

        return new self($home);
    }

    /** One more name, from anyone. A link at the name is followed. */
    public function child(string $name): self
    {
        return new self($this->path.DIRECTORY_SEPARATOR.Lookup::parseName($name));
    }

    /** To show to someone, or to hand to a process. */
    public function value(): string
    {
        return $this->path;
    }
}
