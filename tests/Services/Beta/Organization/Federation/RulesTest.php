<?php

namespace Tests\Services\Beta\Organization\Federation;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Federation\Rules\BetaFederationRule;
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
final class RulesTest extends TestCase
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
        $result = $this->client->beta->organization->federation->rules->create(
            issuerID: 'fdis_01SDCCSbTxrXDpWc1phhtcfK',
            match: [],
            name: 'prod-deploy-pipeline',
            oauthScope: 'workspace:developer',
            target: [
                'serviceAccountID' => 'svac_01SDCCSbTxrXDpWc1phhtcfK',
                'type' => 'service_account',
            ],
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaFederationRule::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->beta->organization->federation->rules->create(
            issuerID: 'fdis_01SDCCSbTxrXDpWc1phhtcfK',
            match: [
                'audience' => 'audience',
                'claims' => [
                    'event_name' => 'push',
                    'ref' => 'refs/heads/main',
                    'repository_id' => '123456789',
                    'repository_owner_id' => '987654321',
                ],
                'condition' => 'condition',
                'subjectPrefix' => 'subject_prefix',
            ],
            name: 'prod-deploy-pipeline',
            oauthScope: 'workspace:developer',
            target: [
                'serviceAccountID' => 'svac_01SDCCSbTxrXDpWc1phhtcfK',
                'type' => 'service_account',
                'serviceAccountName' => 'service_account_name',
            ],
            appliesToAllWorkspaces: true,
            attributes: ['foo' => 'string'],
            description: 'description',
            tokenLifetimeSeconds: 60,
            workspaceID: 'wrkspc_01AbCdEfGhJkLmNpQrStUvWx',
            betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaFederationRule::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->federation
            ->rules
            ->retrieve(
                'federation_rule_id',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaFederationRule::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->beta->organization->federation->rules->update(
            'federation_rule_id',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaFederationRule::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->beta->organization->federation->rules->list(
            requestOptions: ['extraQueryParams' => ['beta' => 'true']]
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(BetaFederationRule::class, $item);
        }
    }

    #[Test]
    public function testArchive(): void
    {
        $result = $this->client->beta->organization->federation->rules->archive(
            'federation_rule_id',
            requestOptions: ['extraQueryParams' => ['beta' => 'true']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaFederationRule::class, $result);
    }
}
