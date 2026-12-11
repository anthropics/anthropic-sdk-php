<?php

namespace Tests\Services\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Threads\BetaManagedAgentsBedrockSessionThread;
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
final class ThreadsTest extends TestCase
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
            ->sessions
            ->threads
            ->retrieve(
                'sthr_011CZkZVWa6oJjw1rgXZpnBt',
                sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaManagedAgentsBedrockSessionThread::class,
            $result,
        );
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->sessions
            ->threads
            ->retrieve(
                'sthr_011CZkZVWa6oJjw1rgXZpnBt',
                sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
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
            BetaManagedAgentsBedrockSessionThread::class,
            $result,
        );
    }

    #[Test]
    public function testList(): void
    {
        $page = (new BedrockService($this->client))->sessions->threads->list(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                BetaManagedAgentsBedrockSessionThread::class,
                $item,
            );
        }
    }

    #[Test]
    public function testArchive(): void
    {
        $result = (new BedrockService($this->client))
            ->sessions
            ->threads
            ->archive(
                'sthr_011CZkZVWa6oJjw1rgXZpnBt',
                sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
                requestOptions: [
                    'extraQueryParams' => [
                        'beta' => 'true', 'bedrock' => 'true',
                    ],
                ],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaManagedAgentsBedrockSessionThread::class,
            $result,
        );
    }

    #[Test]
    public function testArchiveWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))
            ->sessions
            ->threads
            ->archive(
                'sthr_011CZkZVWa6oJjw1rgXZpnBt',
                sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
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
            BetaManagedAgentsBedrockSessionThread::class,
            $result,
        );
    }
}
