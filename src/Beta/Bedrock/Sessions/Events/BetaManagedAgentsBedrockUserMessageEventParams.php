<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Parameters for sending a user message to the session.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockUserContentBlockShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserContentBlock
 * @phpstan-import-type BetaManagedAgentsBedrockUserContentBlockVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserContentBlock
 *
 * @phpstan-type BetaManagedAgentsBedrockUserMessageEventParamsShape = array{
 *   content: list<BetaManagedAgentsBedrockUserContentBlockShape>,
 *   type: 'user.message',
 * }
 */
final class BetaManagedAgentsBedrockUserMessageEventParams implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockUserMessageEventParamsShape> */
    use SdkModel;

    /** @var 'user.message' $type */
    #[Required(type: new ConstantOf('user.message'))]
    public string $type = 'user.message';

    /**
     * Array of content blocks for the user message.
     *
     * @var list<BetaManagedAgentsBedrockUserContentBlockVariants> $content
     */
    #[Required(list: BetaManagedAgentsBedrockUserContentBlock::class)]
    public array $content;

    /**
     * `new BetaManagedAgentsBedrockUserMessageEventParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockUserMessageEventParams::with(content: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockUserMessageEventParams())->withContent(...)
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
     * @param list<BetaManagedAgentsBedrockUserContentBlockShape> $content
     */
    public static function with(array $content): self
    {
        $self = new self;

        $self['content'] = $content;

        return $self;
    }

    /**
     * Array of content blocks for the user message.
     *
     * @param list<BetaManagedAgentsBedrockUserContentBlockShape> $content
     */
    public function withContent(array $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * @param 'user.message' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
