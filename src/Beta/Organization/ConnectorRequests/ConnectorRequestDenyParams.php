<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Deny the organization's Connector Request for one directory connector: every member
 * waiting on it is denied, and with `block` the connector is also blocked, so that
 * members can no longer ask for it.
 *
 * The denial uses this key as `resolved_by` and one new `resolution_id`. Members are not
 * emailed, and claude.ai shows them the outcome. The call is also accepted as a retry
 * while the Connector Request is `denied`, and then sets the block if `block` is true
 * and no block is set yet. While the Connector Request is `approved`, the call returns a `400`
 * with error code `connector_request_approved`. Set a Connector Request Block instead if
 * members should not be able to ask for the connector again.
 *
 * Denying is done in steps that each take effect on their own. A `503` means the call may
 * have stopped part of the way: members it denied stay denied, and repeating the call
 * finishes it. A `503` with error code `block_not_recorded` means that the members were
 * denied but the block was not recorded. Repeat the call to finish.
 *
 * **Accepted credentials:** an Admin API key with the `write:connector_requests` scope.
 *
 * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\ConnectorRequestsService::deny()
 *
 * @phpstan-type ConnectorRequestDenyParamsShape = array{
 *   block?: bool|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class ConnectorRequestDenyParams implements BaseModel
{
    /** @use SdkModel<ConnectorRequestDenyParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Also set a Connector Request Block on the connector, so that members can no longer ask for it. Defaults to `false`.
     */
    #[Optional]
    public ?bool $block;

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
    public static function with(?bool $block = null, ?array $betas = null): self
    {
        $self = new self;

        null !== $block && $self['block'] = $block;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Also set a Connector Request Block on the connector, so that members can no longer ask for it. Defaults to `false`.
     */
    public function withBlock(bool $block): self
    {
        $self = clone $this;
        $self['block'] = $block;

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
