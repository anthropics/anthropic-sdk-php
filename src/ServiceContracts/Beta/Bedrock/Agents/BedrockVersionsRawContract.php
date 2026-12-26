<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock\Agents;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItem;
use Anthropic\Beta\Bedrock\Agents\Versions\BedrockVersionListParams;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockVersionsRawContract
{
    /**
     * @api
     *
     * @param string $agentID Path param: Agent ID to list versions for.
     * @param array<string,mixed>|BedrockVersionListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsBedrockAgentListItem>>
     *
     * @throws APIException
     */
    public function list(
        string $agentID,
        array|BedrockVersionListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
