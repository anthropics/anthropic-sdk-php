<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The attestation was recorded without saying how it was established.
 *
 * @phpstan-type BetaUserProfilePolicyAttestationUnspecifiedShape = array{
 *   type: 'unspecified'
 * }
 */
final class BetaUserProfilePolicyAttestationUnspecified implements BaseModel
{
    /** @use SdkModel<BetaUserProfilePolicyAttestationUnspecifiedShape> */
    use SdkModel;

    /** @var 'unspecified' $type */
    #[Required(type: new ConstantOf('unspecified'))]
    public string $type = 'unspecified';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'unspecified' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
