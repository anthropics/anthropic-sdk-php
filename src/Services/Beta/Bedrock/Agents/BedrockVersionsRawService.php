<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\Agents;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItem;
use Anthropic\Beta\Bedrock\Agents\Versions\BedrockVersionListParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\Agents\BedrockVersionsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockVersionsRawService implements BedrockVersionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * List Agent Versions
     *
     * @param string $agentID Path param: Agent ID to list versions for.
     * @param array{
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockVersionListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = BedrockVersionListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/agents/%1$s/versions', $agentID],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.agents.versions.list',
                    route: '/v1/agents/{agent_id}/versions',
                    query: ['limit', 'page'],
                    attributes: ['gen_ai.agent.id' => $agentID],
                ),
            ),
            convert: ManagedAgentsBedrockAgentListItem::class,
            page: PageCursor::class,
        );
    }
}
