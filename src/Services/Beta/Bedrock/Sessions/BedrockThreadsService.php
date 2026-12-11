<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Threads\BetaManagedAgentsBedrockSessionThread;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\Sessions\BedrockThreadsContract;
use Anthropic\Services\Beta\Bedrock\Sessions\Threads\BedrockEventsService;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockThreadsService implements BedrockThreadsContract
{
    /**
     * @api
     */
    public BedrockThreadsRawService $raw;

    /**
     * @api
     */
    public BedrockEventsService $events;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BedrockThreadsRawService($client);
        $this->events = new BedrockEventsService($client);
    }

    /**
     * @api
     *
     * Get Session Thread
     *
     * @param string $threadID Path param: Unique identifier of the thread to retrieve.
     * @param string $sessionID Path param: Unique identifier of the session the thread belongs to.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $threadID,
        string $sessionID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaManagedAgentsBedrockSessionThread {
        $params = Util::removeNulls(
            ['sessionID' => $sessionID, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($threadID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List Session Threads
     *
     * @param string $sessionID Path param: Session ID to list threads for.
     * @param int $limit Query param: Maximum results per page, from 1 to 1000. The default is not fixed, so send this field if you need a known page size.
     * @param string $page Query param: Opaque pagination cursor from a previous response's `next_page`. Forward-only.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaManagedAgentsBedrockSessionThread>
     *
     * @throws APIException
     */
    public function list(
        string $sessionID,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            ['limit' => $limit, 'page' => $page, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($sessionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Archive Session Thread
     *
     * @param string $threadID Path param: Unique identifier of the thread to archive.
     * @param string $sessionID Path param: Unique identifier of the session the thread belongs to.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $threadID,
        string $sessionID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaManagedAgentsBedrockSessionThread {
        $params = Util::removeNulls(
            ['sessionID' => $sessionID, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($threadID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
