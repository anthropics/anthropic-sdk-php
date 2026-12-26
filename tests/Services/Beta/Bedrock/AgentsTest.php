<?php

namespace Tests\Services\Beta\Bedrock;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgent;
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
final class AgentsTest extends TestCase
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
        $result = (new BedrockService($this->client))->agents->create(
            executionIdentity: [
                'roleARN' => 'arn:aws:iam::111122223333:role/ExampleAgentRole',
                'type' => 'aws_role',
            ],
            model: 'us.anthropic.claude-sonnet-5-5',
            name: 'My First Agent',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockAgent::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = (new BedrockService($this->client))->agents->create(
            executionIdentity: [
                'roleARN' => 'arn:aws:iam::111122223333:role/ExampleAgentRole',
                'type' => 'aws_role',
            ],
            model: 'us.anthropic.claude-sonnet-5-5',
            name: 'My First Agent',
            description: 'A general-purpose starter agent.',
            mcpServers: [
                [
                    'gatewayARN' => 'arn:aws:bedrock-agentcore:us-east-1:111122223333:gateway/example-gateway-a1b2c3d4e5',
                    'name' => 'example-mcp',
                    'type' => 'aws_agentcore_gateway',
                ],
            ],
            metadata: ['foo' => 'bar'],
            multiagent: [
                'agents' => [
                    'agent_011CZkYqphY8vELVzwCUpqiQ', ['type' => 'self'],
                ],
                'type' => 'coordinator',
            ],
            skills: [['path' => '/workspace/skills', 'type' => 'sandbox_path']],
            system: 'You are a general-purpose agent that can research, write code, run commands, and use connected tools to complete the user\'s task end to end.',
            tools: [
                [
                    'type' => 'agent_toolset_20260401',
                    'configs' => [
                        [
                            'name' => 'bash',
                            'enabled' => true,
                            'permissionPolicy' => ['type' => 'always_allow'],
                            'type' => 'bash',
                        ],
                    ],
                    'defaultConfig' => [
                        'enabled' => true,
                        'permissionPolicy' => ['type' => 'always_allow'],
                    ],
                ],
            ],
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockAgent::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = (new BedrockService($this->client))->agents->retrieve(
            'agent_011CZkYpogX7uDKUyvBTophP',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockAgent::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = (new BedrockService($this->client))->agents->update(
            'agent_011CZkYpogX7uDKUyvBTophP',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockAgent::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = (new BedrockService($this->client))->agents->list(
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

    #[Test]
    public function testArchive(): void
    {
        $result = (new BedrockService($this->client))->agents->archive(
            'agent_011CZkYpogX7uDKUyvBTophP',
            requestOptions: [
                'extraQueryParams' => ['beta' => 'true', 'bedrock' => 'true'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsBedrockAgent::class, $result);
    }
}
