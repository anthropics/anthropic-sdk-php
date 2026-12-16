<?php

namespace Tests\Services\Organization\TelemetryDestinations;

use Anthropic\Client;
use Anthropic\Core\Util;
use Anthropic\Organization\TelemetryDestinations\Workspaces\DeletedTelemetryDestinationWorkspace;
use Anthropic\Organization\TelemetryDestinations\Workspaces\TelemetryDestinationWorkspace;
use Anthropic\PageCursor;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class WorkspacesTest extends TestCase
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
    public function testList(): void
    {
        $page = $this
            ->client
            ->organization
            ->telemetryDestinations
            ->workspaces
            ->list('destination_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                TelemetryDestinationWorkspace::class,
                $item,
            );
        }
    }

    #[Test]
    public function testAdd(): void
    {
        $result = $this
            ->client
            ->organization
            ->telemetryDestinations
            ->workspaces
            ->add('workspace_id', destinationID: 'destination_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TelemetryDestinationWorkspace::class, $result);
    }

    #[Test]
    public function testAddWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->organization
            ->telemetryDestinations
            ->workspaces
            ->add('workspace_id', destinationID: 'destination_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TelemetryDestinationWorkspace::class, $result);
    }

    #[Test]
    public function testRemove(): void
    {
        $result = $this
            ->client
            ->organization
            ->telemetryDestinations
            ->workspaces
            ->remove('workspace_id', destinationID: 'destination_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            DeletedTelemetryDestinationWorkspace::class,
            $result,
        );
    }

    #[Test]
    public function testRemoveWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->organization
            ->telemetryDestinations
            ->workspaces
            ->remove('workspace_id', destinationID: 'destination_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            DeletedTelemetryDestinationWorkspace::class,
            $result,
        );
    }
}
