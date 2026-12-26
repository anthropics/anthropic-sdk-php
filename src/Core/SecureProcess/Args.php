<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

use Anthropic\Core\SecureFs\SubprocessPath;
use Anthropic\Core\SecureFs\TrustedPath;

/**
 * An argument list that only Args::of can build.
 *
 * @internal
 */
final class Args
{
    /** @param list<string> $list */
    private function __construct(public readonly array $list) {}

    /**
     * The literal text is split on whitespace and trusted. Each {} takes a value, which is one argument and meets no
     * shell. A value that starts with '-' is refused unless literal text is attached in front of it: --regexp={}.
     *
     * @param literal-string $template nothing looks at run time
     */
    public static function of(string $template, string|TrustedPath|SubprocessPath ...$values): self
    {
        $literals = explode('{}', $template);
        if (count($literals) !== count($values) + 1) {
            $places = count($literals) - 1;

            throw SecureProcessException::invalid("the template has {$places} places for ".count($values).' values');
        }
        $list = [];
        foreach ($literals as $i => $literal) {
            /** @var list<string> $words */
            $words = preg_split('/[ \t\n\x0b\f\r]+/', $literal);
            // The first word touches the value before it, the last word touches the value after it.
            if ($i > 0 && ('' !== array_shift($words) || ([] === $words && $i < count($values)))) {
                throw SecureProcessException::invalid("value {$i} must be followed by whitespace");
            }

            /** @var string $prefix */
            $prefix = $i < count($values) ? array_pop($words) : '';
            array_push($list, ...array_filter($words, static fn (string $word) => '' !== $word));
            if ($i === count($values)) {
                break;
            }
            $value = $values[$i];
            $position = 'value '.($i + 1);
            $text = is_string($value) ? $value : $value->value();
            if (str_contains($text, "\0")) {
                throw SecureProcessException::invalid($position.' contains a NUL');
            }
            // With nothing but dashes in front, the value would choose the option.
            if (1 === preg_match('/^-+$/D', $prefix)) {
                throw SecureProcessException::invalid($position.' would name the option itself');
            }
            if ('' === $prefix && str_starts_with($text, '-')) {
                $fix = 'Attach it to literal text, as in --option={} or ./{}';

                throw SecureProcessException::invalid($position." starts with '-'. ".$fix);
            }
            $list[] = $prefix.$text;
        }

        return new self($list);
    }
}
