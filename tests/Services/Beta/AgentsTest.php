<?php

namespace Tests\Services\Beta;

use Anthropic\Beta\Agents\BetaManagedAgentsAgent;
use Anthropic\Beta\Agents\BetaManagedAgentsModel;
use Anthropic\Beta\AnthropicBeta;
use Anthropic\Client;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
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
        $result = $this->client->beta->agents->create(
            model: ['id' => BetaManagedAgentsModel::CLAUDE_OPUS_5_5],
            name: 'My First Agent',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaManagedAgentsAgent::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->beta->agents->create(
            model: [
                'id' => BetaManagedAgentsModel::CLAUDE_OPUS_5_5,
                'effort' => 'high',
                'inferenceGeo' => 'inference_geo',
                'speed' => 'standard',
            ],
            name: 'My First Agent',
            description: 'A general-purpose starter agent.',
            executionIdentity: [
                'roleARN' => 'arn:aws:iam::228601553692:role/T',
                'type' => 'aws_role',
            ],
            mcpServers: [
                [
                    'name' => 'example-mcp',
                    'type' => 'url',
                    'url' => 'https://example-server.modelcontextprotocol.io/sse',
                    'skills' => [
                        'type' => 'enabled',
                        'defaultConfig' => [
                            'permissionPolicy' => ['type' => 'always_allow'],
                        ],
                    ],
                ],
            ],
            metadata: ['foo' => 'bar'],
            multiagent: [
                'type' => 'multiagent_20261001',
                'advisor' => ['type' => 'disabled'],
                'subagents' => [
                    'type' => 'enabled',
                    'inlineAgents' => ['type' => 'disabled'],
                    'predefinedAgents' => ['agent_011CZkYqphY8vELVzwCUpqiQ'],
                ],
                'workflows' => [
                    'type' => 'enabled',
                    'inlineAgents' => ['type' => 'disabled'],
                    'predefinedAgents' => [
                        [
                            'id' => 'agent_011CZkYqphY8vELVzwCUpqiQ',
                            'type' => 'agent',
                            'version' => 1,
                        ],
                    ],
                ],
            ],
            skills: [
                ['skillID' => 'xlsx', 'type' => 'anthropic', 'version' => '1'],
            ],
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
            workspaceID: 'wrkspc_011CZkZaBF1tNoB5wlCeusgy',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaManagedAgentsAgent::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->beta->agents->retrieve(
            'agent_011CZkYpogX7uDKUyvBTophP',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaManagedAgentsAgent::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->beta->agents->update(
            'agent_011CZkYpogX7uDKUyvBTophP',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaManagedAgentsAgent::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->beta->agents->list(
            requestOptions: ['extraQueryParams' => ['beta' => 'true']]
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(BetaManagedAgentsAgent::class, $item);
        }
    }

    #[Test]
    public function testArchive(): void
    {
        $result = $this->client->beta->agents->archive(
            'agent_011CZkYpogX7uDKUyvBTophP',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaManagedAgentsAgent::class, $result);
    }
}
