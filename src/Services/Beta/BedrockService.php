<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta;

use Anthropic\Client;
use Anthropic\ServiceContracts\Beta\BedrockContract;
use Anthropic\Services\Beta\Bedrock\BedrockAgentsService;
use Anthropic\Services\Beta\Bedrock\BedrockMemoryStoresService;
use Anthropic\Services\Beta\Bedrock\BedrockSessionsService;

final class BedrockService implements BedrockContract
{
    /**
     * @api
     */
    public BedrockRawService $raw;

    /**
     * @api
     */
    public BedrockAgentsService $agents;

    /**
     * @api
     */
    public BedrockSessionsService $sessions;

    /**
     * @api
     */
    public BedrockMemoryStoresService $memoryStores;

    public function __construct(private Client $client)
    {
        $this->raw = new BedrockRawService($client);
        $this->agents = new BedrockAgentsService($client);
        $this->sessions = new BedrockSessionsService($client);
        $this->memoryStores = new BedrockMemoryStoresService($client);
    }
}
