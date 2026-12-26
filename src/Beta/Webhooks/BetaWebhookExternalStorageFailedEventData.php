<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookExternalStorageFailedEventDataShape = array{
 *   id: string,
 *   externalStorageID: string,
 *   organizationID: string,
 *   type: 'external_storage.failed',
 * }
 */
final class BetaWebhookExternalStorageFailedEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookExternalStorageFailedEventDataShape> */
    use SdkModel;

    /** @var 'external_storage.failed' $type */
    #[Required(type: new ConstantOf('external_storage.failed'))]
    public string $type = 'external_storage.failed';

    /**
     * @deprecated Use the field named for the event's resource instead, such as `session_id` on a session event.
     *
     * ID of the resource named by the prefix of `type`.
     */
    #[Required]
    public string $id;

    /**
     * ID (`estrg_...`) of the External Storage whose bucket failed Anthropic's check or passes it again.
     */
    #[Required('external_storage_id')]
    public string $externalStorageID;

    #[Required('organization_id')]
    public string $organizationID;

    /**
     * `new BetaWebhookExternalStorageFailedEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookExternalStorageFailedEventData::with(
     *   id: ...,
     *   externalStorageID: ...,
     *   organizationID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookExternalStorageFailedEventData())
     *   ->withID(...)
     *   ->withExternalStorageID(...)
     *   ->withOrganizationID(...)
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
        string $externalStorageID,
        string $organizationID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['externalStorageID'] = $externalStorageID;
        $self['organizationID'] = $organizationID;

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
     * ID (`estrg_...`) of the External Storage whose bucket failed Anthropic's check or passes it again.
     */
    public function withExternalStorageID(string $externalStorageID): self
    {
        $self = clone $this;
        $self['externalStorageID'] = $externalStorageID;

        return $self;
    }

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * @param 'external_storage.failed' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
