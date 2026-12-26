<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

use Anthropic\Core\SecureFs\SecureFs;
use Anthropic\Core\SecureFs\SecureFsException;
use Anthropic\Core\SecureFs\TrustedPath;

/**
 * Makes every Program, none from a directory that untrusted parties can write. It looks at no "#!" line and no cwd.
 * A Program is a path, so every start follows the links on it again.
 *
 * @internal
 */
final class Programs
{
    /** @param list<TrustedPath> $notInside */
    private function __construct(private readonly array $notInside) {}

    /** @param list<TrustedPath> $dirs what untrusted parties can write, such as the workdir */
    public static function notInside(array $dirs): self
    {
        return new self($dirs);
    }

    /**
     * A fixed absolute path, such as /bin/bash. It must not lead into a notInside directory or through a link in one.
     *
     * @param literal-string $path nothing looks at run time
     */
    public function at(string $path): Program
    {
        $name = basename($path);
        if (!str_starts_with($path, '/')) {
            throw SecureProcessException::invalid('the program is not an absolute path', $name);
        }
        $untrusted = $this->untrusted($name);
        // PHP gives no reason.
        $places = self::placesOf($path) ?? throw SecureProcessException::cannotStart($name);
        if ($untrusted($places)) {
            $detail = 'the program is inside a notInside directory, or a link on the way to it is';

            throw SecureProcessException::invalid($detail, $name);
        }

        return self::program($path, $name);
    }

    /**
     * The first program of that name on the host PATH, or null. What at would refuse is passed over.
     *
     * @param literal-string $name nothing looks at run time
     */
    public function find(string $name): ?Program
    {
        $untrusted = $this->untrusted($name);
        foreach (Env::keptEntries('PATH', (string) getenv('PATH')) as $dir) {
            $places = self::placesOf($dir.'/'.$name);
            if (null !== $places && !$untrusted($places) && self::isExecutableFile($places[0])) {
                // The entry is resolved, so that no start walks a dot-dot in it again.
                return self::program(realpath($dir).'/'.$name, $name);
            }
        }

        return null;
    }

    public static function isExecutableFile(string $path): bool
    {
        return is_file($path) && is_executable($path);
    }

    /**
     * Whether one of these places is inside one of the directories.
     *
     * @return \Closure(list<string>): bool
     */
    private function untrusted(string $name): \Closure
    {
        try {
            $inside = SecureFs::insideAny($this->notInside);
        } catch (SecureFsException) {
            throw SecureProcessException::invalid('a notInside directory could not be resolved', $name);
        }

        // @phpstan-ignore argument.type
        return static fn (array $places): bool => [] !== array_filter($places, $inside);
    }

    /**
     * Where a path leads, then where each link on the way sits. Null if nothing is there.
     *
     * @return non-empty-list<string>|null
     */
    private static function placesOf(string $path): ?array
    {
        // PHP caches what it found at a path.
        clearstatcache(true);

        try {
            return file_exists($path) ? SecureFs::resolveTrusted($path) : null;
        } catch (SecureFsException) {
            return null;
        }
    }

    private static function program(string $file, string $name): Program
    {
        // The constructor is private, and PHP has no other way to let one class alone call it.
        return \Closure::bind(static fn (): Program => new Program($file, $name), null, Program::class)();
    }
}
