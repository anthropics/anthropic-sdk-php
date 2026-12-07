<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\UserProfiles;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\BetaAuthorizationCheckUnavailableException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityList;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListFileRetiredException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListNotFoundException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface EligibilityListsContract
{
    /**
     * @api
     *
     * @param string $eligibilityListID The ID of the version to read (`elst_...`).
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `platform-efs-attestation-2026-11-05` in this header.
     * @param string $workspaceID Optional header to select the Workspace for this request. The value is a Workspace ID (for example, `wrkspc_011CZkZaBF1tNoB5wlCeusgy`).
     *
     * Only needed for credentials that can act on more than one Workspace. A credential that belongs to a specific Workspace may omit it; if sent, it must match that Workspace.
     * @param RequestOpts|null $requestOptions
     *
     * @throws EligibilityListNotFoundException
     * @throws BetaAuthorizationCheckUnavailableException
     * @throws APIException
     */
    public function retrieve(
        string $eligibilityListID,
        ?array $betas = null,
        ?string $workspaceID = null,
        RequestOptions|array|null $requestOptions = null,
    ): EligibilityList;

    /**
     * @api
     *
     * @param string $policy Query param: The policy attestation key that names the list. A value that names no list returns no versions.
     * @param int $limit Query param: The maximum number of versions to return, from 1 to 1000. Defaults to 20.
     * @param string $page Query param: The cursor for the page to return, taken from `next_page` in a previous response.
     *
     * Leave it out to get the first page.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `platform-efs-attestation-2026-11-05` in this header.
     * @param string $workspaceID Header param: Optional header to select the Workspace for this request. The value is a Workspace ID (for example, `wrkspc_011CZkZaBF1tNoB5wlCeusgy`).
     *
     * Only needed for credentials that can act on more than one Workspace. A credential that belongs to a specific Workspace may omit it; if sent, it must match that Workspace.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<EligibilityList>
     *
     * @throws BetaAuthorizationCheckUnavailableException
     * @throws APIException
     */
    public function list(
        string $policy,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        ?string $workspaceID = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;

    /**
     * @api
     *
     * @param string $eligibilityListID The ID of the version whose file to download (`elst_...`).
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `platform-efs-attestation-2026-11-05` in this header.
     * @param string $workspaceID Optional header to select the Workspace for this request. The value is a Workspace ID (for example, `wrkspc_011CZkZaBF1tNoB5wlCeusgy`).
     *
     * Only needed for credentials that can act on more than one Workspace. A credential that belongs to a specific Workspace may omit it; if sent, it must match that Workspace.
     * @param RequestOpts|null $requestOptions
     *
     * @throws EligibilityListFileRetiredException
     * @throws EligibilityListNotFoundException
     * @throws BetaAuthorizationCheckUnavailableException
     * @throws APIException
     */
    public function download(
        string $eligibilityListID,
        ?array $betas = null,
        ?string $workspaceID = null,
        RequestOptions|array|null $requestOptions = null,
    ): string;
}
