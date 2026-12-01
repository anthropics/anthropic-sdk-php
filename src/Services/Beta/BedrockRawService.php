<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta;

use Anthropic\Client;
use Anthropic\ServiceContracts\Beta\BedrockRawContract;

final class BedrockRawService implements BedrockRawContract
{
    // @phpstan-ignore-next-line
    public function __construct(private Client $client) {}
}
