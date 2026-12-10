<?php

declare(strict_types=1);

namespace Anthropic\Core\Concerns;

use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion;
use Anthropic\Core\Conversion\CoerceState;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\ModelOf;
use Anthropic\Core\Util;

/**
 * @internal
 *
 * @template-covariant Shape of array<string, mixed>
 */
trait SdkModel
{
    private static ModelOf $converter;

    /**
     * @var array<string, mixed> keeps track of undocumented data
     */
    private array $_data = [];

    /**
     * @var array<string, mixed> values as received, where an array can't tell `{}` from `[]`
     */
    private array $_received = [];

    /**
     * @internal
     *
     * @return array<string, mixed>
     */
    public function __serialize(): array
    {
        $properties = $this->toProperties();

        return array_map(static fn ($v) => self::serialize($v), array: $properties);
    }

    /**
     * @internal
     *
     * @param array<string, mixed> $data
     */
    public function __unserialize(array $data): void
    {
        // Map API field names (e.g. `next_page`) to PHP property names
        // (e.g. `nextPage`) so that callers may pass either form. Page
        // models hydrate directly from the raw API payload via this method.
        $apiToProperty = [];
        foreach (self::$converter->properties as $name => $info) {
            if ($info->apiName !== $name) {
                $apiToProperty[$info->apiName] = $name;
            }
        }

        foreach ($data as $key => $value) {
            if (
                !array_key_exists($key, array: self::$converter->properties)
                && array_key_exists($key, array: $apiToProperty)
            ) {
                $key = $apiToProperty[$key];
            }

            // @phpstan-ignore-next-line argument.type
            $this->offsetSet($key, value: $value);
        }
    }

    /**
     * @internal
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        // A new array, because a write to the one from `toProperties()` goes through any live reference to a property.
        $printed = [];

        foreach ($this->toProperties() as $name => $value) {
            $info = self::$converter->properties[$name] ?? self::$converter->propertiesByApiName[$name] ?? null;
            $printed[$name] = $info?->sensitive ? 'REDACTED' : self::debug($value);
        }

        return $printed;
    }

    /**
     * @internal
     */
    public function __toString(): string
    {
        return Util::prettyEncodeJson($this->__debugInfo());
    }

    /**
     * @internal
     *
     * Magic get is intended to occur when we have manually unset
     * a native class property, indicating an omitted value,
     * or a property overridden with an incongruent type.
     *
     * @throws \Exception
     */
    public function __get(string $key): mixed
    {
        if (!array_key_exists($key, array: self::$converter->properties)) {
            throw new \RuntimeException("Property '{$key}' does not exist in ".static::class);
        }

        // The unset property was overridden by a value with an incongruent type.
        // It's forbidden for an optional value to be `null` in the payload.
        if (array_key_exists($key, array: $this->_data)) {
            throw new \Exception(
                "The {$key} property is overridden, use the array access ['{$key}'] syntax to the raw payload property.",
            );
        }

        // A property which was unset because its value was omitted is being accessed.
        // Return null to match user's expectations.
        // @phpstan-ignore-next-line return.type
        return null;
    }

    /**
     * @internal
     *
     * @return Shape
     */
    public function toProperties(): array
    {
        // array_replace, not spread: extra data keeps the payload's numeric-string keys, which PHP stores as integers and spread renumbers.
        // @phpstan-ignore-next-line return.type
        return array_replace(Util::get_object_vars($this), $this->_data);
    }

    /**
     * @internal
     *
     * @return array<string, mixed> the properties, as received where they still equal what was received
     */
    public function toSend(): array
    {
        $properties = $this->toProperties();
        foreach ($this->_received as $name => $received) {
            if (($properties[$name] ?? null) === Util::plainArrays($received)) {
                // A new array, for the same reason as in `__debugInfo()`.
                $properties = array_replace($properties, [$name => $received]);
            }
        }

        return $properties;
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function offsetExists(mixed $offset): bool
    {
        self::requireStringOffset($offset);

        if (array_key_exists($offset, array: $this->_data)) {
            return true;
        }

        if (array_key_exists($offset, array: self::$converter->properties)) {
            return isset($this->{$offset})
                || self::$converter->properties[$offset]->property->isInitialized($this);
        }

        return false;
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function &offsetGet(mixed $offset): mixed
    {
        self::requireStringOffset($offset);

        // @phpstan-ignore-next-line function.alreadyNarrowedType
        if (!$this->offsetExists($offset)) {
            $null = null;

            return $null;
        }

        if (array_key_exists($offset, array: $this->_data)) {
            // @phpstan-ignore-next-line return.type
            return $this->_data[$offset];
        }

        // @phpstan-ignore-next-line return.type
        return $this->{$offset};
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
        self::requireStringOffset($offset);

        $type = array_key_exists($offset, array: self::$converter->properties)
            ? self::$converter->properties[$offset]->type
            : 'mixed';

        $received = Conversion::coerce($type, value: $value, state: new CoerceState(translateNames: false));
        $coerced = Util::plainArrays($received);
        unset($this->_received[$offset]);
        if ($coerced !== $received) {
            $this->_received[$offset] = $received;
        }

        // Only API properties are set from data, so a key can't reach private state such as `_data`.
        if (array_key_exists($offset, array: self::$converter->properties)) {
            try {
                // @phpstan-ignore-next-line assign.propertyType
                $this->{$offset} = $coerced;
                unset($this->_data[$offset]);

                return;
                // @phpstan-ignore-next-line catch.neverThrown
            } catch (\TypeError) {
                unset($this->{$offset});
            }
        }

        $this->_data[$offset] = $coerced;
    }

    /**
     * @internal
     *
     * @param key-of<Shape> $offset
     */
    public function offsetUnset(mixed $offset): void
    {
        self::requireStringOffset($offset);

        if (array_key_exists($offset, array: self::$converter->properties)) {
            unset($this->{$offset});
        }

        unset($this->_data[$offset]);
    }

    /**
     * @internal
     *
     * @return array<string, mixed>|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        // stdClass when no properties are set, so json_encode renders {} rather than [].
        // @phpstan-ignore-next-line argument.type
        return Conversion::dump(self::converter(), value: $this);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        // @phpstan-ignore-next-line argument.type
        return self::converter()->from($data);
    }

    /**
     * @internal
     */
    public static function converter(): Converter
    {
        if (isset(self::$converter)) {
            return self::$converter;
        }

        $class = new \ReflectionClass(static::class);

        return self::$converter = new ModelOf($class);
    }

    /**
     * @internal
     */
    private function initialize(): void
    {
        static::converter();

        foreach (self::$converter->properties as $name => $info) {
            if ($info->optional) {
                unset($this->{$name});
            }
        }
    }

    /**
     * @internal
     */
    private static function serialize(mixed $value): mixed
    {
        if ($value instanceof BaseModel) {
            return $value->toProperties();
        }

        if (is_array($value)) {
            return array_map(static fn ($v) => self::serialize($v), array: $value);
        }

        return $value;
    }

    /**
     * @internal
     */
    private static function debug(mixed $value): mixed
    {
        if ($value instanceof BaseModel) {
            return $value->__debugInfo();
        }

        if (is_array($value)) {
            return array_map(static fn ($v) => self::debug($v), array: $value);
        }

        return $value;
    }

    /**
     * @internal
     */
    private static function requireStringOffset(mixed $offset): void
    {
        // A separate method: the array-access methods document $offset as a string, so PHPStan reports is_string() there as always true.
        // PHPStan 2.2.4 to 2.2.13 report that for a trait even under an ignore comment, so do not inline this check.
        if (!is_string($offset)) {
            throw new \InvalidArgumentException;
        }
    }
}
