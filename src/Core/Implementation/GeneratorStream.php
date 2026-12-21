<?php

declare(strict_types=1);

namespace Anthropic\Core\Implementation;

use Psr\Http\Message\StreamInterface;

/**
 * One read() returns one generator yield. Psr7\Utils::streamFor(Generator)
 * would wrap in PumpStream, whose read($n) keeps pulling until $n bytes are
 * buffered — with an 8KB consumer that parses dozens of frames from the
 * network before yielding the first.
 *
 * @internal
 */
final class GeneratorStream implements StreamInterface
{
    private bool $primed = false;

    /**
     * @param \Generator<string> $source
     * @param bool $readsNetwork whether a `\RuntimeException` of `$source` means that the connection dropped
     */
    public function __construct(private ?\Generator $source, private StreamInterface $inner, private bool $readsNetwork = true) {}

    public function __toString(): string
    {
        return $this->getContents();
    }

    public function read($length): string
    {
        if (null === $this->source) {
            return '';
        }
        if ($this->primed) {
            $this->source->next();
        }
        $this->primed = true;

        return $this->source->valid() ? $this->source->current() : '';
    }

    public function eof(): bool
    {
        return null === $this->source || ($this->primed && !$this->source->valid());
    }

    public function isReadable(): bool
    {
        return true;
    }

    public function close(): void
    {
        $this->source = null;
        $this->inner->close();
    }

    public function detach()
    {
        $this->source = null;

        return $this->inner->detach();
    }

    public function getSize(): ?int
    {
        return null;
    }

    public function tell(): int
    {
        throw new \RuntimeException('Stream is not seekable.');
    }

    public function isSeekable(): bool
    {
        return false;
    }

    public function seek($offset, $whence = SEEK_SET): void
    {
        throw new \RuntimeException('Stream is not seekable.');
    }

    public function rewind(): void
    {
        throw new \RuntimeException('Stream is not seekable.');
    }

    public function isWritable(): bool
    {
        return false;
    }

    public function write($string): int
    {
        throw new \RuntimeException('Stream is not writable.');
    }

    public function getContents(): string
    {
        $out = '';
        while (!$this->eof()) {
            $out .= $this->read(0);
        }

        return $out;
    }

    public function getMetadata($key = null)
    {
        $metadata = $this->readsNetwork ? [] : ['reads_network' => false];

        return null === $key ? $metadata : $metadata[$key] ?? null;
    }
}
