<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ExternalStorage;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type DeletedExternalStorageShape = array{
 *   id: string, externalStorageID: string, type: 'external_storage_deleted'
 * }
 */
final class DeletedExternalStorage implements BaseModel
{
    /** @use SdkModel<DeletedExternalStorageShape> */
    use SdkModel;

    /** @var 'external_storage_deleted' $type */
    #[Required(type: new ConstantOf('external_storage_deleted'))]
    public string $type = 'external_storage_deleted';

    /**
     * @deprecated Use `external_storage_id` instead; `id` always has the same value.
     *
     * The External Storage ID, which starts with `estrg_`. Through Claude Platform on AWS, storage whose `provider_config.type` is `aws` has its bucket ARN as its ID instead: `arn:<partition>:s3:::<bucket_name>`, where `<partition>` is the partition of the bucket's region.
     */
    #[Required]
    public string $id;

    /**
     * The External Storage ID, which starts with `estrg_`. Through Claude Platform on AWS, storage whose `provider_config.type` is `aws` has its bucket ARN as its ID instead: `arn:<partition>:s3:::<bucket_name>`, where `<partition>` is the partition of the bucket's region.
     */
    #[Required('external_storage_id')]
    public string $externalStorageID;

    /**
     * `new DeletedExternalStorage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeletedExternalStorage::with(id: ..., externalStorageID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeletedExternalStorage())->withID(...)->withExternalStorageID(...)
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
    public static function with(string $id, string $externalStorageID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['externalStorageID'] = $externalStorageID;

        return $self;
    }

    /**
     * The External Storage ID, which starts with `estrg_`. Through Claude Platform on AWS, storage whose `provider_config.type` is `aws` has its bucket ARN as its ID instead: `arn:<partition>:s3:::<bucket_name>`, where `<partition>` is the partition of the bucket's region.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The External Storage ID, which starts with `estrg_`. Through Claude Platform on AWS, storage whose `provider_config.type` is `aws` has its bucket ARN as its ID instead: `arn:<partition>:s3:::<bucket_name>`, where `<partition>` is the partition of the bucket's region.
     */
    public function withExternalStorageID(string $externalStorageID): self
    {
        $self = clone $this;
        $self['externalStorageID'] = $externalStorageID;

        return $self;
    }

    /**
     * @param 'external_storage_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
