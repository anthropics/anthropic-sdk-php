<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Pause the turn at a limit.
 *
 * @phpstan-type BetaResumptionEnabledShape = array{
 *   type: 'enabled', token?: string|null
 * }
 */
final class BetaResumptionEnabled implements BaseModel
{
    /** @use SdkModel<BetaResumptionEnabledShape> */
    use SdkModel;

    /** @var 'enabled' $type */
    #[Required(type: new ConstantOf('enabled'))]
    public string $type = 'enabled';

    /**
     * The token in `stop_details.resumption` of the response that this request continues.
     */
    #[Optional(nullable: true)]
    public ?string $token;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $token = null): self
    {
        $self = new self;

        null !== $token && $self['token'] = $token;

        return $self;
    }

    /**
     * @param 'enabled' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The token in `stop_details.resumption` of the response that this request continues.
     */
    public function withToken(?string $token): self
    {
        $self = clone $this;
        $self['token'] = $token;

        return $self;
    }
}
