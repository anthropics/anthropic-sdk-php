<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * A header a credential sends.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialHeaderShape = array{name: string}
 */
final class BetaClaudeTagBundleCredentialHeader implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialHeaderShape> */
    use SdkModel;

    /**
     * The header's name.
     */
    #[Required]
    public string $name;

    /**
     * `new BetaClaudeTagBundleCredentialHeader()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialHeader::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialHeader())->withName(...)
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
    public static function with(string $name): self
    {
        $self = new self;

        $self['name'] = $name;

        return $self;
    }

    /**
     * The header's name.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
