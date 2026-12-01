<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock;

use Anthropic\Beta\Bedrock\Sessions\BedrockSessionArchiveParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionCreateParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionDeleteParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionRetrieveParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionUpdateParams;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSession;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItem;
use Anthropic\Beta\Sessions\BetaManagedAgentsDeletedSession;
use Anthropic\BidirectionalPageCursor;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockSessionsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|BedrockSessionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function create(
        array|BedrockSessionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sessionID Unique identifier of the session to retrieve.
     * @param array<string,mixed>|BedrockSessionRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function retrieve(
        string $sessionID,
        array|BedrockSessionRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sessionID Path param: Unique identifier of the session to update.
     * @param array<string,mixed>|BedrockSessionUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function update(
        string $sessionID,
        array|BedrockSessionUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|BedrockSessionListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BidirectionalPageCursor<ManagedAgentsBedrockSessionListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|BedrockSessionListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sessionID Unique identifier of the session to delete.
     * @param array<string,mixed>|BedrockSessionDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsDeletedSession>
     *
     * @throws APIException
     */
    public function delete(
        string $sessionID,
        array|BedrockSessionDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sessionID Unique identifier of the session to archive.
     * @param array<string,mixed>|BedrockSessionArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function archive(
        string $sessionID,
        array|BedrockSessionArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
