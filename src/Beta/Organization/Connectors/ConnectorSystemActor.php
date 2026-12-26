<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An automated Anthropic process, acting without a member or an API key.
 *
 * @phpstan-type ConnectorSystemActorShape = array{
 *   service: string|null, type: 'system_actor'
 * }
 */
final class ConnectorSystemActor implements BaseModel
{
    /** @use SdkModel<ConnectorSystemActorShape> */
    use SdkModel;

    /**
     * Actor type. Always `system_actor`.
     *
     * @var 'system_actor' $type
     */
    #[Required(type: new ConstantOf('system_actor'))]
    public string $type = 'system_actor';

    /**
     * Which Anthropic process acted: `default-connectors`, which adds an organization's default connectors, or `connector-migration`, which turned the organization's earlier Google integrations (Gmail, Google Calendar, Google Drive) into connectors. Always set on a Connector.
     */
    #[Required]
    public ?string $service;

    /**
     * `new ConnectorSystemActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConnectorSystemActor::with(service: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConnectorSystemActor())->withService(...)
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
    public static function with(?string $service): self
    {
        $self = new self;

        $self['service'] = $service;

        return $self;
    }

    /**
     * Which Anthropic process acted: `default-connectors`, which adds an organization's default connectors, or `connector-migration`, which turned the organization's earlier Google integrations (Gmail, Google Calendar, Google Drive) into connectors. Always set on a Connector.
     */
    public function withService(?string $service): self
    {
        $self = clone $this;
        $self['service'] = $service;

        return $self;
    }

    /**
     * Actor type. Always `system_actor`.
     *
     * @param 'system_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
