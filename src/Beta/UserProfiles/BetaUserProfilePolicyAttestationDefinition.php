<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The platform itself applied the definition in the attestation key's policy. Only platforms that Anthropic has approved to apply the definition themselves may use this type. Others use `list`.
 *
 * @phpstan-type BetaUserProfilePolicyAttestationDefinitionShape = array{
 *   type: 'policy'
 * }
 */
final class BetaUserProfilePolicyAttestationDefinition implements BaseModel
{
    /** @use SdkModel<BetaUserProfilePolicyAttestationDefinitionShape> */
    use SdkModel;

    /** @var 'policy' $type */
    #[Required(type: new ConstantOf('policy'))]
    public string $type = 'policy';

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
     * @param 'policy' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
