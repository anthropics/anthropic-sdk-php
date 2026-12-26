<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequestBlocks;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Block one directory connector for the organization, whether or not any member asked
 * for it.
 *
 * Members can no longer ask for the connector, and every member waiting on it is denied,
 * as the Deny Connector Request endpoint does. The block is set whatever the Connector
 * Request's `status`. A block that is already present is left as it is and returned. Only
 * a connector that the connector directory lists and shows to the organization can be
 * blocked with this endpoint, and any other returns `404`. To block one that it no longer
 * shows, deny its Connector Request with `block`. A block on a connector that the
 * organization has enabled takes effect once the connector is removed.
 *
 * Setting a block is done in steps that each take effect on their own. A `503` means the
 * call may have stopped part of the way: members it denied stay denied, no block was
 * recorded, and repeating the call finishes it. A `503` with error code
 * `block_not_recorded` means that every waiting member was denied but the block was not
 * recorded. Repeat the call to finish. If the directory has stopped showing the
 * connector meanwhile, the repeat returns `404`, and denying its Connector Request with
 * `block` sets the block instead.
 *
 * **Accepted credentials:** an Admin API key with the `write:connector_requests` scope.
 *
 * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\ConnectorRequestBlocksService::set()
 *
 * @phpstan-type ConnectorRequestBlockSetParamsShape = array{
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null
 * }
 */
final class ConnectorRequestBlockSetParams implements BaseModel
{
    /** @use SdkModel<ConnectorRequestBlockSetParamsShape> */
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
