<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3MountResource\MountAs;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An S3 folder mounted into the session's sandbox.
 *
 * @phpstan-type ManagedAgentsS3MountResourceShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   description: string|null,
 *   instructions: string|null,
 *   isOutput: bool,
 *   mountAs: MountAs|value-of<MountAs>,
 *   mountPath: string,
 *   region: string,
 *   s3URI: string,
 *   type: 's3_mount',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class ManagedAgentsS3MountResource implements BaseModel
{
    /** @use SdkModel<ManagedAgentsS3MountResourceShape> */
    use SdkModel;

    /** @var 's3_mount' $type */
    #[Required(type: new ConstantOf('s3_mount'))]
    public string $type = 's3_mount';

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
     * What the folder holds. Null if unset.
     */
    #[Required]
    public ?string $description;

    /**
     * How the agent should use the folder. Null if unset.
     */
    #[Required]
    public ?string $instructions;

    /**
     * Whether the agent writes finished work here.
     */
    #[Required('is_output')]
    public bool $isOutput;

    /**
     * The mode the folder is mounted in each time the sandbox starts, as set when the session was created. It does not report the folder's current mode.
     *
     * @var value-of<MountAs> $mountAs
     */
    #[Required('mount_as', enum: MountAs::class)]
    public string $mountAs;

    /**
     * Where the folder is mounted in the sandbox.
     */
    #[Required('mount_path')]
    public string $mountPath;

    /**
     * AWS Region of the bucket.
     */
    #[Required]
    public string $region;

    /**
     * The S3 folder, with `{session_id}` filled in and exactly one trailing `/`.
     */
    #[Required('s3_uri')]
    public string $s3URI;

    /**
     * When the resource was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new ManagedAgentsS3MountResource()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsS3MountResource::with(
     *   id: ...,
     *   createdAt: ...,
     *   description: ...,
     *   instructions: ...,
     *   isOutput: ...,
     *   mountAs: ...,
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
     * (new ManagedAgentsS3MountResource())
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withDescription(...)
     *   ->withInstructions(...)
     *   ->withIsOutput(...)
     *   ->withMountAs(...)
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
     *
     * @param MountAs|value-of<MountAs> $mountAs
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        ?string $description,
        ?string $instructions,
        bool $isOutput,
        MountAs|string $mountAs,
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
        $self['isOutput'] = $isOutput;
        $self['mountAs'] = $mountAs;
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
     * What the folder holds. Null if unset.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * How the agent should use the folder. Null if unset.
     */
    public function withInstructions(?string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * Whether the agent writes finished work here.
     */
    public function withIsOutput(bool $isOutput): self
    {
        $self = clone $this;
        $self['isOutput'] = $isOutput;

        return $self;
    }

    /**
     * The mode the folder is mounted in each time the sandbox starts, as set when the session was created. It does not report the folder's current mode.
     *
     * @param MountAs|value-of<MountAs> $mountAs
     */
    public function withMountAs(MountAs|string $mountAs): self
    {
        $self = clone $this;
        $self['mountAs'] = $mountAs;

        return $self;
    }

    /**
     * Where the folder is mounted in the sandbox.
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
     * The S3 folder, with `{session_id}` filled in and exactly one trailing `/`.
     */
    public function withS3URI(string $s3URI): self
    {
        $self = clone $this;
        $self['s3URI'] = $s3URI;

        return $self;
    }

    /**
     * @param 's3_mount' $type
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
