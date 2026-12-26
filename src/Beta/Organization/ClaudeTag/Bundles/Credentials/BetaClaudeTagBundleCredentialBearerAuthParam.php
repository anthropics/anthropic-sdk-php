<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Send fixed headers. Each replaces a header of the same name that the session sent.
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialHeaderParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialHeaderParam
 *
 * @phpstan-type BetaClaudeTagBundleCredentialBearerAuthParamShape = array{
 *   headers: list<BetaClaudeTagBundleCredentialHeaderParam|BetaClaudeTagBundleCredentialHeaderParamShape>,
 *   type: 'bearer',
 * }
 */
final class BetaClaudeTagBundleCredentialBearerAuthParam implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialBearerAuthParamShape> */
    use SdkModel;

    /** @var 'bearer' $type */
    #[Required(type: new ConstantOf('bearer'))]
    public string $type = 'bearer';

    /**
     * The headers to send, 1 to 16.
     *
     * @var list<BetaClaudeTagBundleCredentialHeaderParam> $headers
     */
    #[Required(list: BetaClaudeTagBundleCredentialHeaderParam::class)]
    public array $headers;

    /**
     * `new BetaClaudeTagBundleCredentialBearerAuthParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialBearerAuthParam::with(headers: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialBearerAuthParam())->withHeaders(...)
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
     * @param list<BetaClaudeTagBundleCredentialHeaderParam|BetaClaudeTagBundleCredentialHeaderParamShape> $headers
     */
    public static function with(array $headers): self
    {
        $self = new self;

        $self['headers'] = $headers;

        return $self;
    }

    /**
     * The headers to send, 1 to 16.
     *
     * @param list<BetaClaudeTagBundleCredentialHeaderParam|BetaClaudeTagBundleCredentialHeaderParamShape> $headers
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
