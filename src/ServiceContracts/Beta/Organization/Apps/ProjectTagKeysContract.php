<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\Apps;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaProjectTagKey;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ProjectTagKeysContract
{
    /**
     * @api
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
    ): BetaProjectTagKey;

    /**
     * @api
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
    ): PageCursor;
}
