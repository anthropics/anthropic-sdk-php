<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock;

use Anthropic\Beta\Bedrock\Agents\BedrockAgentArchiveParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentCreateParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentListParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentRetrieveParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentUpdateParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgent;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItem;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockAgentsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|BedrockAgentCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function create(
        array|BedrockAgentCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $agentID Path param: Unique identifier of the agent to retrieve.
     * @param array<string,mixed>|BedrockAgentRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function retrieve(
        string $agentID,
        array|BedrockAgentRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $agentID Path param: Unique identifier of the agent to update.
     * @param array<string,mixed>|BedrockAgentUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function update(
        string $agentID,
        array|BedrockAgentUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|BedrockAgentListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsBedrockAgentListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|BedrockAgentListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $agentID Unique identifier of the agent to archive.
     * @param array<string,mixed>|BedrockAgentArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function archive(
        string $agentID,
        array|BedrockAgentArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
