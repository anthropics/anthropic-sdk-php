<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestationParams\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * A policy attestation to record and how the platform established it, discriminated by `type`: `list` or `policy`.
 *
 * @phpstan-import-type BetaUserProfilePolicyAttestationListMatchShape from \Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestationListMatch
 * @phpstan-import-type BetaUserProfilePolicyAttestationDefinitionShape from \Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestationDefinition
 *
 * @phpstan-type BetaUserProfilePolicyAttestationParamsVariants = BetaUserProfilePolicyAttestationListMatch|BetaUserProfilePolicyAttestationDefinition
 * @phpstan-type BetaUserProfilePolicyAttestationParamsShape = BetaUserProfilePolicyAttestationParamsVariants|BetaUserProfilePolicyAttestationListMatchShape|BetaUserProfilePolicyAttestationDefinitionShape
 */
final class BetaUserProfilePolicyAttestationParams implements ConverterSource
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
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::LIST|'list' ? BetaUserProfilePolicyAttestationListMatch : ($type is Type::POLICY|'policy' ? BetaUserProfilePolicyAttestationDefinition : BetaUserProfilePolicyAttestationListMatch|BetaUserProfilePolicyAttestationDefinition))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?string $eligibilityListID = null,
    ): BetaUserProfilePolicyAttestationListMatch|BetaUserProfilePolicyAttestationDefinition {
        return match ($type) {
            Type::LIST, 'list' => BetaUserProfilePolicyAttestationListMatch::with(
                eligibilityListID: $eligibilityListID ?? throw new \ArgumentCountError(
                    '$eligibilityListID is required'
                ),
            ),
            Type::POLICY, 'policy' => BetaUserProfilePolicyAttestationDefinition::with(),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
