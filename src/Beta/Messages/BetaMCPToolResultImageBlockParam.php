<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An image from an MCP tool's result, sent back from an earlier response.
 *
 * @phpstan-import-type BetaBase64ImageSourceShape from \Anthropic\Beta\Messages\BetaBase64ImageSource
 * @phpstan-import-type BetaImageTransformationsParamShape from \Anthropic\Beta\Messages\BetaImageTransformationsParam
 *
 * @phpstan-type BetaMCPToolResultImageBlockParamShape = array{
 *   source: BetaBase64ImageSource|BetaBase64ImageSourceShape,
 *   type: 'image',
 *   transformations?: null|BetaImageTransformationsParam|BetaImageTransformationsParamShape,
 * }
 */
final class BetaMCPToolResultImageBlockParam implements BaseModel
{
    /** @use SdkModel<BetaMCPToolResultImageBlockParamShape> */
    use SdkModel;

    /** @var 'image' $type */
    #[Required(type: new ConstantOf('image'))]
    public string $type = 'image';

    /**
     * The image's media type and base64 data.
     */
    #[Required]
    public BetaBase64ImageSource $source;

    /**
     * Configures the transformations the server applies to this image before the model observes it.
     */
    #[Optional(nullable: true)]
    public ?BetaImageTransformationsParam $transformations;

    /**
     * `new BetaMCPToolResultImageBlockParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaMCPToolResultImageBlockParam::with(source: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaMCPToolResultImageBlockParam())->withSource(...)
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
     * @param BetaBase64ImageSource|BetaBase64ImageSourceShape $source
     * @param BetaImageTransformationsParam|BetaImageTransformationsParamShape|null $transformations
     */
    public static function with(
        BetaBase64ImageSource|array $source,
        BetaImageTransformationsParam|array|null $transformations = null,
    ): self {
        $self = new self;

        $self['source'] = $source;

        null !== $transformations && $self['transformations'] = $transformations;

        return $self;
    }

    /**
     * The image's media type and base64 data.
     *
     * @param BetaBase64ImageSource|BetaBase64ImageSourceShape $source
     */
    public function withSource(BetaBase64ImageSource|array $source): self
    {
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

    /**
     * Configures the transformations the server applies to this image before the model observes it.
     *
     * @param BetaImageTransformationsParam|BetaImageTransformationsParamShape|null $transformations
     */
    public function withTransformations(
        BetaImageTransformationsParam|array|null $transformations
    ): self {
        $self = clone $this;
        $self['transformations'] = $transformations;

        return $self;
    }
}
