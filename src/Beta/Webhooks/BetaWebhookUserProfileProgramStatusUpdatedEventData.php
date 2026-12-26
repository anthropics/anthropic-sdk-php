<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookUserProfileProgramStatusUpdatedEventDataShape = array{
 *   id: string,
 *   organizationID: string,
 *   type: 'user_profile.program_status_updated',
 *   userProfileID: string,
 * }
 */
final class BetaWebhookUserProfileProgramStatusUpdatedEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookUserProfileProgramStatusUpdatedEventDataShape> */
    use SdkModel;

    /** @var 'user_profile.program_status_updated' $type */
    #[Required(type: new ConstantOf('user_profile.program_status_updated'))]
    public string $type = 'user_profile.program_status_updated';

    /**
     * @deprecated Use the field named for the event's resource instead, such as `session_id` on a session event.
     *
     * ID of the resource named by the prefix of `type`.
     */
    #[Required]
    public string $id;

    #[Required('organization_id')]
    public string $organizationID;

    /**
     * ID of the user profile that triggered the event.
     */
    #[Required('user_profile_id')]
    public string $userProfileID;

    /**
     * `new BetaWebhookUserProfileProgramStatusUpdatedEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookUserProfileProgramStatusUpdatedEventData::with(
     *   id: ...,
     *   organizationID: ...,
     *   userProfileID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookUserProfileProgramStatusUpdatedEventData())
     *   ->withID(...)
     *   ->withOrganizationID(...)
     *   ->withUserProfileID(...)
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
        string $organizationID,
        string $userProfileID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['organizationID'] = $organizationID;
        $self['userProfileID'] = $userProfileID;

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

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * @param 'user_profile.program_status_updated' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * ID of the user profile that triggered the event.
     */
    public function withUserProfileID(string $userProfileID): self
    {
        $self = clone $this;
        $self['userProfileID'] = $userProfileID;

        return $self;
    }
}
