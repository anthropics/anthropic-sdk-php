<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization's IP allowlist.
 *
 * @phpstan-import-type IPAllowlistEnforcementShape from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistEnforcement
 * @phpstan-import-type IPAllowlistEnforcementVariants from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistEnforcement
 *
 * @phpstan-type IPAllowlistShape = array{
 *   enforcement: IPAllowlistEnforcementShape,
 *   ipRanges: list<string>,
 *   ipRangesVersion: string,
 *   type: 'ip_allowlist',
 * }
 */
final class IPAllowlist implements BaseModel
{
    /** @use SdkModel<IPAllowlistShape> */
    use SdkModel;

    /** @var 'ip_allowlist' $type */
    #[Required(type: new ConstantOf('ip_allowlist'))]
    public string $type = 'ip_allowlist';

    /**
     * Whether the list is enforced. Read-only: turn enforcement on or off in the organization's settings.
     *
     * @var IPAllowlistEnforcementVariants $enforcement
     */
    #[Required(union: IPAllowlistEnforcement::class)]
    public IPAllowlistEnforcementEnabled|IPAllowlistEnforcementDisabled $enforcement;

    /**
     * The allowed ranges in CIDR notation, sorted by their text.
     *
     * @var list<string> $ipRanges
     */
    #[Required('ip_ranges', list: 'string')]
    public array $ipRanges;

    /**
     * An opaque version of `ip_ranges`. Send it with a replace, so that the replace cannot overwrite a change made since this read.
     */
    #[Required('ip_ranges_version')]
    public string $ipRangesVersion;

    /**
     * `new IPAllowlist()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IPAllowlist::with(enforcement: ..., ipRanges: ..., ipRangesVersion: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IPAllowlist())
     *   ->withEnforcement(...)
     *   ->withIPRanges(...)
     *   ->withIPRangesVersion(...)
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
     * @param IPAllowlistEnforcementShape $enforcement
     * @param list<string> $ipRanges
     */
    public static function with(
        IPAllowlistEnforcementEnabled|array|IPAllowlistEnforcementDisabled $enforcement,
        array $ipRanges,
        string $ipRangesVersion,
    ): self {
        $self = new self;

        $self['enforcement'] = $enforcement;
        $self['ipRanges'] = $ipRanges;
        $self['ipRangesVersion'] = $ipRangesVersion;

        return $self;
    }

    /**
     * Whether the list is enforced. Read-only: turn enforcement on or off in the organization's settings.
     *
     * @param IPAllowlistEnforcementShape $enforcement
     */
    public function withEnforcement(
        IPAllowlistEnforcementEnabled|array|IPAllowlistEnforcementDisabled $enforcement,
    ): self {
        $self = clone $this;
        $self['enforcement'] = $enforcement;

        return $self;
    }

    /**
     * The allowed ranges in CIDR notation, sorted by their text.
     *
     * @param list<string> $ipRanges
     */
    public function withIPRanges(array $ipRanges): self
    {
        $self = clone $this;
        $self['ipRanges'] = $ipRanges;

        return $self;
    }

    /**
     * An opaque version of `ip_ranges`. Send it with a replace, so that the replace cannot overwrite a change made since this read.
     */
    public function withIPRangesVersion(string $ipRangesVersion): self
    {
        $self = clone $this;
        $self['ipRangesVersion'] = $ipRangesVersion;

        return $self;
    }

    /**
     * @param 'ip_allowlist' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
