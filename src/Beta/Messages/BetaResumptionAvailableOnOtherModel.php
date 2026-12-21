<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * This refusal has a token for another model.
 *
 * @phpstan-type BetaResumptionAvailableOnOtherModelShape = array{
 *   token: string, type: 'available_on_other_model'
 * }
 */
final class BetaResumptionAvailableOnOtherModel implements BaseModel
{
    /** @use SdkModel<BetaResumptionAvailableOnOtherModelShape> */
    use SdkModel;

    /** @var 'available_on_other_model' $type */
    #[Required(type: new ConstantOf('available_on_other_model'))]
    public string $type = 'available_on_other_model';

    /**
     * Opaque token that lets another model take over the turn. Send the request again with `model` set to a permitted fallback target of the model that refused, without `fallbacks`, and with `resumption` set to `{"type": "enabled", "token": "..."}`, using this value as the token. To continue the turn, end `messages` in all of the complete blocks of the turn. To start again, send none of them. The token expires 5 minutes after the refusal.
     */
    #[Required]
    public string $token;

    /**
     * `new BetaResumptionAvailableOnOtherModel()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaResumptionAvailableOnOtherModel::with(token: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaResumptionAvailableOnOtherModel())->withToken(...)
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
     * Opaque token that lets another model take over the turn. Send the request again with `model` set to a permitted fallback target of the model that refused, without `fallbacks`, and with `resumption` set to `{"type": "enabled", "token": "..."}`, using this value as the token. To continue the turn, end `messages` in all of the complete blocks of the turn. To start again, send none of them. The token expires 5 minutes after the refusal.
     */
    public function withToken(string $token): self
    {
        $self = clone $this;
        $self['token'] = $token;

        return $self;
    }

    /**
     * @param 'available_on_other_model' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
