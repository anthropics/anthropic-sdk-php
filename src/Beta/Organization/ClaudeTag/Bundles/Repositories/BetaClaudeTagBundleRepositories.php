<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Repositories;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The GitHub repositories a Bundle grants Claude write access or read-only access to.
 *
 * @phpstan-type BetaClaudeTagBundleRepositoriesShape = array{
 *   bundleID: string,
 *   readOnlyRepositories: list<string>,
 *   repositories: list<string>,
 *   type: 'bundle_repositories',
 * }
 */
final class BetaClaudeTagBundleRepositories implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleRepositoriesShape> */
    use SdkModel;

    /** @var 'bundle_repositories' $type */
    #[Required(type: new ConstantOf('bundle_repositories'))]
    public string $type = 'bundle_repositories';

    /**
     * The Bundle's identifier, starting with `capp_`.
     */
    #[Required('bundle_id')]
    public string $bundleID;

    /**
     * The repositories with read-only access, spelled and sorted like `repositories`. A repository with write access is only in `repositories`.
     *
     * @var list<string> $readOnlyRepositories
     */
    #[Required('read_only_repositories', list: 'string')]
    public array $readOnlyRepositories;

    /**
     * The repositories with write access. Entries of the form `owner/repo`, or `owner/*` for every repository Claude's GitHub App reaches in that GitHub organization, with `host/` in front on a GitHub Enterprise host. Each is spelled as GitHub spells it now, and the list is sorted by code point after lowercasing.
     *
     * @var list<string> $repositories
     */
    #[Required(list: 'string')]
    public array $repositories;

    /**
     * `new BetaClaudeTagBundleRepositories()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleRepositories::with(
     *   bundleID: ...,
     *   readOnlyRepositories: ...,
     *   repositories: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleRepositories())
     *   ->withBundleID(...)
     *   ->withReadOnlyRepositories(...)
     *   ->withRepositories(...)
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
     * @param list<string> $readOnlyRepositories
     * @param list<string> $repositories
     */
    public static function with(
        string $bundleID,
        array $readOnlyRepositories,
        array $repositories,
    ): self {
        $self = new self;

        $self['bundleID'] = $bundleID;
        $self['readOnlyRepositories'] = $readOnlyRepositories;
        $self['repositories'] = $repositories;

        return $self;
    }

    /**
     * The Bundle's identifier, starting with `capp_`.
     */
    public function withBundleID(string $bundleID): self
    {
        $self = clone $this;
        $self['bundleID'] = $bundleID;

        return $self;
    }

    /**
     * The repositories with read-only access, spelled and sorted like `repositories`. A repository with write access is only in `repositories`.
     *
     * @param list<string> $readOnlyRepositories
     */
    public function withReadOnlyRepositories(array $readOnlyRepositories): self
    {
        $self = clone $this;
        $self['readOnlyRepositories'] = $readOnlyRepositories;

        return $self;
    }

    /**
     * The repositories with write access. Entries of the form `owner/repo`, or `owner/*` for every repository Claude's GitHub App reaches in that GitHub organization, with `host/` in front on a GitHub Enterprise host. Each is spelled as GitHub spells it now, and the list is sorted by code point after lowercasing.
     *
     * @param list<string> $repositories
     */
    public function withRepositories(array $repositories): self
    {
        $self = clone $this;
        $self['repositories'] = $repositories;

        return $self;
    }

    /**
     * @param 'bundle_repositories' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
