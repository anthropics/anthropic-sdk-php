<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The credential sends fixed headers.
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialHeaderShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialHeader
 *
 * @phpstan-type BetaClaudeTagBundleCredentialBearerAuthShape = array{
 *   headers: list<BetaClaudeTagBundleCredentialHeader|BetaClaudeTagBundleCredentialHeaderShape>,
 *   type: 'bearer',
 * }
 */
final class BetaClaudeTagBundleCredentialBearerAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialBearerAuthShape> */
    use SdkModel;

    /** @var 'bearer' $type */
    #[Required(type: new ConstantOf('bearer'))]
    public string $type = 'bearer';

    /**
     * The headers it sends. Their values are never returned.
     *
     * @var list<BetaClaudeTagBundleCredentialHeader> $headers
     */
    #[Required(list: BetaClaudeTagBundleCredentialHeader::class)]
    public array $headers;

    /**
     * `new BetaClaudeTagBundleCredentialBearerAuth()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialBearerAuth::with(headers: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialBearerAuth())->withHeaders(...)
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
     * @param list<BetaClaudeTagBundleCredentialHeader|BetaClaudeTagBundleCredentialHeaderShape> $headers
     */
    public static function with(array $headers): self
    {
        $self = new self;

        $self['headers'] = $headers;

        return $self;
    }

    /**
     * The headers it sends. Their values are never returned.
     *
     * @param list<BetaClaudeTagBundleCredentialHeader|BetaClaudeTagBundleCredentialHeaderShape> $headers
     */
    public function withHeaders(array $headers): self
    {
        $self = clone $this;
        $self['headers'] = $headers;

        return $self;
    }

    /**
     * @param 'bearer' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
