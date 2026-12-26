<?php

declare(strict_types=1);

namespace Anthropic\Beta\Environments;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Response after deleting an environment.
 *
 * @phpstan-type BetaEnvironmentDeleteResponseShape = array{
 *   id: string, environmentID: string, type: 'environment_deleted'
 * }
 */
final class BetaEnvironmentDeleteResponse implements BaseModel
{
    /** @use SdkModel<BetaEnvironmentDeleteResponseShape> */
    use SdkModel;

    /**
     * The type of response
     *
     * @var 'environment_deleted' $type
     */
    #[Required(type: new ConstantOf('environment_deleted'))]
    public string $type = 'environment_deleted';

    /**
     * @deprecated Use `environment_id` instead; `id` always has the same value.
     *
     * Environment identifier
     */
    #[Required]
    public string $id;

    /**
     * Environment identifier
     */
    #[Required('environment_id')]
    public string $environmentID;

    /**
     * `new BetaEnvironmentDeleteResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaEnvironmentDeleteResponse::with(id: ..., environmentID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaEnvironmentDeleteResponse())->withID(...)->withEnvironmentID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $id, string $environmentID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['environmentID'] = $environmentID;

        return $self;
    }

    /**
     * Environment identifier
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Environment identifier
     */
    public function withEnvironmentID(string $environmentID): self
    {
        $self = clone $this;
        $self['environmentID'] = $environmentID;

        return $self;
    }

    /**
     * The type of response
     *
     * @param 'environment_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
