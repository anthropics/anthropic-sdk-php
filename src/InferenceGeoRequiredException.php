<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request sets no `inference_geo`, and its workspace has no default inference geo that the request can use. Set `inference_geo` on the request, or set the workspace's default.
 */
final class InferenceGeoRequiredException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Inference Geo Required Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'inference_geo_required'
     */
    public function getErrorCode(): string
    {
        return 'inference_geo_required';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): InferenceGeoRequiredErrorDetails
    {
        $details = Conversion::coerce(
            InferenceGeoRequiredErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof InferenceGeoRequiredErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
