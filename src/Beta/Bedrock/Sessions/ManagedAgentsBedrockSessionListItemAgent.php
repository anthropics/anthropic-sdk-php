<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The agent of a `session` in the list of sessions on Amazon Bedrock: its ID and version only.
 *
 * @phpstan-type ManagedAgentsBedrockSessionListItemAgentShape = array{
 *   id: string, version: int
 * }
 */
final class ManagedAgentsBedrockSessionListItemAgent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionListItemAgentShape> */
    use SdkModel;

    /**
     * Unique identifier of the agent.
     */
    #[Required]
    public string $id;

    /**
     * Version of the agent the session was created from.
     */
    #[Required]
    public int $version;

    /**
     * `new ManagedAgentsBedrockSessionListItemAgent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSessionListItemAgent::with(id: ..., version: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSessionListItemAgent())->withID(...)->withVersion(...)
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
    public static function with(string $id, int $version): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['version'] = $version;

        return $self;
    }

    /**
     * Unique identifier of the agent.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Version of the agent the session was created from.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
