<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * Linux: names resolve against an open descriptor, so a swapped parent cannot redirect them.
 *
 * @internal
 */
final class AnchoredDir extends Dir
{
    // n is O_NONBLOCK, for what a swap can put there.
    private const MODE = 'rn';

    /** @param resource $handle */
    private function __construct(private $handle, private readonly string $path) {}

    public static function top(string $path): self
    {
        return self::holding(...Os::openNumbered($path, self::MODE));
    }

    public function self(): string
    {
        return $this->path;
    }

    /** The path leads to the open file, whatever has its name by then. */
    public function openFile(string $name, string $mode): array
    {
        // fopen resolves the link in /proc itself, takes at most PHP_MAXPATHLEN - 2 bytes, and calls more absent.
        if (strlen(Os::readLink($this->path).'/'.$name) > PHP_MAXPATHLEN - 2) {
            throw new OsError('ENAMETOOLONG');
        }
        [$handle, $held] = Os::openNumbered($this->at($name), $mode);

        return [$this->proven($handle, $name), $held];
    }

    public function close(): void
    {
        fclose($this->handle);
    }

    protected function child(string $name): Dir
    {
        return self::holding(...$this->openFile($name, self::MODE));
    }

    /** @param resource $handle */
    private static function holding($handle, string $held): self
    {
        if (Os::DIR !== (Os::must(static fn () => fstat($handle))['mode'] & Os::TYPE)) {
            fclose($handle);

            throw new OsError('ENOTDIR');
        }

        return new self($handle, $held);
    }
}
