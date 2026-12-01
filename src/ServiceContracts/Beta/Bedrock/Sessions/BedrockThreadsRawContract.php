<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Sessions\Threads\BedrockThreadArchiveParams;
use Anthropic\Beta\Bedrock\Sessions\Threads\BedrockThreadListParams;
use Anthropic\Beta\Bedrock\Sessions\Threads\BedrockThreadRetrieveParams;
use Anthropic\Beta\Bedrock\Sessions\Threads\BetaManagedAgentsBedrockSessionThread;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockThreadsRawContract
{
    /**
     * @api
     *
     * @param string $threadID Path param: Unique identifier of the thread to retrieve.
     * @param array<string,mixed>|BedrockThreadRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsBedrockSessionThread>
     *
     * @throws APIException
     */
    public function retrieve(
        string $threadID,
        array|BedrockThreadRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to list threads for.
     * @param array<string,mixed>|BedrockThreadListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaManagedAgentsBedrockSessionThread>>
     *
     * @throws APIException
     */
    public function list(
        string $sessionID,
        array|BedrockThreadListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $threadID Path param: Unique identifier of the thread to archive.
     * @param array<string,mixed>|BedrockThreadArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsBedrockSessionThread>
     *
     * @throws APIException
     */
    public function archive(
        string $threadID,
        array|BedrockThreadArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
