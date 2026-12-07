<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The platform found the end customer in a version of the attestation key's eligibility list.
 *
 * @phpstan-type BetaUserProfilePolicyAttestationListMatchShape = array{
 *   eligibilityListID: string, type: 'list'
 * }
 */
final class BetaUserProfilePolicyAttestationListMatch implements BaseModel
{
    /** @use SdkModel<BetaUserProfilePolicyAttestationListMatchShape> */
    use SdkModel;

    /** @var 'list' $type */
    #[Required(type: new ConstantOf('list'))]
    public string $type = 'list';

    /**
     * ID of the version of the attestation key's eligibility list in which the platform found the end customer, prefixed `elst_`.
     */
    #[Required('eligibility_list_id')]
    public string $eligibilityListID;

    /**
     * `new BetaUserProfilePolicyAttestationListMatch()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaUserProfilePolicyAttestationListMatch::with(eligibilityListID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaUserProfilePolicyAttestationListMatch())->withEligibilityListID(...)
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
    public static function with(string $eligibilityListID): self
    {
        $self = new self;

        $self['eligibilityListID'] = $eligibilityListID;

        return $self;
    }

    /**
     * ID of the version of the attestation key's eligibility list in which the platform found the end customer, prefixed `elst_`.
     */
    public function withEligibilityListID(string $eligibilityListID): self
    {
        $self = clone $this;
        $self['eligibilityListID'] = $eligibilityListID;

        return $self;
    }

    /**
     * @param 'list' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
