<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * A limit Anthropic has placed on the entity this profile represents and not yet resolved, discriminated by `type`: `restriction` or `ban`. More types may be added; read a `type` you do not recognize as `restriction`.
 *
 * @phpstan-import-type BetaUserProfileEnforcementActionRestrictionShape from \Anthropic\Beta\UserProfiles\BetaUserProfileEnforcementActionRestriction
 * @phpstan-import-type BetaUserProfileEnforcementActionBanShape from \Anthropic\Beta\UserProfiles\BetaUserProfileEnforcementActionBan
 *
 * @phpstan-type BetaUserProfileEnforcementActionVariants = BetaUserProfileEnforcementActionRestriction|BetaUserProfileEnforcementActionBan
 * @phpstan-type BetaUserProfileEnforcementActionShape = BetaUserProfileEnforcementActionVariants|BetaUserProfileEnforcementActionRestrictionShape|BetaUserProfileEnforcementActionBanShape
 */
final class BetaUserProfileEnforcementAction implements ConverterSource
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
            'restriction' => BetaUserProfileEnforcementActionRestriction::class,
            'ban' => BetaUserProfileEnforcementActionBan::class,
        ];
    }
}
