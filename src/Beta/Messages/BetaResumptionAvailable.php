<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * This stop has a token.
 *
 * @phpstan-type BetaResumptionAvailableShape = array{
 *   token: string, type: 'available'
 * }
 */
final class BetaResumptionAvailable implements BaseModel
{
    /** @use SdkModel<BetaResumptionAvailableShape> */
    use SdkModel;

    /** @var 'available' $type */
    #[Required(type: new ConstantOf('available'))]
    public string $type = 'available';

    /**
     * Opaque token that continues the turn. Send the request again with the response's content at the end of `messages` in an `assistant` message, and `resumption` set to `{"type": "enabled", "token": "..."}`, using this value as the token.
     *
     * Store the token and send it back unchanged, within 24 hours. It can be far larger than the rest of the response, and its size and encoding can change.
     */
    #[Required]
    public string $token;

    /**
     * `new BetaResumptionAvailable()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaResumptionAvailable::with(token: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaResumptionAvailable())->withToken(...)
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
    public static function with(string $token): self
    {
        $self = new self;

        $self['token'] = $token;

        return $self;
    }

    /**
     * Opaque token that continues the turn. Send the request again with the response's content at the end of `messages` in an `assistant` message, and `resumption` set to `{"type": "enabled", "token": "..."}`, using this value as the token.
     *
     * Store the token and send it back unchanged, within 24 hours. It can be far larger than the rest of the response, and its size and encoding can change.
     */
    public function withToken(string $token): self
    {
        $self = clone $this;
        $self['token'] = $token;

        return $self;
    }

    /**
     * @param 'available' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
