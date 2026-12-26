<?php

namespace Tests\Services\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BetaManagedAgentsBedrockMemoryVersion;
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
final class MemoryVersionsTest extends TestCase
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
    public function testRetrieve(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memoryVersions
            ->retrieve(
                'memver_011CZkZBJq5dWxk9fVLNcPht',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaManagedAgentsBedrockMemoryVersion::class,
            $result,
        );
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memoryVersions
            ->retrieve(
                'memver_011CZkZBJq5dWxk9fVLNcPht',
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
        $this->assertInstanceOf(
            BetaManagedAgentsBedrockMemoryVersion::class,
            $result,
        );
    }

    #[Test]
    public function testList(): void
    {
        $page = (new BedrockService($this->client))
            ->memoryStores
            ->memoryVersions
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
            $this->assertInstanceOf(
                BetaManagedAgentsBedrockMemoryVersion::class,
                $item,
            );
        }
    }

    #[Test]
    public function testRedact(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memoryVersions
            ->redact(
                'memver_011CZkZBJq5dWxk9fVLNcPht',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaManagedAgentsBedrockMemoryVersion::class,
            $result,
        );
    }

    #[Test]
    public function testRedactWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->memoryStores
            ->memoryVersions
            ->redact(
                'memver_011CZkZBJq5dWxk9fVLNcPht',
                memoryStoreID: 'memstore_01Wf3kQ8tZxB2mVr7HcJ4aNd',
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaManagedAgentsBedrockMemoryVersion::class,
            $result,
        );
    }
}
