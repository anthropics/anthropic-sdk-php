<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Confirms that a Bundle Domain was deleted.
 *
 * @phpstan-type BetaClaudeTagDeletedBundleDomainShape = array{
 *   bundleDomainID: string, type: 'bundle_domain_deleted'
 * }
 */
final class BetaClaudeTagDeletedBundleDomain implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagDeletedBundleDomainShape> */
    use SdkModel;

    /** @var 'bundle_domain_deleted' $type */
    #[Required(type: new ConstantOf('bundle_domain_deleted'))]
    public string $type = 'bundle_domain_deleted';

    /**
     * The identifier the Bundle Domain had.
     */
    #[Required('bundle_domain_id')]
    public string $bundleDomainID;

    /**
     * `new BetaClaudeTagDeletedBundleDomain()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagDeletedBundleDomain::with(bundleDomainID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagDeletedBundleDomain())->withBundleDomainID(...)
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
    public static function with(string $bundleDomainID): self
    {
        $self = new self;

        $self['bundleDomainID'] = $bundleDomainID;

        return $self;
    }

    /**
     * The identifier the Bundle Domain had.
     */
    public function withBundleDomainID(string $bundleDomainID): self
    {
        $self = clone $this;
        $self['bundleDomainID'] = $bundleDomainID;

        return $self;
    }

    /**
     * @param 'bundle_domain_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
