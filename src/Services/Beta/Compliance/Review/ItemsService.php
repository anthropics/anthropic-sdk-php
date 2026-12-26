<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Compliance\Review;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Compliance\Review\Items\BetaComplianceReviewItem;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Compliance\Review\ItemsContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ItemsService implements ItemsContract
{
    /**
     * @api
     */
    public ItemsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ItemsRawService($client);
    }

    /**
     * @api
     *
     * Get a message that Anthropic flagged for your organization to review, including its request and response. If the message was recorded with a user profile, send the profile's ID in the `anthropic-user-profile-id` header.
     *
     * In a Claude Console organization, use an OAuth token with the `flagged_messages:read` scope. Its user or service account must have the Admin role.
     *
     * For a Compliance Access Key, use the `read:compliance_review_items` scope. If the key belongs to a parent organization or to an organization under one, you can use `read:compliance_user_data` or `read:org_audit` instead.
     *
     * You'll get the same 404 whether the message doesn't exist, isn't flagged or can't be read with your credential. You may also get a 404 if a flagged message is outside your credential's organization or belongs to your end customer's user profile or Workspace.
     *
     * If your encryption key or storage bucket refuses the read, you'll get a 400 with `error.details.error_code` set to `cmek_key_disabled`, `storage_bucket_unreadable` or `customer_storage_refusal_unattributed`.
     *
     * @param string $itemID The ID of the item. For a message, its ID as the client received it or as a review case lists it, such as `msg_...`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Optional header to specify the beta version(s) you want to use.
     * @param string $userProfileID The ID of the user profile that the message was recorded with (`uprof_...`). Send it for a message recorded with a user profile, and leave it out for a message recorded with none.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $itemID,
        ?array $betas = null,
        ?string $userProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaComplianceReviewItem {
        $params = Util::removeNulls(
            ['betas' => $betas, 'userProfileID' => $userProfileID]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($itemID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
