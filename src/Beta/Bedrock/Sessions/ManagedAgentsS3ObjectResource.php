<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One S3 object copied into the session's sandbox.
 *
 * @phpstan-type ManagedAgentsS3ObjectResourceShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   description: string|null,
 *   instructions: string|null,
 *   mountPath: string,
 *   region: string,
 *   s3URI: string,
 *   type: 's3_object',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class ManagedAgentsS3ObjectResource implements BaseModel
{
    /** @use SdkModel<ManagedAgentsS3ObjectResourceShape> */
    use SdkModel;

    /** @var 's3_object' $type */
    #[Required(type: new ConstantOf('s3_object'))]
    public string $type = 's3_object';

    /**
     * Unique identifier of the resource.
     */
    #[Required]
    public string $id;

    /**
     * When the resource was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * What the file holds. Null if unset.
     */
    #[Required]
    public ?string $description;

    /**
     * How the agent should use the file. Null if unset.
     */
    #[Required]
    public ?string $instructions;

    /**
     * Full path of the copied file in the sandbox.
     */
    #[Required('mount_path')]
    public string $mountPath;

    /**
     * AWS Region of the bucket.
     */
    #[Required]
    public string $region;

    /**
     * The S3 object, with `{session_id}` filled in.
     */
    #[Required('s3_uri')]
    public string $s3URI;

    /**
     * When the resource was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new ManagedAgentsS3ObjectResource()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsS3ObjectResource::with(
     *   id: ...,
     *   createdAt: ...,
     *   description: ...,
     *   instructions: ...,
     *   mountPath: ...,
     *   region: ...,
     *   s3URI: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsS3ObjectResource())
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withDescription(...)
     *   ->withInstructions(...)
     *   ->withMountPath(...)
     *   ->withRegion(...)
     *   ->withS3URI(...)
     *   ->withUpdatedAt(...)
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
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        ?string $description,
        ?string $instructions,
        string $mountPath,
        string $region,
        string $s3URI,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['description'] = $description;
        $self['instructions'] = $instructions;
        $self['mountPath'] = $mountPath;
        $self['region'] = $region;
        $self['s3URI'] = $s3URI;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Unique identifier of the resource.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the resource was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * What the file holds. Null if unset.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * How the agent should use the file. Null if unset.
     */
    public function withInstructions(?string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * Full path of the copied file in the sandbox.
     */
    public function withMountPath(string $mountPath): self
    {
        $self = clone $this;
        $self['mountPath'] = $mountPath;

        return $self;
    }

    /**
     * AWS Region of the bucket.
     */
    public function withRegion(string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * The S3 object, with `{session_id}` filled in.
     */
    public function withS3URI(string $s3URI): self
    {
        $self = clone $this;
        $self['s3URI'] = $s3URI;

        return $self;
    }

    /**
     * @param 's3_object' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When the resource was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
