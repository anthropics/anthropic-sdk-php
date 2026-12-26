<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * What the child of a Session sees. PATH and the loader's variables lose their empty and relative entries.
 * What a program reads for itself (PYTHONPATH, BASH_ENV) is handed on.
 *
 * @internal
 */
final class Env
{
    // The PATH of every child process of run, and of a session with nothing left of its own. To glibc and to bash an
    // empty PATH means the working directory, and without one bash takes the PATH it was built with.
    private const FALLBACK_PATH = '/usr/bin:/bin';

    // Where the loader looks for the libraries of a program, and which files it pulls in, before the program runs a
    // line of its own. The DYLD_ names are those of macOS.
    private const LOADER_PATH = '/^(LD_LIBRARY|DYLD_([A-Z]+_)?(LIBRARY|FRAMEWORK))_PATH$/D';
    private const LOADER_FILES = '/^(LD_PRELOAD|LD_AUDIT|DYLD_INSERT_LIBRARIES)$/D';

    /**
     * @param list<string> $names
     * @param array<string, string> $add
     */
    private function __construct(private readonly array $names, private readonly array $add) {}

    /**
     * The host's variables without $names. An entry is a name, or a prefix that ends in '*'. This is no boundary.
     * Under plain CGI, a web request's headers are among them.
     *
     * @param list<string> $names
     * @param array<string, string> $add
     */
    public static function hostWithout(array $names, array $add = []): self
    {
        return new self($names, $add);
    }

    /**
     * These, and a PATH if they have none. Here and in $add, an empty name, '=' in a name and a NUL are refused.
     *
     * @param array<string, string> $vars
     */
    public static function exactly(array $vars): self
    {
        return new self(['*'], $vars);
    }

    /**
     * A short allow-list and a fixed PATH. No HOME.
     *
     * @return array<string, string>
     */
    public static function minimalEnv(): array
    {
        // getenv and not $_ENV: this is what a child would inherit, whatever variables_order says.
        $listed = array_intersect_key(getenv(), array_flip(['LANG', 'LC_ALL', 'LC_CTYPE', 'TZ', 'TMPDIR']));

        return ['PATH' => self::FALLBACK_PATH] + $listed;
    }

    /** @return array<string, string> */
    public function sessionEnv(): array
    {
        foreach ($this->add as $name => $value) {
            if (1 === preg_match('/^$|[=\0]/D', (string) $name) || str_contains($value, "\0")) {
                $detail = "a variable has an empty name, '=' or a NUL in its name, or a NUL in its value";

                throw SecureProcessException::invalid($detail);
            }
        }
        $all = [];
        foreach (array_keys(getenv()) as $name) {
            // By its name: in a web request the list also has the visitor's headers.
            $value = getenv((string) $name, local_only: true);
            if (false !== $value) {
                $all[$name] = $value;
            }
        }
        $host = array_filter($all, fn (string $name) => [] === array_filter(
            $this->names,
            static fn (string $entry) => str_ends_with($entry, '*')
                ? str_starts_with($name, substr($entry, 0, -1))
                : $name === $entry,
        ), ARRAY_FILTER_USE_KEY);
        $vars = ['PATH' => self::FALLBACK_PATH];
        foreach ($this->add + $host as $name => $value) {
            // PHP turns a name such as "7" into a number.
            $name = (string) $name;
            $isLoaders = 1 === preg_match(self::LOADER_PATH, $name) || 1 === preg_match(self::LOADER_FILES, $name);
            if ('PATH' === $name || $isLoaders) {
                $value = implode(':', self::keptEntries($name, $value));
                // A variable of the loader's of which nothing is left is not passed on.
                if ('' === $value) {
                    continue;
                }
            }
            $vars[$name] = $value;
        }

        return $vars;
    }

    /**
     * An empty or relative entry means the working directory. glibc takes ';' in its search path too, ' ' in
     * LD_PRELOAD. It looks for a file name with no slash on that path, not in the working directory, so it stays.
     *
     * @return list<string>
     */
    public static function keptEntries(string $name, string $value): array
    {
        $between = match (true) {
            1 === preg_match(self::LOADER_PATH, $name) => '/[:;]/',
            'LD_PRELOAD' === $name => '/[: ]/',
            default => '/:/',
        };
        $mayBeBare = 1 === preg_match('/^LD_(PRELOAD|AUDIT)$/D', $name);
        $isKept = static fn (string $entry): bool => str_starts_with($entry, '/')
            || ($mayBeBare && 1 === preg_match('#^[^/]+$#D', $entry));

        return array_values(array_filter(preg_split($between, $value) ?: [], $isKept));
    }
}
