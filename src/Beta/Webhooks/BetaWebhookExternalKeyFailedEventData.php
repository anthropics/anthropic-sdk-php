<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookExternalKeyFailedEventDataShape = array{
 *   id: string,
 *   externalKeyID: string,
 *   organizationID: string,
 *   type: 'external_key.failed',
 * }
 */
final class BetaWebhookExternalKeyFailedEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookExternalKeyFailedEventDataShape> */
    use SdkModel;

    /** @var 'external_key.failed' $type */
    #[Required(type: new ConstantOf('external_key.failed'))]
    public string $type = 'external_key.failed';

    /**
     * @deprecated Use the field named for the event's resource instead, such as `session_id` on a session event.
     *
     * ID of the resource named by the prefix of `type`.
     */
    #[Required]
    public string $id;

    /**
     * ID (`ekey_...`) of the external key that stopped working or works again.
     */
    #[Required('external_key_id')]
    public string $externalKeyID;

    #[Required('organization_id')]
    public string $organizationID;

    /**
     * `new BetaWebhookExternalKeyFailedEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookExternalKeyFailedEventData::with(
     *   id: ...,
     *   externalKeyID: ...,
     *   organizationID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookExternalKeyFailedEventData())
     *   ->withID(...)
     *   ->withExternalKeyID(...)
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
        string $externalKeyID,
        string $organizationID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['externalKeyID'] = $externalKeyID;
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
     * ID (`ekey_...`) of the external key that stopped working or works again.
     */
    public function withExternalKeyID(string $externalKeyID): self
    {
        $self = clone $this;
        $self['externalKeyID'] = $externalKeyID;

        return $self;
    }

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * @param 'external_key.failed' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
