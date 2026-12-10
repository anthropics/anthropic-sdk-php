<?php

namespace Tests\Services\Beta\Bedrock;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSession;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItem;
use Anthropic\Beta\BetaCurrency;
use Anthropic\Beta\Sessions\BetaManagedAgentsDeletedSession;
use Anthropic\BidirectionalPageCursor;
use Anthropic\Client;
use Anthropic\Core\Util;
use Anthropic\Services\Beta\BedrockService;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class SessionsTest extends TestCase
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
        $result = (new BedrockService($this->client))->sessions->create(
            agent: 'agent_011CZkYpogX7uDKUyvBTophP',
            environmentID: 'arn:aws:bedrock-agentcore:us-east-1:111122223333:runtime/example-sandbox-a1b2c3d4e5',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockSession::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))->sessions->create(
            agent: 'agent_011CZkYpogX7uDKUyvBTophP',
            environmentID: 'arn:aws:bedrock-agentcore:us-east-1:111122223333:runtime/example-sandbox-a1b2c3d4e5',
            budget: [
                'maxListCost' => [
                    'amount' => '2500', 'currency' => BetaCurrency::USD,
                ],
                'type' => 'limit',
            ],
            executionIdentity: [
                'roleARN' => 'arn:aws:iam::111122223333:role/ExampleRole',
                'type' => 'aws_role',
            ],
            initialEvents: [
                [
                    'content' => [
                        ['text' => 'Summarize claim 2291.', 'type' => 'text'],
                    ],
                    'type' => 'user.message',
                ],
            ],
            metadata: ['foo' => 'string'],
            resources: [
                [
                    'mountAs' => 'read_write',
                    'mountPath' => '/mnt/outputs',
                    'region' => 'us-east-1',
                    's3URI' => 's3://acme-agents/outputs/{session_id}/',
                    'type' => 's3_mount',
                    'description' => 'The finished claim report',
                    'instructions' => 'Cite the file and page for every fact you take from these.',
                    'isOutput' => true,
                ],
            ],
            roleARN: 'arn:y:iam::i:role/y',
            title: 'Claim 2291',
            workingDirectory: '/',
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockSession::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = (new BedrockService($this->client))->sessions->retrieve(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockSession::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = (new BedrockService($this->client))->sessions->update(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockSession::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = (new BedrockService($this->client))->sessions->list(
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BidirectionalPageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                ManagedAgentsBedrockSessionListItem::class,
                $item,
            );
        }
    }

    #[Test]
    public function testDelete(): void
    {
        $result = (new BedrockService($this->client))->sessions->delete(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaManagedAgentsDeletedSession::class,
            $result,
        );
    }

    #[Test]
    public function testArchive(): void
    {
        $result = (new BedrockService($this->client))->sessions->archive(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockSession::class, $result);
    }
}
