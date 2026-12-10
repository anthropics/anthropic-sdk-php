<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\EligibilityLists;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The version's file has been retired. List the versions again and download the newest.
 *
 * @phpstan-type EligibilityListFileRetiredErrorDetailsShape = array{
 *   errorCode: 'eligibility_list_file_retired'
 * }
 */
final class EligibilityListFileRetiredErrorDetails implements BaseModel
{
    /** @use SdkModel<EligibilityListFileRetiredErrorDetailsShape> */
    use SdkModel;

    /** @var 'eligibility_list_file_retired' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('eligibility_list_file_retired'),
    )]
    public string $errorCode = 'eligibility_list_file_retired';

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
     * @param 'eligibility_list_file_retired' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
