<?php

declare(strict_types=1);

namespace Anthropic\Core;

/**
 * @internal
 *
 * A decoded `{}` or `{"0":1}`, which as an array would be sent back as a list.
 * `Util::decodeJson` returns these, and `Conversion::coerce` turns them into arrays for the caller.
 */
final class JsonObject extends \stdClass
{
    /**
     * @param array<mixed> $fields
     */
    public function __construct(array $fields)
    {
        foreach ($fields as $name => $value) {
            $this->{$name} = $value;
        }
    }
}
