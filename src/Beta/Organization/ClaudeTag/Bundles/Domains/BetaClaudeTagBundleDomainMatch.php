<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The requests that a Bundle Domain covers: those that fit every field.
 *
 * @phpstan-type BetaClaudeTagBundleDomainMatchShape = array{
 *   condition: string|null,
 *   hosts: list<string>,
 *   methods: list<BetaClaudeTagBundleDomainMethod|value-of<BetaClaudeTagBundleDomainMethod>>|null,
 *   pathPatterns: list<string>|null,
 *   ports: list<int>|null,
 * }
 */
final class BetaClaudeTagBundleDomainMatch implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleDomainMatchShape> */
    use SdkModel;

    /**
     * A CEL expression that the requests also fit. Null when there is none. This API cannot set it.
     */
    #[Required]
    public ?string $condition;

    /**
     * The hosts. An entry is a hostname, or `*.` followed by a domain, which covers the hosts under that domain and not the domain itself. `["*"]` covers every host. Never empty.
     *
     * @var list<string> $hosts
     */
    #[Required(list: 'string')]
    public array $hosts;

    /**
     * The HTTP methods. Null for every method.
     *
     * @var list<value-of<BetaClaudeTagBundleDomainMethod>>|null $methods
     */
    #[Required(list: BetaClaudeTagBundleDomainMethod::class)]
    public ?array $methods;

    /**
     * RE2 regular expressions for the paths. Null for every path.
     *
     * @var list<string>|null $pathPatterns
     */
    #[Required('path_patterns', list: 'string')]
    public ?array $pathPatterns;

    /**
     * The ports. Null for every port.
     *
     * @var list<int>|null $ports
     */
    #[Required(list: 'int')]
    public ?array $ports;

    /**
     * `new BetaClaudeTagBundleDomainMatch()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleDomainMatch::with(
     *   condition: ...,
     *   hosts: ...,
     *   methods: ...,
     *   pathPatterns: ...,
     *   ports: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleDomainMatch())
     *   ->withCondition(...)
     *   ->withHosts(...)
     *   ->withMethods(...)
     *   ->withPathPatterns(...)
     *   ->withPorts(...)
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
        ?string $condition,
        array $hosts,
        ?array $methods,
        ?array $pathPatterns,
        ?array $ports,
    ): self {
        $self = new self;

        $self['condition'] = $condition;
        $self['hosts'] = $hosts;
        $self['methods'] = $methods;
        $self['pathPatterns'] = $pathPatterns;
        $self['ports'] = $ports;

        return $self;
    }

    /**
     * A CEL expression that the requests also fit. Null when there is none. This API cannot set it.
     */
    public function withCondition(?string $condition): self
    {
        $self = clone $this;
        $self['condition'] = $condition;

        return $self;
    }

    /**
     * The hosts. An entry is a hostname, or `*.` followed by a domain, which covers the hosts under that domain and not the domain itself. `["*"]` covers every host. Never empty.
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
     * The HTTP methods. Null for every method.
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
     * RE2 regular expressions for the paths. Null for every path.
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
     * The ports. Null for every port.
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
