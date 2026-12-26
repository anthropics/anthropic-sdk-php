<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The requests to cover. A field left out is unchanged.
 *
 * @phpstan-type BetaClaudeTagBundleDomainMatchUpdateShape = array{
 *   hosts?: list<string>|null,
 *   methods?: list<BetaClaudeTagBundleDomainMethod|value-of<BetaClaudeTagBundleDomainMethod>>|null,
 *   pathPatterns?: list<string>|null,
 *   ports?: list<int>|null,
 * }
 */
final class BetaClaudeTagBundleDomainMatchUpdate implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleDomainMatchUpdateShape> */
    use SdkModel;

    /**
     * The hosts, as the whole list. An entry is a hostname, or `*.` followed by a domain. `*.example.com` does not cover `example.com` itself. To allow every host, send `["*"]`. You cannot use `*` in a block or with other hosts.
     *
     * @var list<string>|null $hosts
     */
    #[Optional(list: 'string')]
    public ?array $hosts;

    /**
     * The HTTP methods, as the whole list. Null covers every method, including `POST` and `DELETE`.
     *
     * @var list<value-of<BetaClaudeTagBundleDomainMethod>>|null $methods
     */
    #[Optional(list: BetaClaudeTagBundleDomainMethod::class, nullable: true)]
    public ?array $methods;

    /**
     * RE2 regular expressions for the paths, as the whole list. A pattern can match anywhere in the path. Null covers every path.
     *
     * @var list<string>|null $pathPatterns
     */
    #[Optional('path_patterns', list: 'string', nullable: true)]
    public ?array $pathPatterns;

    /**
     * The port numbers, as the whole list. Null covers every port. It cannot be null for an allow.
     *
     * @var list<int>|null $ports
     */
    #[Optional(list: 'int', nullable: true)]
    public ?array $ports;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $hosts
     * @param list<BetaClaudeTagBundleDomainMethod|value-of<BetaClaudeTagBundleDomainMethod>>|null $methods
     * @param list<string>|null $pathPatterns
     * @param list<int>|null $ports
     */
    public static function with(
        ?array $hosts = null,
        ?array $methods = null,
        ?array $pathPatterns = null,
        ?array $ports = null,
    ): self {
        $self = new self;

        null !== $hosts && $self['hosts'] = $hosts;
        null !== $methods && $self['methods'] = $methods;
        null !== $pathPatterns && $self['pathPatterns'] = $pathPatterns;
        null !== $ports && $self['ports'] = $ports;

        return $self;
    }

    /**
     * The hosts, as the whole list. An entry is a hostname, or `*.` followed by a domain. `*.example.com` does not cover `example.com` itself. To allow every host, send `["*"]`. You cannot use `*` in a block or with other hosts.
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
     * The HTTP methods, as the whole list. Null covers every method, including `POST` and `DELETE`.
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
     * RE2 regular expressions for the paths, as the whole list. A pattern can match anywhere in the path. Null covers every path.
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
     * The port numbers, as the whole list. Null covers every port. It cannot be null for an allow.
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
