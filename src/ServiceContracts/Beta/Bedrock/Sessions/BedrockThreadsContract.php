<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Threads\BetaManagedAgentsBedrockSessionThread;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockThreadsContract
{
    /**
     * @api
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
    ): BetaManagedAgentsBedrockSessionThread;

    /**
     * @api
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
    ): PageCursor;

    /**
     * @api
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
    ): BetaManagedAgentsBedrockSessionThread;
}
