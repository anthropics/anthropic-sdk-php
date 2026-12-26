<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * The one way to the file system. An untrusted path is checked inside the call that uses it.
 * A Root is a directory that untrusted paths cannot leave. A path is relative and from anyone, and '' is the root.
 * - Confinement: no call on a Root reaches anything outside it. Against code that writes in the root in the middle of a
 *   call, this holds only on Linux with /proc and ext-posix, on a build that is not ZTS, with no open_basedir set.
 * - Read-only directories: no call changes what the caller marked. This does not hold against such code, or against
 *   whoever can rename the directory. Without mbstring and intl, names are compared by bytes, but for ASCII case.
 * - Secrets and modes: what a call creates is owner-only, whatever the umask is, but for a download. A secret or config
 *   file that another user could have written is refused. Its parent directories are not checked, and the root user
 *   skips the owner check. Without ext-posix a default ACL can open a new file to others until its mode is set.
 * - Bounds: a call ends and stays within its caps, but not against such code. readUncheckedFile, openUploadFile and
 *   writeDownloadFile of SecureFs have none.
 * - Terminal-safe text: what a call returns holds no character that a terminal acts on, but for the path from locate.
 * - Windows: it has no owners and none of these modes, so Secrets and modes does not hold. Nor does Read-only
 *   directories for a path that goes through a link. A link or junction in a root is refused, wherever it leads.
 * - disable_functions: a Root needs readlink, scandir, link and, on some builds, symlink. The calls of SecureFs on a
 *   single file do not, but without scandir they take a link that loops for a missing file. Without fsync a write is
 *   not synced. A checked read, and every write but a download, needs posix_geteuid or tmpfile.
 *
 * @internal
 */
class Root
{
    final private function __construct(protected readonly State $state) {}

    /** The directory at a trusted path. Links on the way are followed, so no untrusted party may write on the way. */
    public static function at(TrustedPath $dir, ReplacedFiles $replacedFiles): self
    {
        return new self(new State($dir->value(), [], ReplacedFiles::KeepPermissions === $replacedFiles, []));
    }

    /**
     * The same, created owner-only with any missing parents. One that is there is taken as it is, owner and mode too.
     */
    public static function ensure(TrustedPath $dir, ReplacedFiles $replacedFiles): self
    {
        Lookup::makeDirectories($dir->value());

        return self::at($dir, $replacedFiles);
    }

    /**
     * The first of dirs that holds path, and the way from there. A relative path starts at the first.
     *
     * @param list<TrustedPath> $dirs
     *
     * @return array{self, string}
     */
    public static function locate(array $dirs, string $path, ReplacedFiles $replacedFiles): array
    {
        $tops = array_map(static fn (TrustedPath $dir) => $dir->value(), $dirs);
        $start = [] === $tops || Lookup::isAbsolute($path) ? '' : $tops[0].'/';
        $names = Lookup::collapse($start.$path);
        clearstatcache(true);
        foreach ($tops as $i => $top) {
            foreach ([$top, Os::ignore(null, static fn () => realpath($top)) ?? $top] as $spelling) {
                $prefix = Lookup::splitPath($spelling);
                if (Lookup::startsWith($names, $prefix)) {
                    return [self::at($dirs[$i], $replacedFiles), implode('/', array_slice($names, count($prefix)))];
                }
            }
        }

        throw new SecureFsException(ErrorCode::EscapesRoot, $path);
    }

    /** The whole file, or null if there is none. */
    public function read(string $path, ?int $maxBytes): ?string
    {
        try {
            return Lookup::withFile(
                $this->state,
                $path,
                static fn ($handle) => Lookup::readCapped($handle, $maxBytes ?? PHP_INT_MAX, $path),
            );
        } catch (SecureFsException $e) {
            return Lookup::absent($e) ? null : throw $e;
        }
    }

    /**
     * The file in chunks, or null if there is none. It is closed when use ends.
     * Null from use cannot be told from no file.
     *
     * @template T
     *
     * @param callable(int, iterable<string>): T $use given the size and the chunks
     *
     * @return T|null
     */
    public function readStream(string $path, callable $use): mixed
    {
        // A not-found that use itself throws does not mean that there is no file.
        $opened = false;

        try {
            return Lookup::withFile($this->state, $path, static function ($handle, int $size) use ($use, &$opened) {
                $opened = true;

                return $use($size, Lookup::chunks($handle));
            });
        } catch (SecureFsException $e) {
            return !$opened && Lookup::absent($e) ? null : throw $e; // @phpstan-ignore booleanNot.alwaysTrue
        }
    }

    /** What is at the path, or null if nothing is. */
    public function stat(string $path): ?Stat
    {
        $stat = static function (Dir $dir, ?string $leaf): Stat {
            $st = Os::lstat($dir->at($leaf ?? '.'));

            return new Stat(self::kindOf($st), ...self::infoOf($st));
        };

        try {
            return Lookup::lookup($this->state, Lookup::parsePath($path), $path, $stat, followLeaf: true);
        } catch (SecureFsException $e) {
            return Lookup::absent($e) ? null : throw $e;
        }
    }

    /**
     * Calls visit for every entry below path, sorted, parents first. Links are reported and never entered.
     * visit can return Verdict::Skip to stay out of a directory, or Verdict::Stop.
     * A directory more than 128 levels down is refused.
     *
     * @param int|null $maxEntries how many entries the call may list in all
     * @param int|null $maxDepth 1 lists the directory itself. null is the whole tree.
     * @param callable(Entry): (Verdict|null) $visit
     */
    public function walk(
        string $path,
        IfUnlistable $ifUnlistable,
        ?int $maxEntries,
        ?int $maxDepth,
        callable $visit,
    ): void {
        $entriesLeft = $maxEntries ?? PHP_INT_MAX;
        $maxDepth ??= PHP_INT_MAX;
        // An entry that was removed since it was listed is not a gap in the listing.
        $gone = IfUnlistable::Skip === $ifUnlistable ? null : ['ENOENT', OsError::SWAPPED];
        // False: the caller said stop.
        $descend = static function (Dir $dir, int $depth, string ...$names) use (
            &$descend,
            &$entriesLeft,
            $ifUnlistable,
            $gone,
            $path,
            $visit,
            $maxDepth,
        ): bool {
            try {
                // The portable lookup only finds out here that a directory cannot be opened.
                $opened = Os::ignore(1 === $depth ? [] : $gone, static fn () => Os::eachName($dir->self()));
                if (null === $opened) {
                    return true;
                }
                $listed = [];
                foreach ($opened as $name) {
                    if (1 === preg_match(Lookup::TEMP_NAME, $name)) {
                        continue;
                    }
                    // Only names that the other methods would take back.
                    if (null !== Lookup::nameProblem($name, Lookup::WINDOWS)) {
                        if (IfUnlistable::Refuse === $ifUnlistable) {
                            $detail = 'the directory has a name that cannot be listed';

                            throw new SecureFsException(ErrorCode::InvalidPath, $path, detail: $detail);
                        }

                        continue;
                    }
                    if (--$entriesLeft < 0) {
                        throw new SecureFsException(ErrorCode::LimitExceeded, $path);
                    }
                    $listed[] = $name;
                }
                // By bytes, which is also by code point.
                sort($listed, SORT_STRING);
                foreach ($listed as $name) {
                    $st = Os::ignore($gone, static fn () => Os::lstat($dir->at($name)));
                    if (null === $st) {
                        continue;
                    }
                    $kind = self::kindOf($st);
                    $verdict = $visit(new Entry(implode('/', [...$names, $name]), $kind, ...self::infoOf($st)));
                    if (Verdict::Stop === $verdict) {
                        return false;
                    }
                    if (Kind::Dir !== $kind || Verdict::Skip === $verdict || $depth >= $maxDepth) {
                        continue;
                    }
                    if ($depth > Lookup::MAX_LEVELS) {
                        throw new SecureFsException(ErrorCode::InvalidPath, $path);
                    }
                    $child = Os::ignore($gone, static fn () => $dir->open($name));
                    if ($child instanceof Dir && !$descend($child, $depth + 1, ...[...$names, $name])) {
                        return false;
                    }
                }

                return true;
            } finally {
                $dir->close();
            }
        };
        $names = Lookup::parsePath($path);
        $start = static fn (Dir $dir, ?string $leaf) => $descend(Lookup::openLeafDir($dir, $leaf, $path), 1, ...$names);
        Lookup::lookup($this->state, $names, $path, $start, followLeaf: true);
    }

    /** Creates the file. If one is there already, Replace swaps it atomically and Refuse throws. */
    public function write(string $path, string|Stream $data, IfExists $ifExists): void
    {
        $replace = IfExists::Replace === $ifExists;
        $write = function (Dir $dir, ?string $leaf) use ($replace, $data, $path): void {
            if (null === $leaf) {
                throw new SecureFsException($replace ? ErrorCode::NotAFile : ErrorCode::Exists, $path);
            }
            $existing = Lookup::lstatIfThere($dir->at($leaf));
            if (null !== $existing && !$replace) {
                throw new SecureFsException(ErrorCode::Exists, $path);
            }
            if (null !== $existing && Kind::File !== self::kindOf($existing)) {
                throw new SecureFsException(ErrorCode::NotAFile, $path);
            }
            $mode = null !== $existing && $this->state->keepPermissions ? $existing['mode'] & 0777 : Lookup::FILE_MODE;
            Lookup::writeFile($dir, $leaf, $replace, $mode, $data, $path);
        };
        $names = Lookup::parsePath($path);
        Lookup::lookup($this->state, $names, $path, $write, followLeaf: $replace, makeParents: true, changes: true);
    }

    /** Removes a file or a link. */
    public function remove(string $path): void
    {
        Lookup::withEntry($this->state, $path, static function (Dir $dir, string $leaf) use ($path): void {
            if (Kind::Dir === self::kindOf(Os::lstat($dir->at($leaf)))) {
                throw new SecureFsException(ErrorCode::NotAFile, $path);
            }
            Os::unlink($dir->at($leaf));
        });
    }

    /**
     * Removes what is at the path, with everything in it. Nothing there is no failure. Links are removed, not entered.
     * The root itself is refused, and so is a directory more than 128 levels down or a host path too long for fopen.
     */
    public function removeTree(string $path): void
    {
        try {
            Lookup::withEntry($this->state, $path, Lookup::removeEntry(...));
        } catch (SecureFsException $e) {
            if (ErrorCode::NotFound !== $e->errorCode) {
                throw $e;
            }
        }
    }

    /** Moves a file or directory. Refuses if the destination exists. */
    public function rename(string $from, string $to): void
    {
        Lookup::withEntry($this->state, $from, function (Dir $dir, string $leaf) use ($to): void {
            Os::lstat($dir->at($leaf));
            $move = static function (Dir $toDir, ?string $toLeaf) use ($dir, $leaf, $to): void {
                if (null === $toLeaf) {
                    throw new SecureFsException(ErrorCode::Exists, $to);
                }
                Lookup::renameNoReplace($dir->at($leaf), $toDir->at($toLeaf));
            };
            $names = Lookup::parsePath($to);
            Lookup::lookup($this->state, $names, $to, $move, followLeaf: false, makeParents: true, changes: true);
        });
    }

    /**
     * Writes a whole directory in this one, or nothing. One name, from anyone. Refuses if it exists at the start.
     * maxEntries counts what the call creates, not what is handed in.
     *
     * @param iterable<TreeEntry> $entries
     */
    public function writeTree(string $name, iterable $entries, ?int $maxEntries, ?int $maxTotalBytes): OwnedRoot
    {
        $state = $this->state;
        $entriesLeft = $maxEntries ?? PHP_INT_MAX;
        $count = static function () use (&$entriesLeft, $name): void {
            if (--$entriesLeft < 0) {
                throw new SecureFsException(ErrorCode::LimitExceeded, $name);
            }
        };
        $budget = $maxTotalBytes ?? PHP_INT_MAX;
        $writeEntry = static function (TreeEntry $entry, Dir $dir, ?string $leaf) use ($count, &$budget): void {
            if (null === $leaf) {
                throw new SecureFsException(ErrorCode::InvalidPath, $entry->path);
            }
            if (Kind::Dir === $entry->kind) {
                if (Lookup::mkdirIfMissing($dir->at($leaf))) {
                    $count();
                }

                return;
            }
            $count();
            $mode = $entry->executable ? Lookup::EXECUTABLE_MODE : Lookup::FILE_MODE;
            Lookup::writeFile($dir, $leaf, false, $mode, $entry->content, $entry->path, $budget);
        };
        // The parent stays open throughout, so that the last step and the removal after a failure reach the same
        // directory.
        $floor = Lookup::lookup(
            $state,
            [Lookup::parseName($name)],
            $name,
            static function (Dir $dir, ?string $leaf, array $names) use ($state, $name, $entries, $count, $writeEntry) {
                if (null !== Lookup::lstatIfThere($dir->at($name))) {
                    throw new SecureFsException(ErrorCode::Exists, $name);
                }
                $temp = Lookup::tempName();
                Os::must(static fn () => mkdir($dir->at($temp), Lookup::DIR_MODE));

                try {
                    $staged = $state->withFloor([...array_slice($names, 0, -1), $temp]);
                    foreach ($entries as $entry) {
                        Lookup::lookup(
                            $staged,
                            Lookup::parsePath($entry->path),
                            $entry->path,
                            static fn (Dir $dir, ?string $leaf) => $writeEntry($entry, $dir, $leaf),
                            followLeaf: false,
                            makeParents: true,
                            onMkdir: $count,
                        );
                    }
                    Os::must(static fn () => rename($dir->at($temp), $dir->at($name)));
                } catch (\Throwable $e) {
                    Os::ignore(null, static fn () => Lookup::removeEntry($dir, $temp));

                    throw $e;
                }

                return $names;
            },
            followLeaf: false,
            changes: true,
        );

        return new OwnedRoot($state->withFloor($floor, keepPermissions: false));
    }

    /**
     * A narrower root at a directory in this one, created if it is missing. One name, from anyone, and never a path.
     */
    public function ensureRoot(string $name): self
    {
        Lookup::parseName($name);

        try {
            $floor = Lookup::lookup(
                $this->state,
                [$name],
                $name,
                static function (Dir $dir, ?string $leaf, array $names) use ($name) {
                    Lookup::openLeafDir($dir, $leaf, $name)->close();

                    return $names;
                },
                followLeaf: true,
            );
        } catch (SecureFsException $e) {
            if (ErrorCode::NotFound !== $e->errorCode) {
                throw $e;
            }
            // The extra name is never touched: it makes the directory itself one of the parents to create.
            $floor = Lookup::lookup(
                $this->state,
                [$name, Lookup::tempName()],
                $name,
                static fn (Dir $dir, ?string $leaf, array $names) => array_slice($names, 0, -1),
                followLeaf: false,
                makeParents: true,
                changes: true,
            );
        }

        return new self($this->state->withFloor($floor));
    }

    /** A new directory in this one. Refuses if anything is already there. One name, like ensureRoot. */
    public function createRoot(string $name): OwnedRoot
    {
        $floor = Lookup::lookup(
            $this->state,
            [Lookup::parseName($name)],
            $name,
            static function (Dir $dir, ?string $leaf, array $names) use ($name) {
                Lookup::mkdirIfMissing($dir->at($name)) ?: throw new OsError('EEXIST');

                return $names;
            },
            followLeaf: false,
            changes: true,
        );

        return new OwnedRoot($this->state->withFloor($floor, keepPermissions: false));
    }

    /**
     * The same root, refusing every change under these directories, by any path or link. Touches nothing.
     *
     * @param list<TrustedPath> $dirs
     */
    public function withReadOnly(array $dirs): self
    {
        $readOnly = [...$this->state->readOnly, ...array_map(static fn (TrustedPath $dir) => $dir->value(), $dirs)];

        return new self(new State($this->state->top, $this->state->floor, $this->state->keepPermissions, $readOnly));
    }

    /**
     * Where something inside this root is on the host, for a process to be spawned on it.
     * The process looks the path up again, so what was checked here holds for this instant only.
     */
    public function pathForSubprocess(string $path): SubprocessPath
    {
        return Lookup::lookup(
            $this->state,
            Lookup::parsePath($path),
            $path,
            function (Dir $dir, ?string $leaf, array $names): SubprocessPath {
                Os::lstat($dir->at($leaf ?? '.'));
                clearstatcache(true);
                $top = Os::must(fn () => realpath($this->state->top));
                $parts = [rtrim($top, DIRECTORY_SEPARATOR), ...$names];
                $path = [] === $names ? $top : implode(DIRECTORY_SEPARATOR, $parts);

                // The constructor is private, and PHP has no other way to let one class alone call it.
                return \Closure::bind(static fn () => new SubprocessPath($path), null, SubprocessPath::class)();
            },
            followLeaf: true,
        );
    }

    /** @param array<int|string, int> $st */
    private static function kindOf(array $st): Kind
    {
        return match ($st['mode'] & Os::TYPE) {
            Os::FILE => Kind::File,
            Os::DIR => Kind::Dir,
            Os::LINK => Kind::Link,
            default => Kind::Other,
        };
    }

    /**
     * @param array<int|string, int> $st
     *
     * @return array{size: int, mtimeNs: int, ctimeNs: int, executable: bool}
     */
    private static function infoOf(array $st): array
    {
        return [
            'size' => $st['size'],
            'mtimeNs' => $st['mtime'] * 1_000_000_000,
            'ctimeNs' => $st['ctime'] * 1_000_000_000,
            'executable' => 0 !== ($st['mode'] & 0100),
        ];
    }
}
