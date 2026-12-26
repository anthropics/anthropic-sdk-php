<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookExternalStorageRecoveredEventDataShape = array{
 *   id: string,
 *   externalStorageID: string,
 *   organizationID: string,
 *   type: 'external_storage.recovered',
 * }
 */
final class BetaWebhookExternalStorageRecoveredEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookExternalStorageRecoveredEventDataShape> */
    use SdkModel;

    /** @var 'external_storage.recovered' $type */
    #[Required(type: new ConstantOf('external_storage.recovered'))]
    public string $type = 'external_storage.recovered';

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
     * `new BetaWebhookExternalStorageRecoveredEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookExternalStorageRecoveredEventData::with(
     *   id: ...,
     *   externalStorageID: ...,
     *   organizationID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookExternalStorageRecoveredEventData())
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
     * @param 'external_storage.recovered' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
