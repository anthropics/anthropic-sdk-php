<?php

namespace Tests\Services\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredential;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagDeletedBundleCredential;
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
final class CredentialsTest extends TestCase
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
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->create(
                'capp_011CZkZjLP1cWxj5EtMmdgbq',
                allowedHosts: ['api.example.com'],
                auth: [
                    'headers' => [
                        [
                            'name' => 'Authorization',
                            'value' => 'Bearer YOUR_TOKEN',
                        ],
                    ],
                    'type' => 'bearer',
                ],
                displayName: 'Internal billing API',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaClaudeTagBundleCredential::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->create(
                'capp_011CZkZjLP1cWxj5EtMmdgbq',
                allowedHosts: ['api.example.com'],
                auth: [
                    'headers' => [
                        [
                            'name' => 'Authorization',
                            'value' => 'Bearer YOUR_TOKEN',
                        ],
                    ],
                    'type' => 'bearer',
                ],
                displayName: 'Internal billing API',
                pathPrefixes: ['string'],
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaClaudeTagBundleCredential::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->retrieve(
                'apc_01SvpyRQK3nN6eH9uhRA7n1q',
                bundleID: 'capp_011CZkZjLP1cWxj5EtMmdgbq',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaClaudeTagBundleCredential::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->retrieve(
                'apc_01SvpyRQK3nN6eH9uhRA7n1q',
                bundleID: 'capp_011CZkZjLP1cWxj5EtMmdgbq',
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaClaudeTagBundleCredential::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->update(
                'apc_01SvpyRQK3nN6eH9uhRA7n1q',
                bundleID: 'capp_011CZkZjLP1cWxj5EtMmdgbq',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaClaudeTagBundleCredential::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->update(
                'apc_01SvpyRQK3nN6eH9uhRA7n1q',
                bundleID: 'capp_011CZkZjLP1cWxj5EtMmdgbq',
                allowedHosts: ['string'],
                auth: [
                    'headers' => [['name' => 'name', 'value' => 'value']],
                    'type' => 'bearer',
                ],
                displayName: 'Internal billing API',
                pathPrefixes: ['string'],
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaClaudeTagBundleCredential::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->list(
                'capp_011CZkZjLP1cWxj5EtMmdgbq',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                BetaClaudeTagBundleCredential::class,
                $item,
            );
        }
    }

    #[Test]
    public function testDelete(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->delete(
                'apc_01SvpyRQK3nN6eH9uhRA7n1q',
                bundleID: 'capp_011CZkZjLP1cWxj5EtMmdgbq',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaClaudeTagDeletedBundleCredential::class,
            $result,
        );
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->claudeTag
            ->bundles
            ->credentials
            ->delete(
                'apc_01SvpyRQK3nN6eH9uhRA7n1q',
                bundleID: 'capp_011CZkZjLP1cWxj5EtMmdgbq',
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaClaudeTagDeletedBundleCredential::class,
            $result,
        );
    }
}
