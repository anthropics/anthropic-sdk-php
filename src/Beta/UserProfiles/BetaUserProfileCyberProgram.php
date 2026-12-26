<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * A user profile's standing in the Cyber Verification Program, which relaxes cyber safeguards for requests that name the profile.
 *
 * @phpstan-import-type BetaUserProfileCyberRequirementsShape from \Anthropic\Beta\UserProfiles\BetaUserProfileCyberRequirements
 * @phpstan-import-type BetaUserProfileCyberTierShape from \Anthropic\Beta\UserProfiles\BetaUserProfileCyberTier
 *
 * @phpstan-type BetaUserProfileCyberProgramShape = array{
 *   requirements: null|BetaUserProfileCyberRequirements|BetaUserProfileCyberRequirementsShape,
 *   status: BetaUserProfileProgramStatus|value-of<BetaUserProfileProgramStatus>,
 *   tiers: array<string,BetaUserProfileCyberTier|BetaUserProfileCyberTierShape>,
 * }
 */
final class BetaUserProfileCyberProgram implements BaseModel
{
    /** @use SdkModel<BetaUserProfileCyberProgramShape> */
    use SdkModel;

    /**
     * What a request that names the profile must allow to get the relaxed safeguards of every `active` tier. `null` when no tier is `active`, and wherever `tiers` is `{}`.
     */
    #[Required]
    public ?BetaUserProfileCyberRequirements $requirements;

    /**
     * `active` when at least one tier is `active`, or when the profile has the program's access to earlier models. That access is not a tier: a profile that has it alone reads `active` with every tier `inactive`, or with `tiers` `{}` on a response that does not report tiers. When nothing is `active`, `pending` means that an application or enrollment is under review, or that what Anthropic approved does not yet apply to this profile, and `rejected` means that the application or enrollment was declined.
     *
     * @var value-of<BetaUserProfileProgramStatus> $status
     */
    #[Required(enum: BetaUserProfileProgramStatus::class)]
    public string $status;

    /**
     * The program's tiers, keyed by tier: `a` (Specialized Access), `b` (Red Team Access) and `c` (Defense Access). A response reports either every tier or none. When it reports them, as retrieving the profile normally does, every tier has a key, whether or not it applies to the profile. When it does not, as in the list of user profiles, `tiers` is `{}`, which does not mean that the tiers are inactive. No tier implies another, so read the tier you need. Anthropic may add tiers; ignore a key you do not recognize.
     *
     * @var array<string,BetaUserProfileCyberTier> $tiers
     */
    #[Required(map: BetaUserProfileCyberTier::class)]
    public array $tiers;

    /**
     * `new BetaUserProfileCyberProgram()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaUserProfileCyberProgram::with(requirements: ..., status: ..., tiers: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaUserProfileCyberProgram())
     *   ->withRequirements(...)
     *   ->withStatus(...)
     *   ->withTiers(...)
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
     * @param BetaUserProfileCyberRequirements|BetaUserProfileCyberRequirementsShape|null $requirements
     * @param BetaUserProfileProgramStatus|value-of<BetaUserProfileProgramStatus> $status
     * @param array<string,BetaUserProfileCyberTier|BetaUserProfileCyberTierShape> $tiers
     */
    public static function with(
        BetaUserProfileCyberRequirements|array|null $requirements,
        BetaUserProfileProgramStatus|string $status,
        array $tiers,
    ): self {
        $self = new self;

        $self['requirements'] = $requirements;
        $self['status'] = $status;
        $self['tiers'] = $tiers;

        return $self;
    }

    /**
     * What a request that names the profile must allow to get the relaxed safeguards of every `active` tier. `null` when no tier is `active`, and wherever `tiers` is `{}`.
     *
     * @param BetaUserProfileCyberRequirements|BetaUserProfileCyberRequirementsShape|null $requirements
     */
    public function withRequirements(
        BetaUserProfileCyberRequirements|array|null $requirements
    ): self {
        $self = clone $this;
        $self['requirements'] = $requirements;

        return $self;
    }

    /**
     * `active` when at least one tier is `active`, or when the profile has the program's access to earlier models. That access is not a tier: a profile that has it alone reads `active` with every tier `inactive`, or with `tiers` `{}` on a response that does not report tiers. When nothing is `active`, `pending` means that an application or enrollment is under review, or that what Anthropic approved does not yet apply to this profile, and `rejected` means that the application or enrollment was declined.
     *
     * @param BetaUserProfileProgramStatus|value-of<BetaUserProfileProgramStatus> $status
     */
    public function withStatus(
        BetaUserProfileProgramStatus|string $status
    ): self {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The program's tiers, keyed by tier: `a` (Specialized Access), `b` (Red Team Access) and `c` (Defense Access). A response reports either every tier or none. When it reports them, as retrieving the profile normally does, every tier has a key, whether or not it applies to the profile. When it does not, as in the list of user profiles, `tiers` is `{}`, which does not mean that the tiers are inactive. No tier implies another, so read the tier you need. Anthropic may add tiers; ignore a key you do not recognize.
     *
     * @param array<string,BetaUserProfileCyberTier|BetaUserProfileCyberTierShape> $tiers
     */
    public function withTiers(array $tiers): self
    {
        $self = clone $this;
        $self['tiers'] = $tiers;

        return $self;
    }
}
