<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A write that an agent made through a memory tool.
 *
 * @phpstan-type BetaManagedAgentsBedrockSessionActorShape = array{
 *   sessionID: string,
 *   sessionThreadID: string,
 *   toolUseID: string,
 *   type: 'session_actor',
 * }
 */
final class BetaManagedAgentsBedrockSessionActor implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockSessionActorShape> */
    use SdkModel;

    /** @var 'session_actor' $type */
    #[Required(type: new ConstantOf('session_actor'))]
    public string $type = 'session_actor';

    /**
     * ID of the session (`sesn_...`).
     */
    #[Required('session_id')]
    public string $sessionID;

    /**
     * ID of the thread whose agent made the call (`sthr_...`).
     */
    #[Required('session_thread_id')]
    public string $sessionThreadID;

    /**
     * The `id` of the call's `agent.tool_use` event (`sevt_...`).
     */
    #[Required('tool_use_id')]
    public string $toolUseID;

    /**
     * `new BetaManagedAgentsBedrockSessionActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockSessionActor::with(
     *   sessionID: ...,
     *   sessionThreadID: ...,
     *   toolUseID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockSessionActor())
     *   ->withSessionID(...)
     *   ->withSessionThreadID(...)
     *   ->withToolUseID(...)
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
    public static function with(
        string $sessionID,
        string $sessionThreadID,
        string $toolUseID,
    ): self {
        $self = new self;

        $self['sessionID'] = $sessionID;
        $self['sessionThreadID'] = $sessionThreadID;
        $self['toolUseID'] = $toolUseID;

        return $self;
    }

    /**
     * ID of the session (`sesn_...`).
     */
    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * ID of the thread whose agent made the call (`sthr_...`).
     */
    public function withSessionThreadID(string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * The `id` of the call's `agent.tool_use` event (`sevt_...`).
     */
    public function withToolUseID(string $toolUseID): self
    {
        $self = clone $this;
        $self['toolUseID'] = $toolUseID;

        return $self;
    }

    /**
     * @param 'session_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
