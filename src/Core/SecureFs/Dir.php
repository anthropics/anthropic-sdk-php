<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * A directory reached during a lookup. Every operation on an entry goes through at(name).
 *
 * @internal
 */
abstract class Dir
{
    abstract public function self(): string;

    abstract public function close(): void;

    public function at(string $name): string
    {
        return $this->self().DIRECTORY_SEPARATOR.$name;
    }

    /** The child directory, or the link's target if the entry is a link. */
    public function open(string $name): self|string
    {
        $type = Os::lstat($this->at($name))['mode'] & Os::TYPE;
        if (Os::LINK === $type && null !== ($link = Os::readLink($this->at($name)))) {
            return $link;
        }
        if (Os::DIR !== $type) {
            throw new OsError('ENOTDIR');
        }

        return $this->child($name);
    }

    /**
     * Opens an entry that is not a link. fopen has no O_NOFOLLOW, so what it opened is then compared with the entry.
     *
     * @return array{resource, string} the handle, and a path to change the mode of the file by
     */
    public function openFile(string $name, string $mode): array
    {
        return [$this->proven(Os::open($this->at($name), $mode), $name), $this->at($name)];
    }

    /** An entry that was a directory a moment ago. */
    abstract protected function child(string $name): self;

    /**
     * Device and inode name one file only for as long as something holds it, and the open handle does.
     *
     * @param resource $handle
     *
     * @return resource
     */
    protected function proven($handle, string $name)
    {
        try {
            if (!Os::same(Os::must(static fn () => fstat($handle)), Os::lstat($this->at($name)))) {
                throw new OsError(OsError::SWAPPED);
            }
        } catch (OsError $e) {
            fclose($handle);

            throw $e;
        }

        return $handle;
    }
}
