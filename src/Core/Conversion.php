<?php

declare(strict_types=1);

namespace Anthropic\Core;

use Anthropic\Core\Conversion\CoerceState;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;
use Anthropic\Core\Conversion\DumpState;
use Anthropic\Core\Conversion\EnumOf;

/**
 * @internal
 */
final class Conversion
{
    // PHP reserves these names, so none is a class, and `is_a` with `allow_string` would run the autoloaders on each.
    private const BUILT_IN_TYPES = ['mixed', 'null', 'bool', 'int', 'float', 'string'];

    public static function dump_unknown(mixed $value, DumpState $state): mixed
    {
        if (is_array($value)) {
            return array_map(static fn ($v) => self::dump_unknown($v, state: $state), array: $value);
        }

        if (is_object($value)) {
            if ($value instanceof FileParam) {
                return $value;
            }

            if (is_a($value, class: ConverterSource::class)) {
                return $value::converter()->dump($value, state: $state);
            }

            if (is_a($value, class: \BackedEnum::class)) {
                return $value->value;
            }

            if (is_a($value, class: \DateTimeInterface::class)) {
                return Util::strVal($value);
            }

            if (is_a($value, class: \JsonSerializable::class)) {
                return $value->jsonSerialize();
            }

            $acc = get_object_vars($value);
            $dumped = self::dump_unknown($acc, state: $state);

            return is_array($dumped) && array_is_list($dumped) ? (object) $dumped : $dumped;
        }

        return $value;
    }

    public static function coerce(Converter|ConverterSource|string $target, mixed $value, ?CoerceState $state = null): mixed
    {
        // Only the outermost call has no state, and its result goes to the caller.
        if (is_null($state)) {
            return Util::plainArrays(self::coerce($target, value: $value, state: new CoerceState));
        }

        if ($value instanceof $target && !$value instanceof \BackedEnum) {
            ++$state->yes;

            return $value;
        }

        if (in_array($target, haystack: self::BUILT_IN_TYPES, strict: true)) {
            return self::tryConvert($target, value: $value, state: $state);
        }

        if (is_a($target, class: ConverterSource::class, allow_string: true)) {
            $target = $target::converter();
        }

        if ($target instanceof Converter) {
            return $target->coerce($value, state: $state);
        }

        // BackedEnum class-name targets: wrap in EnumOf so enum values are scored
        // against the enum's cases. Without this, tryConvert's default case scores
        // any class-name target as `no`, even when the value is a valid enum member.
        if (is_a($target, class: \BackedEnum::class, allow_string: true)) {
            return EnumOf::fromBackedEnum($target)->coerce($value, state: $state);
        }

        return self::tryConvert($target, value: $value, state: $state);
    }

    public static function dump(Converter|ConverterSource|string $target, mixed $value, DumpState $state = new DumpState): mixed
    {
        if ($target instanceof Converter) {
            return $target->dump($value, state: $state);
        }

        if (in_array($target, haystack: self::BUILT_IN_TYPES, strict: true)) {
            self::tryConvert($target, value: $value, state: $state);

            return self::dump_unknown($value, state: $state);
        }

        if (is_a($target, class: ConverterSource::class, allow_string: true)) {
            return $target::converter()->dump($value, state: $state);
        }

        // BackedEnum class-name targets: wrap in EnumOf so enum values are scored
        // against the enum's cases. Without this, tryConvert's default case scores
        // any class-name target as `no`, even when the value is a valid enum member.
        if (is_a($target, class: \BackedEnum::class, allow_string: true)) {
            return EnumOf::fromBackedEnum($target)->dump($value, state: $state);
        }

        self::tryConvert($target, value: $value, state: $state);

        return self::dump_unknown($value, state: $state);
    }

    /**
     * The `\DateTime` constructors also accept strings that name no date, like "", "now" or "a", which a `string`
     * variant should keep, as it should a bare date. Only a clean parse that yields a calendar date and a time is an
     * exact match.
     */
    private static function tallyTimestamp(string $value, CoerceState|DumpState $state): void
    {
        $parsed = date_parse($value);
        if (
            0 === $parsed['error_count']
            && 0 === $parsed['warning_count']
            && false !== $parsed['year']
            && false !== $parsed['month']
            && false !== $parsed['day']
            && false !== $parsed['hour']
        ) {
            ++$state->yes;
        } else {
            ++$state->maybe;
        }
    }

    private static function tryConvert(Converter|ConverterSource|string $target, mixed $value, CoerceState|DumpState $state): mixed
    {
        switch ($target) {
            case 'mixed':
                ++$state->yes;

                return $value;

            case 'null':
                if (is_null($value)) {
                    ++$state->yes;

                    return null;
                }

                ++$state->maybe;

                return null;

            case 'bool':
                if (is_bool($value)) {
                    ++$state->yes;

                    return $value;
                }

                ++$state->no;

                return $value;

            case 'int':
                if (is_int($value)) {
                    ++$state->yes;

                    return $value;
                }

                if (is_float($value)) {
                    ++$state->maybe;

                    return (int) $value;
                }

                if (is_string($value) && ctype_digit($value)) {
                    ++$state->maybe;

                    return (int) $value;
                }

                ++$state->no;

                return $value;

            case 'float':
                if (is_numeric($value)) {
                    ++$state->yes;

                    return (float) $value;
                }

                if (is_string($value) && is_numeric($value)) {
                    ++$state->maybe;

                    return (float) $value;
                }

                ++$state->no;

                return $value;

            case 'binary':
            case 'string':
                if (is_string($value)) {
                    ++$state->yes;

                    return $value;
                }

                if (is_numeric($value)) {
                    ++$state->maybe;

                    return (string) $value;
                }

                if ($value instanceof \Generator) {
                    /** @var array<string> $parts */
                    $parts = iterator_to_array($value);

                    return implode('', $parts);
                }

                ++$state->no;

                return $value;

            case 'DateTimeInterface':
            case 'DateTimeImmutable':
                if (is_string($value)) {
                    try {
                        $datetime = new \DateTimeImmutable($value);
                        self::tallyTimestamp($value, state: $state);

                        return $datetime;
                    } catch (\Exception) {
                    }
                }

                ++$state->no;

                return $value;

            case 'DateTime':
                if (is_string($value)) {
                    try {
                        $datetime = new \DateTime($value);
                        self::tallyTimestamp($value, state: $state);

                        return $datetime;
                    } catch (\Exception) {
                    }
                }

                ++$state->no;

                return $value;

            default:
                ++$state->no;

                return $value;
        }
    }
}
