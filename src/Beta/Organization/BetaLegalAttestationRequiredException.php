<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The organization must accept legal terms each time it enables a connector, which only a signed-in owner can do, so the connector cannot be enabled through this API. An owner who enables it in claude.ai approves the Connector Request.
 */
final class BetaLegalAttestationRequiredException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Legal Attestation Required Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'legal_attestation_required'
     */
    public function getErrorCode(): string
    {
        return 'legal_attestation_required';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaLegalAttestationRequiredErrorDetails
    {
        $details = Conversion::coerce(
            BetaLegalAttestationRequiredErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaLegalAttestationRequiredErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
