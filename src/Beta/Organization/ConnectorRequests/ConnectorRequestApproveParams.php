<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Approve the organization's Connector Request for one directory connector: enable the
 * connector for the organization and approve every member waiting on it.
 *
 * The connector is enabled exactly as when an owner enables it in claude.ai with no
 * options: under the listing's name and URL, without managed sign-in, and with no RBAC
 * Role assignment, so members whose role grants all connectors can use it at once. Every
 * waiting member is approved, with this key as `resolved_by` and one new `resolution_id`,
 * any Connector Request Block on the connector is removed, and the returned Connector
 * Request's `connector_id` is the enabled Connector's ID. If the organization already has
 * a Connector for the listing, nothing is created and the members are approved against it.
 *
 * The call is accepted while the Connector Request is `pending` or `approved`. While it is
 * `approved` and the organization still has the Connector, the call enables nothing and
 * only removes any block. While it is `denied`, the call returns a `400` with error code
 * `connector_request_denied`, because enabling a connector with nobody waiting would
 * leave the status `denied`. Enable the connector in claude.ai's settings instead, or
 * remove any Connector Request Block and approve after a member asks again.
 *
 * Some connectors cannot be enabled through this API while the organization has no
 * Connector for the listing, and return a `400`: one that needs input at enable time that
 * only claude.ai's settings can take (`connector_requires_setup`, whose `details.setup`
 * says which input), one the organization enabled earlier and has since removed
 * (`connector_previously_removed`), any connector while the organization must accept
 * legal terms each time it enables one (`legal_attestation_required`), and one that
 * cannot be enabled in claude.ai either (`connector_unavailable`). In the first three
 * cases an owner can enable the connector in claude.ai, which approves this request; in
 * the last, deny the request so that the members waiting on it are answered. Approvals
 * that enable a connector are also rate limited for each organization, beyond the Admin
 * API's request limits, and a `429` means nothing changed.
 *
 * Approving is done in steps that each take effect on their own. A `503` means the call
 * may have stopped part of the way: a Connector it enabled stays enabled, members it
 * approved stay approved, and repeating the call finishes it. A `503` with error code
 * `block_not_removed` means that everything but removing the block was done. Repeat the
 * call, or delete the Connector Request Block, to finish.
 *
 * **Accepted credentials:** an Admin API key with the `write:connector_requests` scope.
 *
 * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\ConnectorRequestsService::approve()
 *
 * @phpstan-type ConnectorRequestApproveParamsShape = array{
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null
 * }
 */
final class ConnectorRequestApproveParams implements BaseModel
{
    /** @use SdkModel<ConnectorRequestApproveParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(?array $betas = null): self
    {
        $self = new self;

        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
