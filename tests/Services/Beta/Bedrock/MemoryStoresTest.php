<?php

namespace Tests\Services\Beta\Bedrock;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStore;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStoreListItem;
use Anthropic\Beta\MemoryStores\BetaManagedAgentsDeletedMemoryStore;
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
final class MemoryStoresTest extends TestCase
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
    public function testCreate(): void
    {
        $result = (new BedrockService($this->client))->memoryStores->create(
            name: 'User Preferences',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ManagedAgentsBedrockMemoryStore::class,
            $result,
        );
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))->memoryStores->create(
            name: 'User Preferences',
            backend: ['type' => 'managed'],
            description: 'Per-user preferences and project context.',
            metadata: ['foo' => 'string'],
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ManagedAgentsBedrockMemoryStore::class,
            $result,
        );
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = (new BedrockService($this->client))->memoryStores->retrieve(
            'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ManagedAgentsBedrockMemoryStore::class,
            $result,
        );
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = (new BedrockService($this->client))->memoryStores->update(
            'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ManagedAgentsBedrockMemoryStore::class,
            $result,
        );
    }

    #[Test]
    public function testList(): void
    {
        $page = (new BedrockService($this->client))->memoryStores->list(
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                ManagedAgentsBedrockMemoryStoreListItem::class,
                $item,
            );
        }
    }

    #[Test]
    public function testDelete(): void
    {
        $result = (new BedrockService($this->client))->memoryStores->delete(
            'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaManagedAgentsDeletedMemoryStore::class,
            $result,
        );
    }

    #[Test]
    public function testArchive(): void
    {
        $result = (new BedrockService($this->client))->memoryStores->archive(
            'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ManagedAgentsBedrockMemoryStore::class,
            $result,
        );
    }
}
