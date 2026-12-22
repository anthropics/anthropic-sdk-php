<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * Single files at a trusted path.
 *
 * @internal
 */
final class SecureFs
{
    private const MAX_CHECKED_BYTES = 1024 * 1024; // readSecretFile and readConfigFile

    /** A secret this program wrote, or null if there is none. Refused if anyone else can read or write it. */
    public static function readSecretFile(TrustedPath $path): ?string
    {
        return self::read($path, 0077, 'chmod 600');
    }

    /** A file that decides where secrets go, or null if there is none. Refused if anyone else can change it. */
    public static function readConfigFile(TrustedPath $path): ?string
    {
        return self::read($path, 0022, 'chmod go-w');
    }

    /** No checks and no caps. For a file that someone else puts in place and rotates, such as a projected token. */
    public static function readUncheckedFile(TrustedPath $path): ?string
    {
        return self::read($path, 0, null);
    }

    /**
     * Owner-only from the first instant, replaced atomically. Missing parents are owner-only. A link there is replaced.
     */
    public static function writeSecretFile(TrustedPath $path, string $data): void
    {
        $shown = $path->value();
        Lookup::makeDirectories(dirname($shown));
        // The last name, by bytes. basename reads the path in the current locale.
        $leaf = substr((string) strrchr($shown, DIRECTORY_SEPARATOR), 1);
        $parent = new State(dirname($shown), [], false, []);
        Lookup::lookup($parent, [$leaf], $shown, static function (Dir $dir) use ($leaf, $data, $shown): void {
            Lookup::writeFile($dir, $leaf, true, Lookup::FILE_MODE, $data, $shown);
            // So that the rename itself is on disk after a crash. Best effort: not every file system allows it.
            $directory = Os::ignore(null, static fn () => Os::open($dir->self(), 'rb'));
            if (null !== $directory) {
                Os::ignore(null, static fn () => function_exists('fsync') && fsync($directory));
                fclose($directory);
            }
        }, followLeaf: false);
    }

    /**
     * A file to send, read-only. A failure is an OsError. The caller closes it.
     *
     * @return resource
     */
    public static function openUploadFile(TrustedPath $path)
    {
        return Os::open($path->value(), 'rb');
    }

    /**
     * A response to save, written in place. A new file gets what the umask leaves of 0666. A failure is an OsError.
     * Refuse follows a link that leads nowhere.
     *
     * @param iterable<string> $data
     */
    public static function writeDownloadFile(TrustedPath $path, iterable $data, IfExists $ifExists): void
    {
        $handle = Os::open($path->value(), IfExists::Replace === $ifExists ? 'wb' : 'xb');

        try {
            foreach ($data as $chunk) {
                Os::write($handle, $chunk);
            }
        } finally {
            fclose($handle);
        }
    }

    /**
     * Where a trusted path leads, then, but for Windows, where each link on the way sits. Missing names are kept as
     * written.
     *
     * @return non-empty-list<string>
     */
    public static function resolveTrusted(string $path): array
    {
        try {
            return Lookup::walkTrusted($path)['places'];
        } catch (OsError $e) {
            throw Lookup::translate($e, $path);
        }
    }

    /**
     * Whether a resolved host path is inside one of the directories. For the process module, so that both fold alike.
     *
     * @param list<TrustedPath> $dirs
     *
     * @return \Closure(string): bool
     */
    public static function insideAny(array $dirs): \Closure
    {
        $prefixes = array_map(
            static fn (TrustedPath $dir) => Lookup::fold(Lookup::splitPath(self::resolveTrusted($dir->value())[0])),
            $dirs,
        );

        return static function (string $resolved) use ($prefixes): bool {
            $names = Lookup::fold(Lookup::splitPath($resolved));

            return [] !== array_filter($prefixes, static fn (array $prefix) => Lookup::startsWith($names, $prefix));
        };
    }

    /** One spelling for the names that some file system takes for one entry. Only for refusing: it folds too much. */
    public static function foldName(string $name, bool $windows): string
    {
        if (1 === preg_match('//u', $name) && function_exists('mb_strtolower') && class_exists(\Normalizer::class)) {
            $ignored = '/[\x{200c}-\x{200f}\x{202a}-\x{202e}\x{206a}-\x{206f}\x{feff}]/u';
            $name = (string) preg_replace($ignored, '', $name);
            $name = \Normalizer::normalize($name, \Normalizer::FORM_D) ?: $name;
            // Lower case alone keeps the long s, the dotless i and the final sigma apart, upper case alone the capital
            // sharp s.
            // @phpstan-ignore argument.type
            $name = mb_strtolower(mb_strtoupper(mb_strtolower($name, 'UTF-8'), 'UTF-8'), 'UTF-8');
        }
        // Not strtolower: before PHP 8.2 it goes by the locale, and in a Turkish one I is not i.
        // @phpstan-ignore argument.type
        $name = strtr($name, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz');

        return $windows ? rtrim((string) preg_replace('/:.*\z/s', '', $name), '. ') : $name;
    }

    /**
     * @param int $forbidden the permission bits that must not be set
     * @param string|null $fix null: no checks
     */
    private static function read(TrustedPath $path, int $forbidden, ?string $fix): ?string
    {
        $shown = $path->value();

        try {
            // n is O_NONBLOCK: a FIFO is noticed, not waited for.
            $handle = Os::open($shown, null === $fix ? 'rb' : 'rbn');

            try {
                null === $fix || self::check($handle, $shown, $forbidden, $fix);

                return Lookup::readCapped($handle, null === $fix ? PHP_INT_MAX : self::MAX_CHECKED_BYTES, $shown);
            } finally {
                fclose($handle);
            }
        } catch (OsError $e) {
            $e = Lookup::translate($e, $shown);

            return Lookup::absent($e) ? null : throw $e;
        }
    }

    /** @param resource $handle */
    private static function check($handle, string $shown, int $forbidden, string $fix): void
    {
        $stat = Os::must(static fn () => fstat($handle));
        if (Os::FILE !== ($stat['mode'] & Os::TYPE)) {
            throw new SecureFsException(ErrorCode::NotAFile, $shown);
        }
        // Windows has neither uids nor these mode bits.
        if (Lookup::WINDOWS) {
            return;
        }
        $uid = Os::currentUid();
        // A container that runs as the root user and reads a bind-mounted home is common.
        $ownerOk = 0 === $uid || $stat['uid'] === $uid || 0 === $stat['uid'];
        if (!$ownerOk || 0 !== ($stat['mode'] & $forbidden)) {
            $found = "It belongs to uid {$stat['uid']} with mode ".self::octal($stat['mode']);
            $wanted = "It must belong to uid {$uid} or to the root user, with none of the bits ";
            $detail = "{$found}. {$wanted}".self::octal($forbidden).'. Fix: '.($ownerOk ? $fix : "chown {$uid}");

            throw new SecureFsException(ErrorCode::InsecurePermissions, $shown, detail: $detail);
        }
    }

    private static function octal(int $mode): string
    {
        return sprintf('0%03o', $mode & 0777);
    }
}
