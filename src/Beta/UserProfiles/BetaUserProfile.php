<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Beta\UserProfiles\BetaUserProfile\AccessType;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A record of an entity that the platform serves through the API, such as an end-user of the platform's product or a company that the platform resells Claude access to.
 *
 * A Messages, Message Batches or token counting request can send a profile's `id` in the `anthropic-user-profile-id` header to attribute the request to that entity.
 *
 * @phpstan-import-type BetaUserProfileEnforcementActionShape from \Anthropic\Beta\UserProfiles\BetaUserProfileEnforcementAction
 * @phpstan-import-type BetaUserProfileExternalUserDetailsShape from \Anthropic\Beta\UserProfiles\BetaUserProfileExternalUserDetails
 * @phpstan-import-type BetaUserProfilePolicyAttestationShape from \Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestation
 * @phpstan-import-type BetaUserProfileProgramsShape from \Anthropic\Beta\UserProfiles\BetaUserProfilePrograms
 * @phpstan-import-type BetaUserProfileEnforcementActionVariants from \Anthropic\Beta\UserProfiles\BetaUserProfileEnforcementAction
 * @phpstan-import-type BetaUserProfilePolicyAttestationVariants from \Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestation
 *
 * @phpstan-type BetaUserProfileShape = array{
 *   id: string,
 *   accessType: AccessType|value-of<AccessType>,
 *   createdAt: \DateTimeInterface,
 *   enforcementActions: list<BetaUserProfileEnforcementActionShape>,
 *   enforcementStatus: BetaUserProfileEnforcementStatus|value-of<BetaUserProfileEnforcementStatus>,
 *   externalUserDetails: BetaUserProfileExternalUserDetails|BetaUserProfileExternalUserDetailsShape,
 *   metadata: array<string,string>,
 *   name: string|null,
 *   policyAttestations: array<string,BetaUserProfilePolicyAttestationShape>,
 *   programs: BetaUserProfilePrograms|BetaUserProfileProgramsShape,
 *   type: 'user_profile',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class BetaUserProfile implements BaseModel
{
    /** @use SdkModel<BetaUserProfileShape> */
    use SdkModel;

    /**
     * Object type. Always `user_profile`.
     *
     * @var 'user_profile' $type
     */
    #[Required(type: new ConstantOf('user_profile'))]
    public string $type = 'user_profile';

    /**
     * Unique identifier for this user profile, prefixed `uprof_`.
     */
    #[Required]
    public string $id;

    /**
     * How the platform uses the API for this entity: `application` (default) or `passthrough`. Absent under the legacy `user-profiles-2026-03-24` beta header.
     *
     * @var value-of<AccessType> $accessType
     */
    #[Required('access_type', enum: AccessType::class)]
    public string $accessType;

    /**
     * When this user profile was created, in RFC 3339 format.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The enforcement actions open on this profile; empty when none is open. Absent under the `user-profiles-2026-09-04` and earlier beta headers.
     *
     * @var list<BetaUserProfileEnforcementActionVariants> $enforcementActions
     */
    #[Required(
        'enforcement_actions',
        list: BetaUserProfileEnforcementAction::class,
    )]
    public array $enforcementActions;

    /**
     * Anthropic's enforcement status of this profile, from its open enforcement actions and any identity check under review, by the first rule that applies: `banned` while any open action is a `ban`; `pending` while a restriction that an identity check can clear is open, the end user has submitted that check, Anthropic's review of it has not ended, and no open action's `reason` is `account_compromise`; `restricted` while any action is open; `unrestricted` while none is. Absent under the `user-profiles-2026-09-04` and earlier beta headers.
     *
     * @var value-of<BetaUserProfileEnforcementStatus> $enforcementStatus
     */
    #[Required(
        'enforcement_status',
        enum: BetaUserProfileEnforcementStatus::class,
    )]
    public string $enforcementStatus;

    /**
     * Details about the entity this profile represents, as the platform states them; not verified by Anthropic. Every field is present, `null` until the platform supplies a value. Absent under the legacy `user-profiles-2026-03-24` and `user-profiles-2026-08-18` beta headers, which serve `reference_id` as the top-level `external_id` and, under `user-profiles-2026-08-18`, `onboarded_at` as `external_user_onboarded_at`.
     */
    #[Required('external_user_details')]
    public BetaUserProfileExternalUserDetails $externalUserDetails;

    /**
     * Arbitrary key-value metadata. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
     *
     * @var array<string,string> $metadata
     */
    #[Required(map: 'string')]
    public array $metadata;

    /**
     * Real-world name of the entity this profile represents (company or individual). For a company the platform resells Claude access to (`access_type` `passthrough`) this is that company's name. `null` until the platform supplies one.
     */
    #[Required]
    public ?string $name;

    /**
     * Policy attestations recorded on this profile, keyed by attestation key (for example `efs_edc_20261119`). Each value says how the platform established the attestation. Send the `platform-efs-attestation-2026-11-05` beta header to read these; without that header this can be `{}` whatever the profile holds.
     *
     * @var array<string,BetaUserProfilePolicyAttestationVariants> $policyAttestations
     */
    #[Required(
        'policy_attestations',
        map: BetaUserProfilePolicyAttestation::class,
    )]
    public array $policyAttestations;

    /**
     * The profile's standing in each Anthropic program, such as the Cyber Verification Program. Present when the request sends no user-profiles beta header; absent under the `user-profiles-2026-09-04` and earlier beta headers, which serve `trust_grants` instead.
     */
    #[Required]
    public BetaUserProfilePrograms $programs;

    /**
     * When this user profile was last modified, in RFC 3339 format. It normally also updates shortly after Anthropic gives the profile an approval or withdraws one. Other changes to the statuses that Anthropic reports do not always update it, so read the status itself rather than watching this timestamp.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new BetaUserProfile()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaUserProfile::with(
     *   id: ...,
     *   accessType: ...,
     *   createdAt: ...,
     *   enforcementActions: ...,
     *   enforcementStatus: ...,
     *   externalUserDetails: ...,
     *   metadata: ...,
     *   name: ...,
     *   policyAttestations: ...,
     *   programs: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaUserProfile())
     *   ->withID(...)
     *   ->withAccessType(...)
     *   ->withCreatedAt(...)
     *   ->withEnforcementActions(...)
     *   ->withEnforcementStatus(...)
     *   ->withExternalUserDetails(...)
     *   ->withMetadata(...)
     *   ->withName(...)
     *   ->withPolicyAttestations(...)
     *   ->withPrograms(...)
     *   ->withUpdatedAt(...)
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
     *
     * @param AccessType|value-of<AccessType> $accessType
     * @param list<BetaUserProfileEnforcementActionShape> $enforcementActions
     * @param BetaUserProfileEnforcementStatus|value-of<BetaUserProfileEnforcementStatus> $enforcementStatus
     * @param BetaUserProfileExternalUserDetails|BetaUserProfileExternalUserDetailsShape $externalUserDetails
     * @param array<string,string> $metadata
     * @param array<string,BetaUserProfilePolicyAttestationShape> $policyAttestations
     * @param BetaUserProfilePrograms|BetaUserProfileProgramsShape $programs
     */
    public static function with(
        string $id,
        AccessType|string $accessType,
        \DateTimeInterface $createdAt,
        array $enforcementActions,
        BetaUserProfileEnforcementStatus|string $enforcementStatus,
        BetaUserProfileExternalUserDetails|array $externalUserDetails,
        array $metadata,
        ?string $name,
        array $policyAttestations,
        BetaUserProfilePrograms|array $programs,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['accessType'] = $accessType;
        $self['createdAt'] = $createdAt;
        $self['enforcementActions'] = $enforcementActions;
        $self['enforcementStatus'] = $enforcementStatus;
        $self['externalUserDetails'] = $externalUserDetails;
        $self['metadata'] = $metadata;
        $self['name'] = $name;
        $self['policyAttestations'] = $policyAttestations;
        $self['programs'] = $programs;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Unique identifier for this user profile, prefixed `uprof_`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * How the platform uses the API for this entity: `application` (default) or `passthrough`. Absent under the legacy `user-profiles-2026-03-24` beta header.
     *
     * @param AccessType|value-of<AccessType> $accessType
     */
    public function withAccessType(AccessType|string $accessType): self
    {
        $self = clone $this;
        $self['accessType'] = $accessType;

        return $self;
    }

    /**
     * When this user profile was created, in RFC 3339 format.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The enforcement actions open on this profile; empty when none is open. Absent under the `user-profiles-2026-09-04` and earlier beta headers.
     *
     * @param list<BetaUserProfileEnforcementActionShape> $enforcementActions
     */
    public function withEnforcementActions(array $enforcementActions): self
    {
        $self = clone $this;
        $self['enforcementActions'] = $enforcementActions;

        return $self;
    }

    /**
     * Anthropic's enforcement status of this profile, from its open enforcement actions and any identity check under review, by the first rule that applies: `banned` while any open action is a `ban`; `pending` while a restriction that an identity check can clear is open, the end user has submitted that check, Anthropic's review of it has not ended, and no open action's `reason` is `account_compromise`; `restricted` while any action is open; `unrestricted` while none is. Absent under the `user-profiles-2026-09-04` and earlier beta headers.
     *
     * @param BetaUserProfileEnforcementStatus|value-of<BetaUserProfileEnforcementStatus> $enforcementStatus
     */
    public function withEnforcementStatus(
        BetaUserProfileEnforcementStatus|string $enforcementStatus
    ): self {
        $self = clone $this;
        $self['enforcementStatus'] = $enforcementStatus;

        return $self;
    }

    /**
     * Details about the entity this profile represents, as the platform states them; not verified by Anthropic. Every field is present, `null` until the platform supplies a value. Absent under the legacy `user-profiles-2026-03-24` and `user-profiles-2026-08-18` beta headers, which serve `reference_id` as the top-level `external_id` and, under `user-profiles-2026-08-18`, `onboarded_at` as `external_user_onboarded_at`.
     *
     * @param BetaUserProfileExternalUserDetails|BetaUserProfileExternalUserDetailsShape $externalUserDetails
     */
    public function withExternalUserDetails(
        BetaUserProfileExternalUserDetails|array $externalUserDetails
    ): self {
        $self = clone $this;
        $self['externalUserDetails'] = $externalUserDetails;

        return $self;
    }

    /**
     * Arbitrary key-value metadata. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
     *
     * @param array<string,string> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Real-world name of the entity this profile represents (company or individual). For a company the platform resells Claude access to (`access_type` `passthrough`) this is that company's name. `null` until the platform supplies one.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Policy attestations recorded on this profile, keyed by attestation key (for example `efs_edc_20261119`). Each value says how the platform established the attestation. Send the `platform-efs-attestation-2026-11-05` beta header to read these; without that header this can be `{}` whatever the profile holds.
     *
     * @param array<string,BetaUserProfilePolicyAttestationShape> $policyAttestations
     */
    public function withPolicyAttestations(array $policyAttestations): self
    {
        $self = clone $this;
        $self['policyAttestations'] = $policyAttestations;

        return $self;
    }

    /**
     * The profile's standing in each Anthropic program, such as the Cyber Verification Program. Present when the request sends no user-profiles beta header; absent under the `user-profiles-2026-09-04` and earlier beta headers, which serve `trust_grants` instead.
     *
     * @param BetaUserProfilePrograms|BetaUserProfileProgramsShape $programs
     */
    public function withPrograms(BetaUserProfilePrograms|array $programs): self
    {
        $self = clone $this;
        $self['programs'] = $programs;

        return $self;
    }

    /**
     * Object type. Always `user_profile`.
     *
     * @param 'user_profile' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When this user profile was last modified, in RFC 3339 format. It normally also updates shortly after Anthropic gives the profile an approval or withdraws one. Other changes to the statuses that Anthropic reports do not always update it, so read the status itself rather than watching this timestamp.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
