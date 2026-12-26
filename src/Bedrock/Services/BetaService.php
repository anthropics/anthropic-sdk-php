<?php

declare(strict_types=1);

namespace Anthropic\Bedrock\Services;

use Anthropic\Bedrock\Client;
use Anthropic\ServiceContracts\BetaContract;
use Anthropic\Services\Beta\BedrockService;

/**
 * The `beta` resources of {@see Client}: everything {@see BedrockService} has, then the first-party resources.
 *
 * @mixin BedrockService
 * @mixin \Anthropic\Services\BetaService
 */
final class BetaService implements BetaContract
{
    /**
     * @internal
     */
    public function __construct(private BedrockService $bedrock, private \Anthropic\Services\BetaService $firstParty) {}

    public function __get(string $name): mixed
    {
        return $this->bedrock->{$name} ?? $this->firstParty->{$name};
    }

    public function __isset(string $name): bool
    {
        return isset($this->bedrock->{$name}) || isset($this->firstParty->{$name});
    }
}
