<?php

namespace Tests\Services\Organization\Plugins;

use Anthropic\Client;
use Anthropic\Core\FileParam;
use Anthropic\Core\Util;
use Anthropic\Organization\Plugins\Versions\PluginVersion;
use Anthropic\PageCursor;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class VersionsTest extends TestCase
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
        $result = $this->client->organization->plugins->versions->create(
            'plugin_id',
            files: [
                FileParam::fromString(
                    'Example data',
                    filename: uniqid('file-upload-', true),
                ),
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PluginVersion::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->organization->plugins->versions->create(
            'plugin_id',
            files: [
                FileParam::fromString(
                    'Example data',
                    filename: uniqid('file-upload-', true),
                ),
            ],
            releaseNotes: 'release_notes',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PluginVersion::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->organization->plugins->versions->retrieve(
            'version',
            pluginID: 'plugin_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PluginVersion::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        $result = $this->client->organization->plugins->versions->retrieve(
            'version',
            pluginID: 'plugin_id',
            organizationID: 'organization_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PluginVersion::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->organization->plugins->versions->list(
            'plugin_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(PluginVersion::class, $item);
        }
    }

    #[Test]
    public function testDownload(): void
    {
        $result = $this->client->organization->plugins->versions->download(
            'version',
            pluginID: 'plugin_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }

    #[Test]
    public function testDownloadWithOptionalParams(): void
    {
        $result = $this->client->organization->plugins->versions->download(
            'version',
            pluginID: 'plugin_id',
            organizationID: 'organization_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertIsString($result);
    }
}
