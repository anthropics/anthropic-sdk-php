<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Attributes\Sensitive;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * A header for a credential to send.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialHeaderParamShape = array{
 *   name: string, value: string
 * }
 */
final class BetaClaudeTagBundleCredentialHeaderParam implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialHeaderParamShape> */
    use SdkModel;

    /**
     * An HTTP header name, up to 128 bytes.
     */
    #[Required]
    public string $name;

    /**
     * The header's whole value, with any scheme, as in `Bearer sk_...`. Up to 8,192 bytes. Never returned.
     */
    #[Required]
    #[Sensitive]
    public string $value;

    /**
     * `new BetaClaudeTagBundleCredentialHeaderParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialHeaderParam::with(name: ..., value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialHeaderParam())->withName(...)->withValue(...)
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
    public static function with(string $name, string $value): self
    {
        $self = new self;

        $self['name'] = $name;
        $self['value'] = $value;

        return $self;
    }

    /**
     * An HTTP header name, up to 128 bytes.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The header's whole value, with any scheme, as in `Bearer sk_...`. Up to 8,192 bytes. Never returned.
     */
    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
