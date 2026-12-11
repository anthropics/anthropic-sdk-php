<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization must accept legal terms each time it enables a connector, which only a signed-in owner can do, so the connector cannot be enabled through this API. An owner who enables it in claude.ai approves the Connector Request.
 *
 * @phpstan-type BetaLegalAttestationRequiredErrorDetailsShape = array{
 *   errorCode: 'legal_attestation_required'
 * }
 */
final class BetaLegalAttestationRequiredErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaLegalAttestationRequiredErrorDetailsShape> */
    use SdkModel;

    /** @var 'legal_attestation_required' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('legal_attestation_required'),
    )]
    public string $errorCode = 'legal_attestation_required';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'legal_attestation_required' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
