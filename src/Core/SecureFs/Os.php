<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * PHP's file functions, with false and a warning turned into an OsError. fopen and symlink resolve links by text first.
 *
 * @internal
 */
final class Os
{
    public const TYPE = 0170000;
    public const LINK = 0120000;
    public const DIR = 0040000;
    public const FILE = 0100000;

    /** From a step that some disks cannot do at all, such as network and FUSE mounts. */
    public const NOT_ON_THIS_DISK = ['EINVAL', 'ENOTSUP', 'EOPNOTSUPP', 'ENOSYS'];

    /** PHP gives no errno, only the C library's text. These are the spellings of glibc, musl and macOS in English. */
    private const ERRNO_BY_TEXT = [
        'No such file or directory' => 'ENOENT',
        'Invalid argument' => 'EINVAL',
        'File exists' => 'EEXIST',
        'Is a directory' => 'EISDIR',
        'Not a directory' => 'ENOTDIR',
        'Too many levels of symbolic links' => 'ELOOP',
        'Symbolic link loop' => 'ELOOP',
        'File name too long' => 'ENAMETOOLONG',
        'Filename too long' => 'ENAMETOOLONG',
        'Permission denied' => 'EACCES',
        'Operation not permitted' => 'EPERM',
        'No space left on device' => 'ENOSPC',
        'Too many open files' => 'EMFILE',
        'Too many open files in system' => 'ENFILE',
        'No such device or address' => 'ENXIO',
        'Operation not supported' => 'EOPNOTSUPP',
        'Not supported' => 'ENOTSUP',
        'Function not implemented' => 'ENOSYS',
        'Input/output error' => 'EIO',
        // From readlink on Windows, in the spellings of two PHP versions.
        ', error 2)' => 'ENOENT',
        ', error 2' => 'ENOENT',
        ', error 3)' => 'ENOENT',
        ', error 3' => 'ENOENT',
    ];

    /**
     * @template T
     *
     * @param callable(): (T|false) $run
     *
     * @return T
     */
    public static function must(callable $run): mixed
    {
        $warning = self::warningOf($run, $result);
        if (false === $result) {
            throw new OsError(self::errnoOf($warning));
        }

        return $result;
    }

    /**
     * The same, with null for a failure that has one of these errnos.
     *
     * @template T
     *
     * @param list<string>|null $errnos null: any failure
     * @param callable(): (T|false) $run
     *
     * @return T|null
     */
    public static function ignore(?array $errnos, callable $run): mixed
    {
        try {
            return self::must($run);
        } catch (OsError $e) {
            return null === $errnos || in_array($e->errno, $errnos, true) ? null : throw $e;
        }
    }

    /** @return array<int|string, int> */
    public static function lstat(string $path): array
    {
        try {
            return self::must(static fn () => lstat($path));
        } catch (OsError) {
        }

        // lstat's warning has no reason in it. readlink looks the name up the same way, and says why.
        self::ignore(['EINVAL'], static fn () => readlink($path));

        // It is there now.
        return self::must(static fn () => lstat($path));
    }

    /** null: no link is there. */
    public static function readLink(string $path): ?string
    {
        // On Windows readlink also answers for what is no link, with the path itself.
        if (Lookup::WINDOWS && !is_link($path)) {
            return null;
        }

        return self::ignore(['EINVAL', 'ENOENT', 'ENOTDIR'], static fn () => readlink($path));
    }

    /**
     * The names, read one by one so that a limit ends the listing. A disk that fails part way gives a short list.
     *
     * @return \Generator<int, string>
     */
    public static function eachName(string $dir): \Generator
    {
        $listing = self::must(static fn () => opendir($dir));

        return (static function () use ($listing): \Generator {
            try {
                while (false !== ($name = readdir($listing))) {
                    // Windows can turn a letter into a separator when PHP's default_charset is not UTF-8.
                    if (Lookup::WINDOWS && false !== strpbrk($name, '/\\')) {
                        throw new OsError('EILSEQ');
                    }
                    if ('.' !== $name && '..' !== $name) {
                        yield $name;
                    }
                }
            } finally {
                closedir($listing);
            }
        })();
    }

    /**
     * @param array<int|string, int> $a
     * @param array<int|string, int> $b
     */
    public static function same(array $a, array $b): bool
    {
        return [$a['dev'], $a['ino']] === [$b['dev'], $b['ino']];
    }

    /**
     * fopen, and the path in /proc to the open file. PHP hides its number, but the OS takes the lowest free one.
     *
     * @return array{resource, string}
     */
    public static function openNumbered(string $path, string $mode): array
    {
        clearstatcache();
        for ($number = 0; is_link('/proc/self/fd/'.$number); ++$number);
        $held = '/proc/self/fd/'.$number;
        $handle = self::open($path, $mode);
        $opened = self::must(static fn () => fstat($handle));
        if (!is_link($held) || !self::same($opened, self::must(static fn () => stat($held)))) {
            fclose($handle);

            throw new OsError(OsError::SWAPPED);
        }

        return [$handle, $held];
    }

    /** A new, empty file. Both calls hand the OS the name as it is, and neither hands over a handle. */
    public static function create(string $path, int $mode): void
    {
        // Off Linux mknod is for the root user only.
        if ('Linux' === PHP_OS_FAMILY && function_exists('posix_mknod')) {
            self::warningOf(static fn () => posix_mknod($path, POSIX_S_IFREG | $mode), $made);
            if (true !== $made) {
                throw new OsError(self::errnoOf(posix_strerror(posix_get_last_error())));
            }

            return;
        }
        // touch takes no mode: 0666, less the umask. That is process-wide, so it is only tightened, and only here.
        // It sets the times by name afterwards, and follows a link that took the name.
        $mask = umask(0777 & ~$mode);

        try {
            self::must(static fn () => touch($path));
        } finally {
            umask($mask);
        }
    }

    /** @return resource */
    public static function open(string $path, string $mode)
    {
        // fopen remembers for two minutes where a link led.
        clearstatcache(true);

        try {
            // e is O_CLOEXEC: a process that is started meanwhile must not inherit a directory.
            return self::must(static fn () => fopen($path, $mode.'e'));
        } catch (OsError $e) {
            throw 'ENOENT' === $e->errno && function_exists('scandir') ? self::whyNotFollowed($path) : $e;
        }
    }

    /** For a file or a link. Windows removes a link to a directory the way it removes a directory. */
    public static function unlink(string $path): void
    {
        self::must(static fn () => (Lookup::WINDOWS && rmdir($path)) || unlink($path));
    }

    /** @param resource $handle */
    public static function write($handle, string $chunk): void
    {
        for ($written = 0; $written < strlen($chunk); $written += $count) {
            $count = self::must(static fn () => fwrite($handle, substr($chunk, $written)) ?: false);
        }
    }

    /** fopen says ENOENT for a loop and below a file, and stat gives no reason. The warning of scandir has it. */
    public static function whyNotFollowed(string $path): OsError
    {
        try {
            self::must(static fn () => scandir($path, SCANDIR_SORT_NONE));
        } catch (OsError $e) {
            return $e;
        }

        return new OsError('UNKNOWN');
    }

    public static function currentUid(): int
    {
        if (function_exists('posix_geteuid')) {
            return posix_geteuid();
        }
        // ext-posix is optional. A file this process creates belongs to it.
        $probe = self::must(static fn () => tmpfile());

        try {
            return self::must(static fn () => fstat($probe))['uid'];
        } finally {
            fclose($probe);
        }
    }

    /**
     * Runs a call with its warnings caught, whatever error handler the program has installed. Returns the last one.
     *
     * @param callable(): mixed $run
     */
    public static function warningOf(callable $run, mixed &$result = null): ?string
    {
        $warning = null;
        set_error_handler(static function (int $level, string $message) use (&$warning): bool {
            $warning = $message;

            return true;
        });

        try {
            $result = $run();
        } finally {
            restore_error_handler();
        }

        return $warning;
    }

    /** Text that stays unknown is a refusal with ErrorCode::Io, never an absent file. */
    private static function errnoOf(?string $warning): string
    {
        if (null === $warning) {
            return 'UNKNOWN';
        }
        foreach (self::ERRNO_BY_TEXT as $text => $errno) {
            if (str_ends_with($warning, $text)) {
                return $errno;
            }
        }
        // setlocale(LC_ALL, ...) translates these texts. So the errnos after which the module goes on are asked for in
        // today's language, by provoking each on a path whose answer is known. Every other one is UNKNOWN then.
        $missing = DIRECTORY_SEPARATOR.Lookup::tempName();
        $temp = sys_get_temp_dir();
        $samples = [
            'EINVAL' => static fn () => function_exists('readlink') && readlink(__FILE__),
            'ENOENT' => static fn () => function_exists('readlink')
                ? readlink(__DIR__.$missing)
                : fopen(__DIR__.$missing, 'rb'),
            'EEXIST' => static fn () => mkdir(__DIR__),
            'ENOTDIR' => static fn () => function_exists('scandir') && scandir(__FILE__),
            // In a directory that cannot be written the answer is EACCES.
            'EPERM' => static fn () => function_exists('link') && is_writable($temp) && link($temp, $temp.$missing),
        ];
        foreach ($samples as $errno => $provoke) {
            $sample = self::warningOf($provoke) ?? '';
            $colon = strrpos($sample, ': ');
            if (false !== $colon && str_ends_with($warning, substr($sample, $colon))) {
                return $errno;
            }
        }

        return 'UNKNOWN';
    }
}
