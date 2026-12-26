<?php

namespace Tests\Services\Beta\Organization\Plugins;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Plugins\InstallationSettings\BetaDeletedPluginInstallationSetting;
use Anthropic\Beta\Organization\Plugins\InstallationSettings\BetaPluginInstallationSetting;
use Anthropic\Beta\Organization\Plugins\PluginInstallationPreference;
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
final class InstallationSettingsTest extends TestCase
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
    public function testUpdate(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->plugins
            ->installationSettings
            ->update(
                'target',
                pluginID: 'plugin_id',
                installationPreference: PluginInstallationPreference::REQUIRED,
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaPluginInstallationSetting::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->plugins
            ->installationSettings
            ->update(
                'target',
                pluginID: 'plugin_id',
                installationPreference: PluginInstallationPreference::REQUIRED,
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BetaPluginInstallationSetting::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this
            ->client
            ->beta
            ->organization
            ->plugins
            ->installationSettings
            ->list(
                'plugin_id',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                BetaPluginInstallationSetting::class,
                $item,
            );
        }
    }

    #[Test]
    public function testRemove(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->plugins
            ->installationSettings
            ->remove(
                'target',
                pluginID: 'plugin_id',
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaDeletedPluginInstallationSetting::class,
            $result,
        );
    }

    #[Test]
    public function testRemoveWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->beta
            ->organization
            ->plugins
            ->installationSettings
            ->remove(
                'target',
                pluginID: 'plugin_id',
                betas: [AnthropicBeta::COMPUTER_USE_2024_10_22],
                requestOptions: ['extraQueryParams' => ['beta' => 'true']],
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            BetaDeletedPluginInstallationSetting::class,
            $result,
        );
    }
}
