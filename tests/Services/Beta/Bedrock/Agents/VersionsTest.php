<?php

namespace Tests\Services\Beta\Bedrock\Agents;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItem;
use Anthropic\Client;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\Services\Beta\BedrockService;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class VersionsTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(apiKey: 'my-anthropic-api-key', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testList(): void
    {
        $page = (new BedrockService($this->client))->agents->versions->list(
            'agent_011CZkYpogX7uDKUyvBTophP',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                ManagedAgentsBedrockAgentListItem::class,
                $item,
            );
        }
    }
}
