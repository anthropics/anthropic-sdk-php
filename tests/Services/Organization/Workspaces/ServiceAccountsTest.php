<?php

namespace Tests\Services\Organization\Workspaces;

use Anthropic\Client;
use Anthropic\Core\Util;
use Anthropic\Organization\ServiceAccounts\ServiceAccountWorkspaceMember;
use Anthropic\Organization\Workspaces\NoBillingWorkspaceRole;
use Anthropic\Organization\Workspaces\ServiceAccounts\ServiceAccountRemoveResponse;
use Anthropic\PageCursor;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class ServiceAccountsTest extends TestCase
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
        $result = $this
            ->client
            ->organization
            ->workspaces
            ->serviceAccounts
            ->retrieve('service_account_id', workspaceID: 'workspace_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountWorkspaceMember::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->organization
            ->workspaces
            ->serviceAccounts
            ->retrieve('service_account_id', workspaceID: 'workspace_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountWorkspaceMember::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this
            ->client
            ->organization
            ->workspaces
            ->serviceAccounts
            ->update(
                'service_account_id',
                workspaceID: 'workspace_id',
                workspaceRole: NoBillingWorkspaceRole::WORKSPACE_ADMIN,
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountWorkspaceMember::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->organization
            ->workspaces
            ->serviceAccounts
            ->update(
                'service_account_id',
                workspaceID: 'workspace_id',
                workspaceRole: NoBillingWorkspaceRole::WORKSPACE_ADMIN,
            )
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountWorkspaceMember::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->organization->workspaces->serviceAccounts->list(
            'workspace_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PageCursor::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                ServiceAccountWorkspaceMember::class,
                $item,
            );
        }
    }

    #[Test]
    public function testAdd(): void
    {
        $result = $this->client->organization->workspaces->serviceAccounts->add(
            'workspace_id',
            serviceAccountID: 'svac_01SDCCSbTxrXDpWc1phhtcfK',
            workspaceRole: NoBillingWorkspaceRole::WORKSPACE_ADMIN,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountWorkspaceMember::class, $result);
    }

    #[Test]
    public function testAddWithOptionalParams(): void
    {
        $result = $this->client->organization->workspaces->serviceAccounts->add(
            'workspace_id',
            serviceAccountID: 'svac_01SDCCSbTxrXDpWc1phhtcfK',
            workspaceRole: NoBillingWorkspaceRole::WORKSPACE_ADMIN,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountWorkspaceMember::class, $result);
    }

    #[Test]
    public function testRemove(): void
    {
        $result = $this
            ->client
            ->organization
            ->workspaces
            ->serviceAccounts
            ->remove('service_account_id', workspaceID: 'workspace_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountRemoveResponse::class, $result);
    }

    #[Test]
    public function testRemoveWithOptionalParams(): void
    {
        $result = $this
            ->client
            ->organization
            ->workspaces
            ->serviceAccounts
            ->remove('service_account_id', workspaceID: 'workspace_id')
        ;

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ServiceAccountRemoveResponse::class, $result);
    }
}
