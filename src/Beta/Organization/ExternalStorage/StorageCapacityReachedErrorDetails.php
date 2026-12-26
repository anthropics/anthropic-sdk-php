<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ExternalStorage;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Anthropic has no room for this External Storage at the moment. Contact your Anthropic account team.
 *
 * @phpstan-type StorageCapacityReachedErrorDetailsShape = array{
 *   errorCode: 'storage_capacity_reached', field: string
 * }
 */
final class StorageCapacityReachedErrorDetails implements BaseModel
{
    /** @use SdkModel<StorageCapacityReachedErrorDetailsShape> */
    use SdkModel;

    /** @var 'storage_capacity_reached' $errorCode */
    #[Required('error_code', type: new ConstantOf('storage_capacity_reached'))]
    public string $errorCode = 'storage_capacity_reached';

    /**
     * The request field at fault.
     */
    #[Required]
    public string $field;

    /**
     * `new StorageCapacityReachedErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StorageCapacityReachedErrorDetails::with(field: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StorageCapacityReachedErrorDetails())->withField(...)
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
    public static function with(string $field): self
    {
        $self = new self;

        $self['field'] = $field;

        return $self;
    }

    /**
     * @param 'storage_capacity_reached' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * The request field at fault.
     */
    public function withField(string $field): self
    {
        $self = clone $this;
        $self['field'] = $field;

        return $self;
    }
}
