<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyNotListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyListedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\BetaProjectTagValue;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ValuesContract
{
    /**
     * @api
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
    ): BetaProjectTagValue;

    /**
     * @api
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
    ): PageCursor;
}
