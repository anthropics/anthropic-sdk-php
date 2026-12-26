<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ExternalStorage;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * Anthropic has no room for this External Storage at the moment. Contact your Anthropic account team.
 */
final class StorageCapacityReachedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Storage Capacity Reached Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'storage_capacity_reached'
     */
    public function getErrorCode(): string
    {
        return 'storage_capacity_reached';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): StorageCapacityReachedErrorDetails
    {
        $details = Conversion::coerce(
            StorageCapacityReachedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof StorageCapacityReachedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
