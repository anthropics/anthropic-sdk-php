<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyNotListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyListedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\BetaProjectTagValue;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\Apps\ProjectTagKeys\ValuesContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ValuesService implements ValuesContract
{
    /**
     * @api
     */
    public ValuesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ValuesRawService($client);
    }

    /**
     * @api
     *
     * Add a value to a tag key's list. A value that's already on the list is returned unchanged. If it's archived, it stays archived, so check `archived_at` in the response.
     *
     * If the key's `allow_any_value` is `true`, the request returns a `400` with error code `tag_key_not_list`. If the key is archived, it returns a `400` with error code `tag_key_archived`.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `write:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * A write that returns `503` may have applied. Retrying it is safe.
     *
     * @param string $projectTagKeyID Path param: ID of the tag key (prefixed `tkey_`).
     * @param string $value Body param: The value to add, 1 to 256 characters. A value that's already on the list, compared exactly and case-sensitively, is returned unchanged. If it's archived, it stays archived, so check `archived_at` in the response.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws BetaInvalidTagValueException
     * @throws BetaTagKeyArchivedException
     * @throws BetaTagKeyNotListException
     * @throws BetaTooManyListedTagValuesException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function create(
        string $projectTagKeyID,
        string $value,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaProjectTagValue {
        $params = Util::removeNulls(['value' => $value, 'betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($projectTagKeyID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the values on a tag key's list, ordered by their lower-case form.
     *
     * If the key's `allow_any_value` is `true`, the request returns a `400` with error code `tag_key_not_list`, even if the key still has a list from before it was switched to allow any value.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * @param string $projectTagKeyID Path param: ID of the tag key (prefixed `tkey_`).
     * @param bool $includeArchived Query param: Whether to include archived values. Defaults to `false`.
     * @param int $limit Query param: Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `100`.
     * @param string|null $page Query param: Cursor from the previous response's `next_page`. Send it with the same `include_archived` and `prefix` as that request. Otherwise, the request returns `400`.
     * @param string|null $prefix Query param: Only return values that begin with this text, ignoring letter case. Must be 1 to 256 characters.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaProjectTagValue>
     *
     * @throws BetaTagKeyNotListException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function list(
        string $projectTagKeyID,
        ?bool $includeArchived = null,
        ?int $limit = null,
        ?string $page = null,
        ?string $prefix = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'includeArchived' => $includeArchived,
                'limit' => $limit,
                'page' => $page,
                'prefix' => $prefix,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($projectTagKeyID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
