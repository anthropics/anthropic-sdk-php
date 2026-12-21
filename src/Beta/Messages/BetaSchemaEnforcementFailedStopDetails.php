<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The model's output didn't match your schema.
 *
 * @phpstan-type BetaSchemaEnforcementFailedStopDetailsShape = array{
 *   type: 'schema_enforcement_failed'
 * }
 */
final class BetaSchemaEnforcementFailedStopDetails implements BaseModel
{
    /** @use SdkModel<BetaSchemaEnforcementFailedStopDetailsShape> */
    use SdkModel;

    /** @var 'schema_enforcement_failed' $type */
    #[Required(type: new ConstantOf('schema_enforcement_failed'))]
    public string $type = 'schema_enforcement_failed';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'schema_enforcement_failed' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
