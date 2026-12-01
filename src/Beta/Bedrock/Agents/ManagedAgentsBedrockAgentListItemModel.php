<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsModel;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The model of an `agent` in a list on Amazon Bedrock: its ID only. Retrieve the agent to read the model's other settings.
 *
 * @phpstan-type ManagedAgentsBedrockAgentListItemModelShape = array{
 *   id: string|BetaManagedAgentsModel|value-of<BetaManagedAgentsModel>
 * }
 */
final class ManagedAgentsBedrockAgentListItemModel implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockAgentListItemModelShape> */
    use SdkModel;

    /**
     * The model that will power your agent.
     *
     * See [models](https://docs.anthropic.com/en/docs/models-overview) for additional details and options.
     *
     * @var string|value-of<BetaManagedAgentsModel> $id
     */
    #[Required(enum: BetaManagedAgentsModel::class)]
    public string $id;

    /**
     * `new ManagedAgentsBedrockAgentListItemModel()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockAgentListItemModel::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockAgentListItemModel())->withID(...)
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
     *
     * @param string|BetaManagedAgentsModel|value-of<BetaManagedAgentsModel> $id
     */
    public static function with(BetaManagedAgentsModel|string $id): self
    {
        $self = new self;

        $self['id'] = $id;

        return $self;
    }

    /**
     * The model that will power your agent.
     *
     * See [models](https://docs.anthropic.com/en/docs/models-overview) for additional details and options.
     *
     * @param string|BetaManagedAgentsModel|value-of<BetaManagedAgentsModel> $id
     */
    public function withID(BetaManagedAgentsModel|string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }
}
