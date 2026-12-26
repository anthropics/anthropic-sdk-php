<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * A recorded policy attestation and how the platform established it, discriminated by `type`: `list`, `policy` or `unspecified`. Treat a `type` you do not recognize as `unspecified`; more may be added.
 *
 * @phpstan-import-type BetaUserProfilePolicyAttestationListMatchShape from \Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestationListMatch
 * @phpstan-import-type BetaUserProfilePolicyAttestationDefinitionShape from \Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestationDefinition
 * @phpstan-import-type BetaUserProfilePolicyAttestationUnspecifiedShape from \Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestationUnspecified
 *
 * @phpstan-type BetaUserProfilePolicyAttestationVariants = BetaUserProfilePolicyAttestationListMatch|BetaUserProfilePolicyAttestationDefinition|BetaUserProfilePolicyAttestationUnspecified
 * @phpstan-type BetaUserProfilePolicyAttestationShape = BetaUserProfilePolicyAttestationVariants|BetaUserProfilePolicyAttestationListMatchShape|BetaUserProfilePolicyAttestationDefinitionShape|BetaUserProfilePolicyAttestationUnspecifiedShape
 */
final class BetaUserProfilePolicyAttestation implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'list' => BetaUserProfilePolicyAttestationListMatch::class,
            'policy' => BetaUserProfilePolicyAttestationDefinition::class,
            'unspecified' => BetaUserProfilePolicyAttestationUnspecified::class,
        ];
    }
}
