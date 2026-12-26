<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * The path rules, the lookup, and what Root's methods share.
 *
 * @internal
 */
final class Lookup
{
    public const WINDOWS = '\\' === DIRECTORY_SEPARATOR;
    public const FILE_MODE = 0600;
    public const EXECUTABLE_MODE = 0700; // writeTree entries only
    public const DIR_MODE = 0700;
    // Names in a path. walk and removeTree go one level deeper, for writeTree's temporary directory.
    public const MAX_LEVELS = 128;
    public const TEMP_NAME = '/\A\.secure-fs-tmp-[0-9a-f]{16}\z/';
    private const MAX_LINKS = 8; // links followed in one lookup
    // Names looked at in one lookup. A link, and each '..' in its target, starts again from the top.
    private const MAX_STEPS = 8192;
    private const MAX_PATH_BYTES = 4096; // the OS limit for a path
    private const MAX_TRUSTED_LINKS = 40; // the kernel's limit, for a path the OS would resolve itself
    // A trailing dot or space, a colon, a short name, a device with or without an extension.
    private const WINDOWS_ALIAS = '/[. ]\z|:|~[0-9]|\A(?:con|prn|aux|nul|(?:com|lpt)[1-9¹²³]|con(?:in|out)\$) *(?:\.|\z)/iu';

    /** For this module's tests only: null probes again, false forces the portable lookup. */
    public static ?bool $anchoring = null;

    /**
     * @param list<string> $names
     *
     * @return list<string>
     */
    public static function fold(array $names): array
    {
        return array_map(static fn (string $name): string => SecureFs::foldName($name, self::WINDOWS), $names);
    }

    /** Why a name from untrusted input is refused, or null. */
    public static function nameProblem(string $name, bool $windows): ?string
    {
        $alias = $windows && 1 === preg_match(self::WINDOWS_ALIAS, $name);

        return match (true) {
            // The match fails on bytes that are not UTF-8. The comparison of read-only names needs text.
            0 !== preg_match(SecureFsException::UNPRINTABLE, $name) => 'the name has a character that cannot be shown',
            // What a listing leaves out, no input can name. Or an archive could plant what nobody sees.
            1 === preg_match(self::TEMP_NAME, $name) => 'the name is reserved for temporary files',
            $alias => 'Windows takes the name for another file or for a device',
            default => null,
        };
    }

    public static function checkName(string $name, string $shown): void
    {
        $why = self::nameProblem($name, self::WINDOWS);
        if (null !== $why) {
            throw new SecureFsException(ErrorCode::InvalidPath, $shown, detail: $why);
        }
    }

    /**
     * A relative path, as a list of names. The empty list is the root itself.
     *
     * @return list<string>
     */
    public static function parsePath(string $path): array
    {
        if (strlen($path) > self::MAX_PATH_BYTES) {
            throw new SecureFsException(ErrorCode::InvalidPath, $path, detail: 'the path is too long');
        }
        if (self::isAbsolute($path)) {
            throw new SecureFsException(ErrorCode::InvalidPath, $path, detail: 'the path must be relative');
        }
        $names = [];
        foreach (self::splitPath($path) as $part) {
            // Collapsed before lookup: a/../b is b, whatever a is.
            if ('..' !== $part) {
                $names[] = $part;
            } elseif (null === array_pop($names)) {
                throw new SecureFsException(ErrorCode::EscapesRoot, $path);
            }
        }
        if (count($names) > self::MAX_LEVELS) {
            throw new SecureFsException(ErrorCode::InvalidPath, $path, detail: 'the path is too long');
        }
        foreach ($names as $name) {
            self::checkName($name, $path);
        }

        return $names;
    }

    public static function parseName(string $name): string
    {
        if ('..' === $name || [$name] !== self::splitPath($name)) {
            throw new SecureFsException(ErrorCode::InvalidPath, $name, detail: 'one file name is expected');
        }
        self::checkName($name, $name);

        return $name;
    }

    public static function tempName(): string
    {
        return '.secure-fs-tmp-'.bin2hex(random_bytes(8));
    }

    /**
     * @param list<string> $names
     * @param list<string> $prefix
     */
    public static function startsWith(array $names, array $prefix): bool
    {
        return array_slice($names, 0, count($prefix)) === $prefix;
    }

    /** @return list<string> */
    public static function splitPath(string $path): array
    {
        $parts = explode('/', self::WINDOWS ? str_replace('\\', '/', $path) : $path);

        return array_values(array_filter($parts, static fn (string $part) => '' !== $part && '.' !== $part));
    }

    /** @return list<string> the names, with each '..' and the name before it taken out by text alone */
    public static function collapse(string $path): array
    {
        $names = [];
        foreach (self::splitPath($path) as $part) {
            if ('..' === $part) {
                array_pop($names);
            } else {
                $names[] = $part;
            }
        }

        return $names;
    }

    public static function isAbsolute(string $path): bool
    {
        return str_starts_with($path, '/') || (self::WINDOWS && 1 === preg_match('#^([A-Za-z]:)?[\\\/]#', $path));
    }

    /**
     * Looks names up one at a time below the root and hands over the open parent of the last one.
     *
     * @template T
     *
     * @param list<string> $names
     * @param callable(Dir, string|null, list<string>): T $use given dir, leaf and names
     * @param (callable(): void)|null $onMkdir
     *
     * @return T
     */
    public static function lookup(
        State $state,
        array $names,
        string $shown,
        callable $use,
        bool $followLeaf,
        bool $makeParents = false,
        bool $changes = false,
        ?callable $onMkdir = null,
    ): mixed {
        $floor = count($state->floor);
        $guarded = $changes && [] !== $state->readOnly;
        $guard = $guarded ? self::readOnlyGuard($state, $shown) : static function (): void {};
        $parts = [...$state->floor, ...$names];
        $links = 0;
        $steps = 0;
        $follow = static function (int $i, string $target) use (&$parts, &$links, $floor, $shown): void {
            if ($i < $floor || ++$links > self::MAX_LINKS || self::isAbsolute($target)) {
                throw new SecureFsException(ErrorCode::EscapesRoot, $shown);
            }
            $targetParts = self::splitPath($target);
            foreach ($targetParts as $part) {
                if ('..' !== $part) {
                    self::checkName($part, $shown);
                }
            }
            array_splice($parts, $i, 1, $targetParts);
        };
        while (true) {
            $dir = null;
            $i = 0;

            try {
                $dir = self::openTop($state->top);
                for (; $i < count($parts); ++$i) {
                    $part = $parts[$i];
                    if (++$steps > self::MAX_STEPS) {
                        throw new SecureFsException(ErrorCode::EscapesRoot, $shown);
                    }
                    // Only a link's target has '..'. What comes before it is real, so dropping one name is what the OS
                    // does.
                    if ('..' === $part) {
                        if ($i <= $floor) {
                            throw new SecureFsException(ErrorCode::EscapesRoot, $shown);
                        }
                        array_splice($parts, $i - 1, 2);

                        continue 2;
                    }
                    // Everything before position i is real by the time this runs, so the comparison is on real names.
                    $guard(array_slice($parts, 0, $i + 1), $dir->at($part), false);
                    if ($i === count($parts) - 1 && $i >= $floor) {
                        $link = $followLeaf ? Os::readLink($dir->at($part)) : null;
                        if (null === $link) {
                            break;
                        }
                        $follow($i, $link);

                        continue 2;
                    }
                    if ($makeParents && $i >= $floor && self::mkdirIfMissing($dir->at($part)) && null !== $onMkdir) {
                        $onMkdir();
                    }
                    $child = $dir->open($part);
                    if (is_string($child)) {
                        $follow($i, $child);

                        continue 2;
                    }
                    $dir->close();
                    $dir = $child;
                }
                // leaf: null for the root itself. names: the real names from the top, after every link was resolved.
                $leaf = count($parts) > $floor ? $parts[count($parts) - 1] : null;
                $guard($parts, $dir->at($leaf ?? '.'), true);

                return $use($dir, $leaf, $parts);
            } catch (OsError $e) {
                if ('ENOTDIR' === $e->errno && (null === $dir || $i < $floor)) {
                    throw new SecureFsException(ErrorCode::NotADirectory, '', detail: 'the root is not a directory');
                }

                throw self::translate($e, $shown);
            } finally {
                $dir?->close();
            }
        }
    }

    public static function openLeafDir(Dir $dir, ?string $leaf, string $shown): Dir
    {
        // For the root itself a second handle, because the caller closes what it is given.
        $child = $dir->open($leaf ?? '.');
        if (is_string($child)) {
            throw new SecureFsException(ErrorCode::EscapesRoot, $shown);
        }

        return $child;
    }

    public static function openTop(string $path): Dir
    {
        // open_basedir refuses most of /proc/self/fd. A program can set it at any time, so it is asked every time.
        if ('' === (string) ini_get('open_basedir')) {
            // A ZTS build resolves links itself in every call, like fopen. Without ext-posix only touch makes a file.
            $able = 'Linux' === PHP_OS_FAMILY && !PHP_ZTS && function_exists('posix_mknod') && function_exists('readlink');
            // Asked once, and on Linux only. Without a /proc that this process may read, names resolve by path.
            // Any other failure says nothing about /proc, so it is not remembered.
            self::$anchoring ??= $able
                && null !== Os::ignore(['ENOENT', 'EACCES', 'EPERM'], static fn () => Os::lstat('/proc/self/fd'));
            if (self::$anchoring) {
                return AnchoredDir::top($path);
            }
        }
        clearstatcache(true);
        if (true !== Os::ignore(null, static fn () => is_dir($path))) {
            throw Os::whyNotFollowed($path);
        }

        // Windows and a ZTS build drop the dot that stands for the root, and take a link there as a link.
        return new PlainDir((self::WINDOWS || PHP_ZTS ? Os::ignore(null, static fn () => realpath($path)) : null) ?? $path);
    }

    /**
     * places: what resolveTrusted returns.
     * ups: each '..' on the way, as an entry of the directory it steps out of. Moving that directory moves the path.
     *
     * @return array{places: non-empty-list<string>, ups: list<string>}
     */
    public static function walkTrusted(string $path): array
    {
        if (self::WINDOWS) {
            // PHP cannot read where every link leads there. Names that do not exist yet are kept as written.
            $real = static fn (string $up): ?string => Os::ignore(null, static fn () => realpath($up));
            for ($up = $path; null === $real($up) && dirname($up) !== $up; $up = dirname($up));

            return ['places' => [($real($up) ?? $up).substr($path, strlen($up))], 'ups' => []];
        }
        $links = [];
        $ups = [];
        $at = [];
        $rest = self::splitPath($path);
        $text = static fn (string ...$names) => '/'.implode('/', $names);
        $steps = 0;
        while (null !== ($name = array_shift($rest))) {
            if (++$steps > self::MAX_STEPS) {
                throw new OsError('ELOOP');
            }
            $next = [...$at, $name];
            // A link's target can contain '..', and so can a path that is handed over as written.
            if ('..' === $name) {
                $ups[] = $text(...$next);
                array_pop($at);

                continue;
            }
            $target = Os::readLink($text(...$next));
            if (null === $target) {
                $at = $next;

                continue;
            }
            $links[] = $text(...$next);
            if (count($links) > self::MAX_TRUSTED_LINKS) {
                throw new OsError('ELOOP');
            }
            if (self::isAbsolute($target)) {
                $at = [];
            }
            array_unshift($rest, ...self::splitPath($target));
        }

        return ['places' => [$text(...$at), ...$links], 'ups' => $ups];
    }

    /**
     * @template T
     *
     * @param callable(resource, int): T $use given the open file and its size
     *
     * @return T
     */
    public static function withFile(State $state, string $path, callable $use): mixed
    {
        $open = static function (Dir $dir, ?string $leaf) use ($path, $use): mixed {
            if (null === $leaf) {
                throw new SecureFsException(ErrorCode::NotAFile, $path);
            }
            // n is O_NONBLOCK: a FIFO is noticed and not waited for.
            [$handle] = $dir->openFile($leaf, 'rbn');

            try {
                $st = Os::must(static fn () => fstat($handle));
                if (Os::FILE !== ($st['mode'] & Os::TYPE)) {
                    throw new SecureFsException(ErrorCode::NotAFile, $path);
                }

                return $use($handle, $st['size']);
            } finally {
                fclose($handle);
            }
        };

        return self::lookup($state, self::parsePath($path), $path, $open, followLeaf: true);
    }

    /**
     * Reads to the end, not to the size stat reported: the file can grow in between.
     *
     * @param resource $handle
     *
     * @return \Generator<int, string>
     */
    public static function chunks($handle): \Generator
    {
        while ('' !== ($chunk = Os::must(static fn () => fread($handle, 64 * 1024)))) {
            yield $chunk;
        }
    }

    /** @param resource $handle */
    public static function readCapped($handle, int $maxBytes, string $shown): string
    {
        $data = '';
        foreach (self::chunks($handle) as $chunk) {
            $data .= $chunk;
            if (strlen($data) > $maxBytes) {
                throw new SecureFsException(ErrorCode::TooLarge, $shown);
            }
        }

        return $data;
    }

    /** With the parents that are missing, owner-only. A directory that exists is never changed. */
    public static function makeDirectories(string $dir): void
    {
        try {
            Os::must(static fn () => mkdir($dir, self::DIR_MODE, true));
        } catch (OsError $e) {
            clearstatcache();
            if (true === Os::ignore(null, static fn () => is_dir($dir))) {
                return;
            }
            // Something that is no directory is there or on the way. Which errno says so differs between runtimes.
            if (in_array($e->errno, ['EEXIST', 'ENOENT', 'ELOOP'], true)) {
                throw new SecureFsException(ErrorCode::NotADirectory, $dir);
            }

            throw self::translate($e, $dir);
        }
    }

    /** Whether this call made it. */
    public static function mkdirIfMissing(string $path): bool
    {
        // Looked up first, because the mkdir of a ZTS build follows a link that has the name already.
        return null === self::lstatIfThere($path)
            && true === Os::ignore(['EEXIST'], static fn () => mkdir($path, self::DIR_MODE));
    }

    /**
     * @phpstan-impure
     *
     * @return array<int|string, int>|null
     */
    public static function lstatIfThere(string $path): ?array
    {
        return Os::ignore(['ENOENT'], static fn () => Os::lstat($path));
    }

    /**
     * Makes an empty file under a temporary name. A refusing write gives it its own name first and fills it in place.
     *
     * @param int|null $common what is left of a limit on all the files of a tree together
     *
     * @param-out int $common
     */
    public static function writeFile(
        Dir $dir,
        string $leaf,
        bool $replace,
        int $mode,
        string|Stream $data,
        string $shown,
        ?int &$common = null,
    ): void {
        $staged = null !== $common;
        $common ??= is_string($data) ? PHP_INT_MAX : $data->maxBytes ?? PHP_INT_MAX;
        $name = self::tempName();
        Os::create($dir->at($name), self::FILE_MODE);

        try {
            if (!$replace) {
                self::renameNoReplace($dir->at($name), $dir->at($leaf));
                $name = $leaf;
            }
            [$handle, $held] = $dir->openFile($name, 'r+b');

            try {
                // No handle came with the new file. It is empty, has one name and belongs to this process.
                $st = Os::must(static fn () => fstat($handle));
                if ([1, 0, Os::currentUid()] !== [$st['nlink'], $st['size'], $st['uid']]) {
                    throw new OsError(OsError::SWAPPED);
                }
                // Before any data is in the file. Without it the file stays owner-only.
                if (($st['mode'] & 07777) !== $mode) {
                    Os::ignore(Os::NOT_ON_THIS_DISK, static fn () => chmod($held, $mode));
                }
                foreach (is_string($data) ? [$data] : $data->stream as $chunk) {
                    $common -= strlen($chunk);
                    if ($common < 0) {
                        throw new SecureFsException($staged ? ErrorCode::LimitExceeded : ErrorCode::TooLarge, $shown);
                    }
                    Os::write($handle, $chunk);
                }
                // Not for an entry of a tree that is being staged: nothing syncs the rename that puts the tree in
                // place. PHP does not say why an fsync failed, so a disk that cannot sync is a failed write here.
                Os::must(static fn () => $staged || !function_exists('fsync') || fsync($handle));
            } finally {
                // PHP does not say whether a close failed, so a disk that says only then that the data did not fit
                // goes unnoticed.
                fclose($handle);
            }
            if ($replace) {
                Os::must(static fn () => rename($dir->at($name), $dir->at($leaf)));
            }
        } catch (\Throwable $e) {
            Os::ignore(null, static fn () => unlink($dir->at($name)));

            throw $e;
        }
    }

    /** A hard link is refused when the name is taken, and on another mount, where PHP's rename would copy. */
    public static function renameNoReplace(string $from, string $to): void
    {
        // Off Linux, or on a ZTS build, a hard link to a link is one to the file it leads to. So a link is made again.
        $text = 'Linux' === PHP_OS_FAMILY && !PHP_ZTS ? null : Os::readLink($from);
        // symlink, and the link of a ZTS build, would follow a link that has the new name already.
        if (null !== self::lstatIfThere($to)) {
            throw new OsError('EEXIST');
        }

        try {
            // Windows makes links for few users only, and its rename moves one as it is.
            Os::must(static fn () => null === $text ? link($from, $to) : !self::WINDOWS && symlink($text, $to));
        } catch (OsError $e) {
            if (!self::WINDOWS && (null !== $text || !in_array($e->errno, ['EPERM', ...Os::NOT_ON_THIS_DISK], true))) {
                throw $e;
            }
            // A directory, or a disk without links. Linux says so only once it has found both names on one mount.
            if (null !== self::lstatIfThere($to)) {
                throw new OsError('EEXIST');
            }
            Os::must(static fn () => rename($from, $to));

            return;
        }

        try {
            Os::must(static fn () => unlink($from));
        } catch (OsError $e) {
            Os::ignore(null, static fn () => unlink($to));

            throw $e;
        }
    }

    /**
     * For a call that removes or moves what is at the path. The root itself is refused.
     *
     * @param callable(Dir, string): void $use
     */
    public static function withEntry(State $state, string $path, callable $use): void
    {
        $entry = static function (Dir $dir, ?string $leaf) use ($path, $use): void {
            if (null === $leaf) {
                throw new SecureFsException(ErrorCode::InvalidPath, $path);
            }
            $use($dir, $leaf);
        };
        self::lookup($state, self::parsePath($path), $path, $entry, followLeaf: false, changes: true);
    }

    public static function removeEntry(Dir $dir, string $name, int $depth = 1): void
    {
        if (Os::DIR !== (Os::lstat($dir->at($name))['mode'] & Os::TYPE)) {
            Os::unlink($dir->at($name));

            return;
        }
        // Each level holds a directory open.
        if ($depth > self::MAX_LEVELS + 1) {
            throw new OsError('ENAMETOOLONG');
        }
        $child = $dir->open($name);
        if (is_string($child)) {
            Os::unlink($dir->at($name));

            return;
        }

        try {
            foreach (iterator_to_array(Os::eachName($child->self()), false) as $entry) {
                // Or removeTree would take an entry that someone else removed first for a missing tree, and leave the
                // rest.
                Os::ignore(['ENOENT'], static fn () => self::removeEntry($child, $entry, $depth + 1));
            }
        } finally {
            $child->close();
        }
        Os::must(static fn () => rmdir($dir->at($name)));
    }

    public static function translate(OsError $e, string $shown): SecureFsException
    {
        $code = match ($e->errno) {
            'ENOENT' => ErrorCode::NotFound,
            'EEXIST' => ErrorCode::Exists,
            'EISDIR' => ErrorCode::NotAFile,
            'ENOTDIR' => ErrorCode::NotADirectory,
            'ENAMETOOLONG' => ErrorCode::InvalidPath,
            OsError::SWAPPED => ErrorCode::EscapesRoot,
            default => ErrorCode::Io,
        };

        return new SecureFsException($code, $shown, ErrorCode::Io === $code ? $e->errno : null);
    }

    /**
     * A file that is not there, also because its parent is a file, is an ordinary answer. Every other refusal throws.
     * So does a root that is itself no directory, which is the path ''. Or a caller would take the root for gone.
     */
    public static function absent(SecureFsException $e): bool
    {
        return ErrorCode::NotFound === $e->errorCode || (ErrorCode::NotADirectory === $e->errorCode && '' !== $e->path);
    }

    /**
     * Refuses an entry, with its names counted from the top, that is inside a read-only directory. whole: or that
     * contains one.
     * Both sides are resolved first. Every link and every '..' that a read-only path goes through is read-only too.
     *
     * @return \Closure(list<string>, string, bool): void
     */
    private static function readOnlyGuard(State $state, string $shown): \Closure
    {
        $known = $namesAt = [];
        $dirs = [];

        try {
            $top = self::namesOf(self::walkTrusted($state->top)['places'][0], $known, $namesAt);
            foreach ($state->readOnly as $path) {
                ['places' => $places, 'ups' => $ups] = self::walkTrusted($path);
                foreach ($places as $place) {
                    $dirs[] = self::namesOf($place, $known, $namesAt);
                }
                foreach ($ups as $up) {
                    $dirs[] = [...self::namesOf(dirname($up), $known, $namesAt), '..'];
                }
            }
        } catch (OsError) {
            $detail = 'a read-only directory could not be resolved';

            throw new SecureFsException(ErrorCode::ReadOnly, $shown, detail: $detail);
        }
        // What the names lead to so far, by their number. The lookup asks about each entry on the way in turn.
        $real = [$top];

        return static function (array $names, string $entry, bool $whole) use ($dirs, &$known, &$real, $shown): void {
            $last = count($names);
            if ($last > 0) {
                // @phpstan-ignore argument.type
                $real[$last] = self::enter($real[$last - 1], $names[$last - 1], $entry, $known);
            }
            $target = $real[$last];
            foreach ($dirs as $dir) {
                if (self::startsWith($target, $dir) || ($whole && self::startsWith($dir, $target))) {
                    throw new SecureFsException(ErrorCode::ReadOnly, $shown);
                }
            }
        };
    }

    /**
     * Some disks give an entry a second name, such as the short names of a Windows disk on Linux. So an entry counts
     * under the names of the first path that led to it. Windows itself has no such names left: parsePath refuses them.
     *
     * @param list<string> $parent
     * @param array<string, list<string>> $known
     *
     * @return list<string>
     */
    private static function enter(array $parent, string $name, string $entry, array &$known): array
    {
        $names = [...$parent, ...self::fold([$name])];
        clearstatcache();
        // Not there, or open_basedir hides the parents of what it allows.
        $st = self::WINDOWS ? null : Os::ignore(null, static fn () => Os::lstat($entry));

        return null === $st ? $names : $known["{$st['dev']}:{$st['ino']}"] ??= $names;
    }

    /**
     * @param array<string, list<string>> $known
     * @param array<string, list<string>> $namesAt what earlier calls returned, by path
     *
     * @return list<string>
     */
    private static function namesOf(string $path, array &$known, array &$namesAt): array
    {
        $up = dirname($path);
        if ($up === $path) {
            return self::fold(self::splitPath($path));
        }

        return $namesAt[$path] ??= self::enter(self::namesOf($up, $known, $namesAt), basename($path), $path, $known);
    }
}
