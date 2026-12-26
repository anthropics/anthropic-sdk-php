<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\EligibilityLists;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * No version of an eligibility list that the organization can read has this ID.
 *
 * @phpstan-type EligibilityListNotFoundErrorDetailsShape = array{
 *   errorCode: 'eligibility_list_not_found'
 * }
 */
final class EligibilityListNotFoundErrorDetails implements BaseModel
{
    /** @use SdkModel<EligibilityListNotFoundErrorDetailsShape> */
    use SdkModel;

    /** @var 'eligibility_list_not_found' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('eligibility_list_not_found'),
    )]
    public string $errorCode = 'eligibility_list_not_found';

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
     * @param 'eligibility_list_not_found' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
