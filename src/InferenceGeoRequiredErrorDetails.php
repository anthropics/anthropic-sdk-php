<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request sets no `inference_geo`, and its workspace has no default inference geo that the request can use. Set `inference_geo` on the request, or set the workspace's default.
 *
 * @phpstan-type InferenceGeoRequiredErrorDetailsShape = array{
 *   errorCode: 'inference_geo_required'
 * }
 */
final class InferenceGeoRequiredErrorDetails implements BaseModel
{
    /** @use SdkModel<InferenceGeoRequiredErrorDetailsShape> */
    use SdkModel;

    /** @var 'inference_geo_required' $errorCode */
    #[Required('error_code', type: new ConstantOf('inference_geo_required'))]
    public string $errorCode = 'inference_geo_required';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'inference_geo_required' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
