<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\UserProfiles;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\BetaAuthorizationCheckUnavailableException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityList;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListDownloadParams;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListFileRetiredException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListListParams;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListNotFoundException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListRetrieveParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\UserProfiles\EligibilityListsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class EligibilityListsRawService implements EligibilityListsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Read one version of an eligibility list. Only platforms that Anthropic has approved for this can call it.
     *
     * @param string $eligibilityListID The ID of the version to read (`elst_...`).
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|EligibilityListRetrieveParams $params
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
    ): BaseResponse {
        [$parsed, $options] = EligibilityListRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/user_profiles/eligibility_lists/%1$s', $eligibilityListID,
            ],
            headers: Util::array_transform_keys(
                $parsed,
                [
                    'betas' => 'anthropic-beta',
                    'workspaceID' => 'anthropic-workspace-id',
                ],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'platform-efs-attestation-2026-11-05',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.user_profiles.eligibility_lists.retrieve',
                    route: '/v1/user_profiles/eligibility_lists/{eligibility_list_id}',
                    attributes: [
                        'anthropic.user_profile.eligibility_list.id' => $eligibilityListID,
                    ],
                ),
            ),
            convert: EligibilityList::class,
        );
    }

    /**
     * @api
     *
     * List the versions of the eligibility list that `policy` names, newest first. To learn whether the newest version has changed from the one you hold, send `limit=1` and compare the `id`. Only platforms that Anthropic has approved for this can call it.
     *
     * @param array{
     *   policy: string,
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|EligibilityListListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = EligibilityListListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['policy', 'limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/user_profiles/eligibility_lists',
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
                [
                    'betas' => 'anthropic-beta',
                    'workspaceID' => 'anthropic-workspace-id',
                ],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'platform-efs-attestation-2026-11-05',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.user_profiles.eligibility_lists.list',
                    route: '/v1/user_profiles/eligibility_lists',
                    query: ['limit', 'page', 'policy'],
                ),
            ),
            convert: EligibilityList::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Download the file of one version of an eligibility list. Compare the copy's length and SHA-256 with the version's `file.size_bytes` and `file.sha256`, and download again if either differs. Only platforms that Anthropic has approved for this can call it.
     *
     * @param string $eligibilityListID The ID of the version whose file to download (`elst_...`).
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|EligibilityListDownloadParams $params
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
    ): BaseResponse {
        [$parsed, $options] = EligibilityListDownloadParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/user_profiles/eligibility_lists/%1$s/content',
                $eligibilityListID,
            ],
            headers: Util::array_transform_keys(
                ['Accept' => 'application/binary', ...$parsed],
                [
                    'betas' => 'anthropic-beta',
                    'workspaceID' => 'anthropic-workspace-id',
                ],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'platform-efs-attestation-2026-11-05',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.user_profiles.eligibility_lists.download',
                    route: '/v1/user_profiles/eligibility_lists/{eligibility_list_id}/content',
                    attributes: [
                        'anthropic.user_profile.eligibility_list.id' => $eligibilityListID,
                    ],
                ),
            ),
            convert: 'binary',
        );
    }
}
