<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRecordedException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlock;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\DeletedConnectorRequestBlock;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ConnectorRequestBlocksContract
{
    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param string|null $organizationID Query param: For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $directoryConnectorID,
        ?string $organizationID = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ConnectorRequestBlock;

    /**
     * @api
     *
     * @param int $limit Query param: Page size; default 20, max 1000.
     * @param string|null $organizationID Query param: For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param string|null $page Query param: Opaque cursor from a previous response's `next_page`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<ConnectorRequestBlock>
     *
     * @throws APIException
     */
    public function list(
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;

    /**
     * @api
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function delete(
        string $directoryConnectorID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): DeletedConnectorRequestBlock;

    /**
     * @api
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws SandboxEgressRestrictedException
     * @throws BlockNotRecordedException
     * @throws APIException
     */
    public function set(
        string $directoryConnectorID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ConnectorRequestBlock;
}
