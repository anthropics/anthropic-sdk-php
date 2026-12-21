<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The requests to cover.
 *
 * @phpstan-type BetaClaudeTagBundleDomainMatchParamShape = array{
 *   hosts: list<string>,
 *   methods?: list<BetaClaudeTagBundleDomainMethod|value-of<BetaClaudeTagBundleDomainMethod>>|null,
 *   pathPatterns?: list<string>|null,
 *   ports?: list<int>|null,
 * }
 */
final class BetaClaudeTagBundleDomainMatchParam implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleDomainMatchParamShape> */
    use SdkModel;

    /**
     * The hosts. An entry is a hostname, or `*.` followed by a domain. `*.example.com` does not cover `example.com` itself. To allow every host, send `["*"]`. You cannot use `*` in a block or with other hosts.
     *
     * @var list<string> $hosts
     */
    #[Required(list: 'string')]
    public array $hosts;

    /**
     * The HTTP methods. Null covers every method, including `POST` and `DELETE`. Defaults to `GET`, `HEAD`, and `OPTIONS` for an allow and to every method for a block.
     *
     * @var list<value-of<BetaClaudeTagBundleDomainMethod>>|null $methods
     */
    #[Optional(list: BetaClaudeTagBundleDomainMethod::class, nullable: true)]
    public ?array $methods;

    /**
     * RE2 regular expressions for the paths. A pattern can match anywhere in the path. Null, the default, covers every path.
     *
     * @var list<string>|null $pathPatterns
     */
    #[Optional('path_patterns', list: 'string', nullable: true)]
    public ?array $pathPatterns;

    /**
     * The port numbers. Defaults to `[443]` for an allow, and to null, which covers every port, for a block. It cannot be null for an allow.
     *
     * @var list<int>|null $ports
     */
    #[Optional(list: 'int', nullable: true)]
    public ?array $ports;

    /**
     * `new BetaClaudeTagBundleDomainMatchParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleDomainMatchParam::with(hosts: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleDomainMatchParam())->withHosts(...)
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
     * @param list<string> $hosts
     * @param list<BetaClaudeTagBundleDomainMethod|value-of<BetaClaudeTagBundleDomainMethod>>|null $methods
     * @param list<string>|null $pathPatterns
     * @param list<int>|null $ports
     */
    public static function with(
        array $hosts,
        ?array $methods = null,
        ?array $pathPatterns = null,
        ?array $ports = null,
    ): self {
        $self = new self;

        $self['hosts'] = $hosts;

        null !== $methods && $self['methods'] = $methods;
        null !== $pathPatterns && $self['pathPatterns'] = $pathPatterns;
        null !== $ports && $self['ports'] = $ports;

        return $self;
    }

    /**
     * The hosts. An entry is a hostname, or `*.` followed by a domain. `*.example.com` does not cover `example.com` itself. To allow every host, send `["*"]`. You cannot use `*` in a block or with other hosts.
     *
     * @param list<string> $hosts
     */
    public function withHosts(array $hosts): self
    {
        $self = clone $this;
        $self['hosts'] = $hosts;

        return $self;
    }

    /**
     * The HTTP methods. Null covers every method, including `POST` and `DELETE`. Defaults to `GET`, `HEAD`, and `OPTIONS` for an allow and to every method for a block.
     *
     * @param list<BetaClaudeTagBundleDomainMethod|value-of<BetaClaudeTagBundleDomainMethod>>|null $methods
     */
    public function withMethods(?array $methods): self
    {
        $self = clone $this;
        $self['methods'] = $methods;

        return $self;
    }

    /**
     * RE2 regular expressions for the paths. A pattern can match anywhere in the path. Null, the default, covers every path.
     *
     * @param list<string>|null $pathPatterns
     */
    public function withPathPatterns(?array $pathPatterns): self
    {
        $self = clone $this;
        $self['pathPatterns'] = $pathPatterns;

        return $self;
    }

    /**
     * The port numbers. Defaults to `[443]` for an allow, and to null, which covers every port, for a block. It cannot be null for an allow.
     *
     * @param list<int>|null $ports
     */
    public function withPorts(?array $ports): self
    {
        $self = clone $this;
        $self['ports'] = $ports;

        return $self;
    }
}
