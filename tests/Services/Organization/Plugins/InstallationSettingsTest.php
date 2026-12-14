<?php

namespace Tests\Services\Organization\Plugins;

use Anthropic\Client;
use Anthropic\Core\Util;
use Anthropic\Organization\Plugins\InstallationSettings\DeletedPluginInstallationSetting;
use Anthropic\Organization\Plugins\InstallationSettings\PluginInstallationSetting;
use Anthropic\Organization\Plugins\PluginInstallationPreference;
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
            ->organization
            ->plugins
            ->installationSettings
            ->update(
                'target',
                pluginID: 'plugin_id',
                installationPreference: PluginInstallationPreference::REQUIRED,
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PluginInstallationSetting::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->organization
            ->plugins
            ->installationSettings
            ->update(
                'target',
                pluginID: 'plugin_id',
                installationPreference: PluginInstallationPreference::REQUIRED,
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PluginInstallationSetting::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this
            ->client
            ->organization
            ->plugins
            ->installationSettings
            ->list('plugin_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(PluginInstallationSetting::class, $item);
        }
    }

    #[Test]
    public function testRemove(): void
    {
        $result = $this
            ->client
            ->organization
            ->plugins
            ->installationSettings
            ->remove('target', pluginID: 'plugin_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            DeletedPluginInstallationSetting::class,
            $result,
        );
    }

    #[Test]
    public function testRemoveWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->organization
            ->plugins
            ->installationSettings
            ->remove('target', pluginID: 'plugin_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            DeletedPluginInstallationSetting::class,
            $result,
        );
    }
}
