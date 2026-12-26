<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\UserProfiles;

use Anthropic\Beta\Organization\BetaAuthorizationCheckUnavailableException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityList;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListDownloadParams;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListFileRetiredException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListListParams;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListNotFoundException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListRetrieveParams;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface EligibilityListsRawContract
{
    /**
     * @api
     *
     * @param string $eligibilityListID The ID of the version to read (`elst_...`).
     * @param array<string,mixed>|EligibilityListRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<EligibilityList>
     *
     * @throws EligibilityListNotFoundException
     * @throws BetaAuthorizationCheckUnavailableException
     * @throws APIException
     */
    public function retrieve(
        string $eligibilityListID,
        array|EligibilityListRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|EligibilityListListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<EligibilityList>>
     *
     * @throws BetaAuthorizationCheckUnavailableException
     * @throws APIException
     */
    public function list(
        array|EligibilityListListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $eligibilityListID The ID of the version whose file to download (`elst_...`).
     * @param array<string,mixed>|EligibilityListDownloadParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws EligibilityListFileRetiredException
     * @throws EligibilityListNotFoundException
     * @throws BetaAuthorizationCheckUnavailableException
     * @throws APIException
     */
    public function download(
        string $eligibilityListID,
        array|EligibilityListDownloadParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
