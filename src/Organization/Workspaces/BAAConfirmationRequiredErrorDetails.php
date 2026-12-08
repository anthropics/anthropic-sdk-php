<?php

declare(strict_types=1);

namespace Anthropic\Organization\Workspaces;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization has a Business Associate Agreement (BAA), which does not cover Enterprise Frontier Safeguards, so the request changed nothing. Make the change in the Claude Console and confirm that no protected health information (PHI) will be sent to the Workspace.
 *
 * @phpstan-type BAAConfirmationRequiredErrorDetailsShape = array{
 *   errorCode: 'baa_confirmation_required'
 * }
 */
final class BAAConfirmationRequiredErrorDetails implements BaseModel
{
    /** @use SdkModel<BAAConfirmationRequiredErrorDetailsShape> */
    use SdkModel;

    /** @var 'baa_confirmation_required' $errorCode */
    #[Required('error_code', type: new ConstantOf('baa_confirmation_required'))]
    public string $errorCode = 'baa_confirmation_required';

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
     * @param 'baa_confirmation_required' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
