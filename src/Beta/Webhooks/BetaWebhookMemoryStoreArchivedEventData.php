<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookMemoryStoreArchivedEventDataShape = array{
 *   id: string,
 *   memoryStoreID: string,
 *   organizationID: string,
 *   type: 'memory_store.archived',
 *   workspaceID: string,
 * }
 */
final class BetaWebhookMemoryStoreArchivedEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookMemoryStoreArchivedEventDataShape> */
    use SdkModel;

    /** @var 'memory_store.archived' $type */
    #[Required(type: new ConstantOf('memory_store.archived'))]
    public string $type = 'memory_store.archived';

    /**
     * @deprecated Use the field named for the event's resource instead, such as `session_id` on a session event.
     *
     * ID of the resource named by the prefix of `type`.
     */
    #[Required]
    public string $id;

    /**
     * ID of the memory store that triggered the event.
     */
    #[Required('memory_store_id')]
    public string $memoryStoreID;

    #[Required('organization_id')]
    public string $organizationID;

    #[Required('workspace_id')]
    public string $workspaceID;

    /**
     * `new BetaWebhookMemoryStoreArchivedEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookMemoryStoreArchivedEventData::with(
     *   id: ...,
     *   memoryStoreID: ...,
     *   organizationID: ...,
     *   workspaceID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookMemoryStoreArchivedEventData())
     *   ->withID(...)
     *   ->withMemoryStoreID(...)
     *   ->withOrganizationID(...)
     *   ->withWorkspaceID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        string $id,
        string $memoryStoreID,
        string $organizationID,
        string $workspaceID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['memoryStoreID'] = $memoryStoreID;
        $self['organizationID'] = $organizationID;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }

    /**
     * ID of the resource named by the prefix of `type`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * ID of the memory store that triggered the event.
     */
    public function withMemoryStoreID(string $memoryStoreID): self
    {
        $self = clone $this;
        $self['memoryStoreID'] = $memoryStoreID;

        return $self;
    }

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * @param 'memory_store.archived' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withWorkspaceID(string $workspaceID): self
    {
        $self = clone $this;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }
}
