<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Attributes\Sensitive;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Send a username and password by HTTP Basic authentication.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialBasicAuthParamShape = array{
 *   password: string, type: 'basic', username: string
 * }
 */
final class BetaClaudeTagBundleCredentialBasicAuthParam implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialBasicAuthParamShape> */
    use SdkModel;

    /** @var 'basic' $type */
    #[Required(type: new ConstantOf('basic'))]
    public string $type = 'basic';

    /**
     * The password, up to 8,192 bytes. It can be empty. Never returned.
     */
    #[Required]
    #[Sensitive]
    public string $password;

    /**
     * The username, 1 to 512 bytes. Never returned.
     */
    #[Required]
    #[Sensitive]
    public string $username;

    /**
     * `new BetaClaudeTagBundleCredentialBasicAuthParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialBasicAuthParam::with(password: ..., username: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialBasicAuthParam())
     *   ->withPassword(...)
     *   ->withUsername(...)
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
    public static function with(string $password, string $username): self
    {
        $self = new self;

        $self['password'] = $password;
        $self['username'] = $username;

        return $self;
    }

    /**
     * The password, up to 8,192 bytes. It can be empty. Never returned.
     */
    public function withPassword(string $password): self
    {
        $self = clone $this;
        $self['password'] = $password;

        return $self;
    }

    /**
     * @param 'basic' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The username, 1 to 512 bytes. Never returned.
     */
    public function withUsername(string $username): self
    {
        $self = clone $this;
        $self['username'] = $username;

        return $self;
    }
}
