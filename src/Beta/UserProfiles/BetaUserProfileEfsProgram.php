<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * A user profile's standing in Enterprise Frontier Safeguards, a program under which Anthropic approves the entity the profile represents and may approve any of the program's features.
 *
 * @phpstan-import-type BetaUserProfileEfsFeatureShape from \Anthropic\Beta\UserProfiles\BetaUserProfileEfsFeature
 *
 * @phpstan-type BetaUserProfileEfsProgramShape = array{
 *   features: array<string,BetaUserProfileEfsFeature|BetaUserProfileEfsFeatureShape>,
 *   status: BetaUserProfileProgramStatus|value-of<BetaUserProfileProgramStatus>,
 * }
 */
final class BetaUserProfileEfsProgram implements BaseModel
{
    /** @use SdkModel<BetaUserProfileEfsProgramShape> */
    use SdkModel;

    /**
     * The program's features, keyed by feature: `data_retention_exemption` (use of models that normally require data retention, without the data being retained), `cmek` (customer-managed encryption keys) and `storage` (customer-owned storage). Every feature that the caller's organization may read has a key, whether or not it is approved; a missing key does not mean that the feature is inactive. Anthropic may add features; ignore a key you do not recognize.
     *
     * @var array<string,BetaUserProfileEfsFeature> $features
     */
    #[Required(map: BetaUserProfileEfsFeature::class)]
    public array $features;

    /**
     * Anthropic's decision on the entity the profile represents: `pending` while it is awaited, `active` once Anthropic has approved the entity for the program, or `rejected` once Anthropic has declined or has removed the entity from the program. `active` does not mean that any one feature is approved: read the feature you need in `features`.
     *
     * @var value-of<BetaUserProfileProgramStatus> $status
     */
    #[Required(enum: BetaUserProfileProgramStatus::class)]
    public string $status;

    /**
     * `new BetaUserProfileEfsProgram()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaUserProfileEfsProgram::with(features: ..., status: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaUserProfileEfsProgram())->withFeatures(...)->withStatus(...)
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
     * @param array<string,BetaUserProfileEfsFeature|BetaUserProfileEfsFeatureShape> $features
     * @param BetaUserProfileProgramStatus|value-of<BetaUserProfileProgramStatus> $status
     */
    public static function with(
        array $features,
        BetaUserProfileProgramStatus|string $status,
    ): self {
        $self = new self;

        $self['features'] = $features;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The program's features, keyed by feature: `data_retention_exemption` (use of models that normally require data retention, without the data being retained), `cmek` (customer-managed encryption keys) and `storage` (customer-owned storage). Every feature that the caller's organization may read has a key, whether or not it is approved; a missing key does not mean that the feature is inactive. Anthropic may add features; ignore a key you do not recognize.
     *
     * @param array<string,BetaUserProfileEfsFeature|BetaUserProfileEfsFeatureShape> $features
     */
    public function withFeatures(array $features): self
    {
        $self = clone $this;
        $self['features'] = $features;

        return $self;
    }

    /**
     * Anthropic's decision on the entity the profile represents: `pending` while it is awaited, `active` once Anthropic has approved the entity for the program, or `rejected` once Anthropic has declined or has removed the entity from the program. `active` does not mean that any one feature is approved: read the feature you need in `features`.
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
}
