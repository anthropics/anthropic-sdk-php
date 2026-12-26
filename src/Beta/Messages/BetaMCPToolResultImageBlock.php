<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An image that an MCP tool returned. A `text` block takes the place of an image that is left out.
 *
 * @phpstan-import-type BetaBase64ImageSourceShape from \Anthropic\Beta\Messages\BetaBase64ImageSource
 *
 * @phpstan-type BetaMCPToolResultImageBlockShape = array{
 *   source: BetaBase64ImageSource|BetaBase64ImageSourceShape, type: 'image'
 * }
 */
final class BetaMCPToolResultImageBlock implements BaseModel
{
    /** @use SdkModel<BetaMCPToolResultImageBlockShape> */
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
     * `new BetaMCPToolResultImageBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaMCPToolResultImageBlock::with(source: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaMCPToolResultImageBlock())->withSource(...)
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
     */
    public static function with(BetaBase64ImageSource|array $source): self
    {
        $self = new self;

        $self['source'] = $source;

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
}
