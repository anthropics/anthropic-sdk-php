<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An S3 folder that contains skills, as returned in API responses.
 *
 * @phpstan-type ManagedAgentsS3MountSkillShape = array{
 *   mountPath: string, region: string, s3URI: string, type: 's3_mount'
 * }
 */
final class ManagedAgentsS3MountSkill implements BaseModel
{
    /** @use SdkModel<ManagedAgentsS3MountSkillShape> */
    use SdkModel;

    /** @var 's3_mount' $type */
    #[Required(type: new ConstantOf('s3_mount'))]
    public string $type = 's3_mount';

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
     * The S3 folder, with exactly one trailing `/`. `{session_id}` is returned as written.
     */
    #[Required('s3_uri')]
    public string $s3URI;

    /**
     * `new ManagedAgentsS3MountSkill()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsS3MountSkill::with(mountPath: ..., region: ..., s3URI: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsS3MountSkill())
     *   ->withMountPath(...)
     *   ->withRegion(...)
     *   ->withS3URI(...)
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
        string $mountPath,
        string $region,
        string $s3URI,
    ): self {
        $self = new self;

        $self['mountPath'] = $mountPath;
        $self['region'] = $region;
        $self['s3URI'] = $s3URI;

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
     * The S3 folder, with exactly one trailing `/`. `{session_id}` is returned as written.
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
}
