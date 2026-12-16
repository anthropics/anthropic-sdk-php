<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * What one stream brings of an exchange.
 *
 * @internal
 */
final class Answer
{
    /** Bounds the memory for a line that never ends. */
    private const REST_MAX_BYTES = 1024;

    /** What came before the marker. */
    public readonly Head $output;

    /** What follows the marker on its line, once the line is over. */
    public ?string $rest = null;

    /** From the marker on. Until it comes, the last bytes, which may be its start. */
    private string $held = '';

    public function __construct(private readonly string $marker, int $maxBytes)
    {
        $this->output = new Head($maxBytes);
    }

    public function add(string $chunk): void
    {
        if (null !== $this->rest) {
            return;
        }
        $bytes = $this->held.$chunk;
        $at = strpos($bytes, $this->marker);
        $before = false === $at ? max(0, strlen($bytes) - strlen($this->marker) + 1) : $at;
        $this->output->add(substr($bytes, 0, $before));
        $this->held = substr($bytes, $before);
        // Empty until the marker has come.
        $line = substr($this->held, strlen($this->marker), self::REST_MAX_BYTES);
        $length = strcspn($line, "\n");
        if ($length < strlen($line) || self::REST_MAX_BYTES === $length) {
            $this->rest = SecureProcess::toText(substr($line, 0, $length));
        }
    }

    /** The output. If the marker never came, all that did. */
    public function text(): string
    {
        if (!str_contains($this->held, $this->marker)) {
            $this->output->add($this->held);
        }

        return $this->output->text();
    }
}
