<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Apps;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaProjectTagKey;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\Apps\ProjectTagKeysContract;
use Anthropic\Services\Beta\Organization\Apps\ProjectTagKeys\ValuesService;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ProjectTagKeysService implements ProjectTagKeysContract
{
    /**
     * @api
     */
    public ProjectTagKeysRawService $raw;

    /**
     * @api
     */
    public ValuesService $values;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ProjectTagKeysRawService($client);
        $this->values = new ValuesService($client);
    }

    /**
     * @api
     *
     * Retrieve a tag key, archived or not.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * @param string $projectTagKeyID ID of the tag key (prefixed `tkey_`).
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        string $projectTagKeyID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaProjectTagKey {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($projectTagKeyID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the organization's tag keys, newest first.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * @param bool $includeArchived Query param: Whether to include archived tag keys. Defaults to `false`.
     * @param int $limit Query param: Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `1000`.
     * @param string|null $page Query param: Cursor from the previous response's `next_page`. Send it with the same `include_archived` as that request. Otherwise, the request returns `400`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaProjectTagKey>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function list(
        ?bool $includeArchived = null,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'includeArchived' => $includeArchived,
                'limit' => $limit,
                'page' => $page,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
