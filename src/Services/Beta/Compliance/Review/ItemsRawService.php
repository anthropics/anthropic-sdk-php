<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Compliance\Review;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Compliance\Review\Items\BetaComplianceReviewItem;
use Anthropic\Beta\Compliance\Review\Items\ItemRetrieveParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Compliance\Review\ItemsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ItemsRawService implements ItemsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   userProfileID?: string,
     * }|ItemRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaComplianceReviewItem>
     *
     * @throws APIException
     */
    public function retrieve(
        string $itemID,
        array|ItemRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ItemRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/compliance/review/items/%1$s', $itemID],
            headers: Util::array_transform_keys(
                $parsed,
                [
                    'betas' => 'anthropic-beta',
                    'userProfileID' => 'anthropic-user-profile-id',
                ],
            ),
            options: $options->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.compliance.review.items.retrieve',
                    route: '/v1/compliance/review/items/{item_id}',
                    attributes: [
                        'anthropic.compliance.review.item.id' => $itemID,
                    ],
                ),
            ),
            convert: BetaComplianceReviewItem::class,
        );
    }
}
