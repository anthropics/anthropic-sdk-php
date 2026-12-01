<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsEffortHigh;
use Anthropic\Beta\Agents\BetaManagedAgentsEffortLow;
use Anthropic\Beta\Agents\BetaManagedAgentsEffortMax;
use Anthropic\Beta\Agents\BetaManagedAgentsEffortMedium;
use Anthropic\Beta\Agents\BetaManagedAgentsEffortXhigh;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams\Effort;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams\Effort\BetaManagedAgentsEffortLevel;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * An object that defines additional configuration control over model use
 *
 * @phpstan-import-type EffortShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams\Effort
 * @phpstan-import-type EffortVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams\Effort
 *
 * @phpstan-type ManagedAgentsBedrockModelConfigParamsShape = array{
 *   id: string, effort?: EffortShape|null
 * }
 */
final class ManagedAgentsBedrockModelConfigParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockModelConfigParamsShape> */
    use SdkModel;

    /**
     * The inference profile ID of the model, such as `us.anthropic.claude-sonnet-5-5`.
     */
    #[Required]
    public string $id;

    /**
     * How hard Claude works on each inference call. Accepts a bare level string (`"high"`) or `{"type": "high"}`. When omitted, the model's default level applies, if the model has one. An agent update that omits it and sends the stored model ID keeps the stored level, if the model still accepts that level.
     *
     * @var EffortVariants|null $effort
     */
    #[Optional(union: Effort::class, nullable: true)]
    public BetaManagedAgentsEffortLow|BetaManagedAgentsEffortMedium|BetaManagedAgentsEffortHigh|BetaManagedAgentsEffortXhigh|BetaManagedAgentsEffortMax|string|null $effort;

    /**
     * `new ManagedAgentsBedrockModelConfigParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockModelConfigParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockModelConfigParams())->withID(...)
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
     * @param EffortShape|null $effort
     */
    public static function with(
        string $id,
        BetaManagedAgentsEffortLevel|BetaManagedAgentsEffortLow|array|BetaManagedAgentsEffortMedium|BetaManagedAgentsEffortHigh|BetaManagedAgentsEffortXhigh|BetaManagedAgentsEffortMax|string|null $effort = null,
    ): self {
        $self = new self;

        $self['id'] = $id;

        null !== $effort && $self['effort'] = $effort;

        return $self;
    }

    /**
     * The inference profile ID of the model, such as `us.anthropic.claude-sonnet-5-5`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * How hard Claude works on each inference call. Accepts a bare level string (`"high"`) or `{"type": "high"}`. When omitted, the model's default level applies, if the model has one. An agent update that omits it and sends the stored model ID keeps the stored level, if the model still accepts that level.
     *
     * @param EffortShape|null $effort
     */
    public function withEffort(
        BetaManagedAgentsEffortLevel|BetaManagedAgentsEffortLow|array|BetaManagedAgentsEffortMedium|BetaManagedAgentsEffortHigh|BetaManagedAgentsEffortXhigh|BetaManagedAgentsEffortMax|string|null $effort,
    ): self {
        $self = clone $this;
        $self['effort'] = $effort;

        return $self;
    }
}
