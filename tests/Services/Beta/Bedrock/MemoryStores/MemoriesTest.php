<?php

namespace Tests\Services\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsDeletedMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryView;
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
final class MemoriesTest extends TestCase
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
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->create(
                'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                content: 'content',
                path: '/P',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsMemory::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->create(
                'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                content: 'content',
                path: '/P',
                view: ManagedAgentsMemoryView::BASIC,
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsMemory::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->retrieve(
                'mem_011CZkZ9X2dpNyB6YbtxvB6e',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsMemory::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->retrieve(
                'mem_011CZkZ9X2dpNyB6YbtxvB6e',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                view: ManagedAgentsMemoryView::BASIC,
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsMemory::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->update(
                'mem_011CZkZ9X2dpNyB6YbtxvB6e',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsMemory::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->update(
                'mem_011CZkZ9X2dpNyB6YbtxvB6e',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                view: ManagedAgentsMemoryView::BASIC,
                content: 'content',
                path: '/P',
                precondition: [
                    'type' => 'content_sha256',
                    'contentSha256' => '210b9798eb53baa4e69d31c1071cf03d212b8ad0ca30cf321e0ea82e120aac26',
                ],
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsMemory::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->list(
                'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertNotNull($item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->delete(
                'mem_011CZkZ9X2dpNyB6YbtxvB6e',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsDeletedMemory::class, $result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memories
            ->delete(
                'mem_011CZkZ9X2dpNyB6YbtxvB6e',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                expectedContentSha256: 'expected_content_sha256',
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsDeletedMemory::class, $result);
    }
}
