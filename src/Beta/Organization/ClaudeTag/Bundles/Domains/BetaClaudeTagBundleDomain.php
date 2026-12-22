<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A network rule of a Bundle. It allows or blocks requests in the sessions that can use the Bundle.
 *
 * @phpstan-import-type BetaClaudeTagBundleDomainActionShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction
 * @phpstan-import-type BetaClaudeTagBundleDomainMatchShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainMatch
 * @phpstan-import-type BetaClaudeTagBundleDomainActionVariants from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction
 *
 * @phpstan-type BetaClaudeTagBundleDomainShape = array{
 *   id: string,
 *   action: BetaClaudeTagBundleDomainActionShape,
 *   bundleID: string,
 *   createdAt: \DateTimeInterface,
 *   match: BetaClaudeTagBundleDomainMatch|BetaClaudeTagBundleDomainMatchShape,
 *   readOnly: bool,
 *   type: 'bundle_domain',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class BetaClaudeTagBundleDomain implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleDomainShape> */
    use SdkModel;

    /** @var 'bundle_domain' $type */
    #[Required(type: new ConstantOf('bundle_domain'))]
    public string $type = 'bundle_domain';

    /**
     * The Bundle Domain's identifier. Starts with `apr_`.
     */
    #[Required]
    public string $id;

    /**
     * What happens to those requests.
     *
     * @var BetaClaudeTagBundleDomainActionVariants $action
     */
    #[Required(union: BetaClaudeTagBundleDomainAction::class)]
    public BetaClaudeTagBundleDomainAllow|BetaClaudeTagBundleDomainBlock $action;

    /**
     * The Bundle's identifier. Starts with `capp_`.
     */
    #[Required('bundle_id')]
    public string $bundleID;

    /**
     * Time the Bundle Domain was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The requests it covers.
     */
    #[Required]
    public BetaClaudeTagBundleDomainMatch $match;

    /**
     * True when this API cannot update or delete the Bundle Domain.
     */
    #[Required('read_only')]
    public bool $readOnly;

    /**
     * Time of the last change to the Bundle Domain.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new BetaClaudeTagBundleDomain()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleDomain::with(
     *   id: ...,
     *   action: ...,
     *   bundleID: ...,
     *   createdAt: ...,
     *   match: ...,
     *   readOnly: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleDomain())
     *   ->withID(...)
     *   ->withAction(...)
     *   ->withBundleID(...)
     *   ->withCreatedAt(...)
     *   ->withMatch(...)
     *   ->withReadOnly(...)
     *   ->withUpdatedAt(...)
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
     * @param BetaClaudeTagBundleDomainActionShape $action
     * @param BetaClaudeTagBundleDomainMatch|BetaClaudeTagBundleDomainMatchShape $match
     */
    public static function with(
        string $id,
        BetaClaudeTagBundleDomainAllow|array|BetaClaudeTagBundleDomainBlock $action,
        string $bundleID,
        \DateTimeInterface $createdAt,
        BetaClaudeTagBundleDomainMatch|array $match,
        bool $readOnly,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['action'] = $action;
        $self['bundleID'] = $bundleID;
        $self['createdAt'] = $createdAt;
        $self['match'] = $match;
        $self['readOnly'] = $readOnly;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The Bundle Domain's identifier. Starts with `apr_`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * What happens to those requests.
     *
     * @param BetaClaudeTagBundleDomainActionShape $action
     */
    public function withAction(
        BetaClaudeTagBundleDomainAllow|array|BetaClaudeTagBundleDomainBlock $action,
    ): self {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * The Bundle's identifier. Starts with `capp_`.
     */
    public function withBundleID(string $bundleID): self
    {
        $self = clone $this;
        $self['bundleID'] = $bundleID;

        return $self;
    }

    /**
     * Time the Bundle Domain was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The requests it covers.
     *
     * @param BetaClaudeTagBundleDomainMatch|BetaClaudeTagBundleDomainMatchShape $match
     */
    public function withMatch(BetaClaudeTagBundleDomainMatch|array $match): self
    {
        $self = clone $this;
        $self['match'] = $match;

        return $self;
    }

    /**
     * True when this API cannot update or delete the Bundle Domain.
     */
    public function withReadOnly(bool $readOnly): self
    {
        $self = clone $this;
        $self['readOnly'] = $readOnly;

        return $self;
    }

    /**
     * @param 'bundle_domain' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Time of the last change to the Bundle Domain.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
