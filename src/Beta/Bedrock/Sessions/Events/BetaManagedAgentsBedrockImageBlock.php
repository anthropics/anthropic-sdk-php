<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Sessions\Events\ManagedAgentsBase64ImageSource;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Image content, specified directly as base64 data. Amazon Bedrock does not take an image by URL or by file ID.
 *
 * @phpstan-import-type ManagedAgentsBase64ImageSourceShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsBase64ImageSource
 *
 * @phpstan-type BetaManagedAgentsBedrockImageBlockShape = array{
 *   source: ManagedAgentsBase64ImageSource|ManagedAgentsBase64ImageSourceShape,
 *   type: 'image',
 * }
 */
final class BetaManagedAgentsBedrockImageBlock implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockImageBlockShape> */
    use SdkModel;

    /** @var 'image' $type */
    #[Required(type: new ConstantOf('image'))]
    public string $type = 'image';

    /**
     * The source of the image data.
     */
    #[Required]
    public ManagedAgentsBase64ImageSource $source;

    /**
     * `new BetaManagedAgentsBedrockImageBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockImageBlock::with(source: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockImageBlock())->withSource(...)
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
     * @param ManagedAgentsBase64ImageSource|ManagedAgentsBase64ImageSourceShape $source
     */
    public static function with(
        ManagedAgentsBase64ImageSource|array $source
    ): self {
        $self = new self;

        $self['source'] = $source;

        return $self;
    }

    /**
     * The source of the image data.
     *
     * @param ManagedAgentsBase64ImageSource|ManagedAgentsBase64ImageSourceShape $source
     */
    public function withSource(
        ManagedAgentsBase64ImageSource|array $source
    ): self {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }

    /**
     * @param 'image' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
