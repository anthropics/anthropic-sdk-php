<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The Admin API key that acted, identified by its ID.
 *
 * @phpstan-type ConnectorAPIActorShape = array{
 *   apiKeyID: string, type: 'api_actor'
 * }
 */
final class ConnectorAPIActor implements BaseModel
{
    /** @use SdkModel<ConnectorAPIActorShape> */
    use SdkModel;

    /**
     * Actor type. Always `api_actor`.
     *
     * @var 'api_actor' $type
     */
    #[Required(type: new ConstantOf('api_actor'))]
    public string $type = 'api_actor';

    /**
     * Tagged ID of the API key (`apikey_` prefix).
     */
    #[Required('api_key_id')]
    public string $apiKeyID;

    /**
     * `new ConnectorAPIActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConnectorAPIActor::with(apiKeyID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConnectorAPIActor())->withAPIKeyID(...)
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
    public static function with(string $apiKeyID): self
    {
        $self = new self;

        $self['apiKeyID'] = $apiKeyID;

        return $self;
    }

    /**
     * Tagged ID of the API key (`apikey_` prefix).
     */
    public function withAPIKeyID(string $apiKeyID): self
    {
        $self = clone $this;
        $self['apiKeyID'] = $apiKeyID;

        return $self;
    }

    /**
     * Actor type. Always `api_actor`.
     *
     * @param 'api_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
