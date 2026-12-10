<?php

namespace Tests\Services\Beta\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsDeleteSessionResource;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsFileResource;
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
final class ResourcesTest extends TestCase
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
        $result = $this->client->beta->sessions->resources->retrieve(
            'sesrsc_011CZkZBJq5dWxk9fVLNcPht',
            sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNotNull($result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        $result = $this->client->beta->sessions->resources->retrieve(
            'sesrsc_011CZkZBJq5dWxk9fVLNcPht',
            sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            workspaceID: 'wrkspc_011CZkZaBF1tNoB5wlCeusgy',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNotNull($result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->beta->sessions->resources->update(
            'sesrsc_011CZkZBJq5dWxk9fVLNcPht',
            sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
            authorizationToken: 'ghp_exampletoken',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNotNull($result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this->client->beta->sessions->resources->update(
            'sesrsc_011CZkZBJq5dWxk9fVLNcPht',
            sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
            authorizationToken: 'ghp_exampletoken',
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            workspaceID: 'wrkspc_011CZkZaBF1tNoB5wlCeusgy',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNotNull($result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->beta->sessions->resources->list(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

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
        $result = $this->client->beta->sessions->resources->delete(
            'sesrsc_011CZkZBJq5dWxk9fVLNcPht',
            sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ManagedAgentsDeleteSessionResource::class,
            $result,
        );
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        $result = $this->client->beta->sessions->resources->delete(
            'sesrsc_011CZkZBJq5dWxk9fVLNcPht',
            sessionID: 'sesn_011CZkZAtmR3yMPDzynEDxu7',
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            workspaceID: 'wrkspc_011CZkZaBF1tNoB5wlCeusgy',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ManagedAgentsDeleteSessionResource::class,
            $result,
        );
    }

    #[Test]
    public function testAdd(): void
    {
        $result = $this->client->beta->sessions->resources->add(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            fileID: 'file_011CNha8iCJcU1wXNR6q4V8w',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsFileResource::class, $result);
    }

    #[Test]
    public function testAddWithOptionalParams(): void
    {
        $result = $this->client->beta->sessions->resources->add(
            'sesn_011CZkZAtmR3yMPDzynEDxu7',
            fileID: 'file_011CNha8iCJcU1wXNR6q4V8w',
            type: 'file',
            mountPath: '/uploads/receipt.pdf',
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            workspaceID: 'wrkspc_011CZkZaBF1tNoB5wlCeusgy',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManagedAgentsFileResource::class, $result);
    }
}
