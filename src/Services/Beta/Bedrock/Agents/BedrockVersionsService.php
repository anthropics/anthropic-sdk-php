<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\Agents;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItem;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\Agents\BedrockVersionsContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockVersionsService implements BedrockVersionsContract
{
    /**
     * @api
     */
    public BedrockVersionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BedrockVersionsRawService($client);
    }

    /**
     * @api
     *
     * List Agent Versions
     *
     * @param string $agentID Path param: Agent ID to list versions for.
     * @param int $limit Query param: Maximum results per page. Default 20, maximum 100.
     * @param string $page Query param: Opaque pagination cursor.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<ManagedAgentsBedrockAgentListItem>
     *
     * @throws APIException
     */
    public function list(
        string $agentID,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            ['limit' => $limit, 'page' => $page, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($agentID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
