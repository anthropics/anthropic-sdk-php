<?php

declare(strict_types=1);

namespace Anthropic\Core\Conversion;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\JsonObject;

/**
 * @internal
 */
final class ModelOf implements Converter
{
    /**
     * @var array<string, PropertyInfo>
     */
    public readonly array $properties;

    /**
     * @var array<string, PropertyInfo>
     */
    public readonly array $propertiesByApiName;

    /**
     * @param \ReflectionClass<BaseModel> $class
     */
    public function __construct(public readonly \ReflectionClass $class)
    {
        $properties = [];

        foreach ($this->class->getProperties() as $property) {
            $attributes = [...$property->getAttributes(Required::class), ...$property->getAttributes(Optional::class)];

            if (!empty($attributes)) {
                $name = $property->getName();
                $properties[$name] = new PropertyInfo($property);
            }
        }
        $this->properties = $properties;
        $this->propertiesByApiName = array_column($properties, column_key: null, index_key: 'apiName');
    }

    public function coerce(mixed $value, CoerceState $state): mixed
    {
        if ($value instanceof $this->class->name) {
            ++$state->yes;

            return $value;
        }

        $value = $value instanceof JsonObject ? (array) $value : $value;
        if (!is_array($value) || (!empty($value) && array_is_list($value))) {
            ++$state->no;

            return $value;
        }

        ++$state->yes;

        $val = [...$value];
        $acc = [];

        foreach ($this->properties as $name => $info) {
            $srcName = $state->translateNames ? $info->apiName : $name;
            if (!array_key_exists($srcName, array: $val)) {
                if ($info->optional) {
                    ++$state->yes;
                } elseif ($info->nullable) {
                    ++$state->maybe;
                } else {
                    ++$state->no;
                }

                continue;
            }

            $item = $val[$srcName];
            unset($val[$srcName]);

            if (is_null($item) && ($info->nullable || $info->optional)) {
                ++$state->yes;
                $acc[$name] = null;
            } else {
                $coerced = Conversion::coerce($info->type, value: $item, state: $state);
                $acc[$name] = $coerced;
            }
        }

        foreach ($val as $name => $item) {
            $acc[$name] = $item;
        }

        // @phpstan-ignore-next-line return.type
        return $this->from($acc);
    }

    public function dump(mixed $value, DumpState $state): mixed
    {
        $isModel = $value instanceof BaseModel;
        if ($isModel) {
            $value = $value->toSend();
        }

        if (is_array($value) && (empty($value) || !array_is_list($value))) {
            // A union should send an empty array as a list if one of its variants is a list.
            if (empty($value) && !empty(array_filter($this->properties, static fn ($info) => !$info->optional))) {
                ++$state->maybe;
            } else {
                ++$state->yes;
            }
            $acc = [];

            foreach ($value as $name => $item) {
                $info = $this->properties[$name] ?? $this->propertiesByApiName[$name] ?? null;
                if (!is_null($info)) {
                    ++$state->yes;
                    if (is_null($item) && !$isModel && !$info->nullable) {
                        continue;
                    }

                    $acc[$info->apiName] = is_null($item)
                        ? null
                        : Conversion::dump($info->type, value: $item, state: $state);
                } else {
                    $acc[$name] = Conversion::dump_unknown($item, state: $state);
                }
            }

            return empty($acc) ? ((object) $acc) : $acc;
        }

        ++$state->no;

        return Conversion::dump_unknown($value, state: $state);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function from(array $data): BaseModel
    {
        $instance = $this->class->newInstanceWithoutConstructor();
        // Omitted nullable properties without a default are unset so they read as null and stay omitted
        // on re-serialization; non-nullable ones stay uninitialized so access raises PHP's usual error.
        foreach ($this->properties as $name => $info) {
            $prop = $info->property;
            if (!array_key_exists($name, array: $data) && !$prop->hasDefaultValue() && ($prop->getType()?->allowsNull() ?? true)) {
                unset($instance->{$name});
            }
        }
        // @phpstan-ignore-next-line
        $instance->__unserialize($data);

        return $instance;
    }
}
