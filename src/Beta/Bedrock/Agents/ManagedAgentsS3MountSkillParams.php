<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An S3 folder that contains skills. It is mounted read-only at `mount_path` each time the session's sandbox starts. S3 folders and files must be turned on for your account (ask your AWS contact), or any request that names this entry fails with a 400 error. The session's `environment_id` must name an AgentCore Runtime on platform version V2, or an endpoint of one, and that runtime's image must be able to mount S3 folders (the Claude Managed Agents for Amazon Bedrock guide shows how to build one). Otherwise the create-session request fails with a 400 error, or every start of the sandbox fails with `s3_mount_error`. The session's agent must have the `read` tool enabled. The runtime's execution role must be able to list and read the folder. That role is not the one in `execution_identity`.
 *
 * @phpstan-type ManagedAgentsS3MountSkillParamsShape = array{
 *   mountPath: string, region: string, s3URI: string, type: 's3_mount'
 * }
 */
final class ManagedAgentsS3MountSkillParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsS3MountSkillParamsShape> */
    use SdkModel;

    /** @var 's3_mount' $type */
    #[Required(type: new ConstantOf('s3_mount'))]
    public string $type = 's3_mount';

    /**
     * Where the folder is mounted in the sandbox: a path under `/mnt/` of letters, digits, `.`, `_`, `-` and `/`, with no empty, "." or ".." segment and no trailing `/`. Up to 1024 characters, and up to 255 characters in each segment. A segment is the text between two `/`, or the text after the last `/`. Not `/mnt/workspace`, `/mnt/memory`, or anything under either.
     */
    #[Required('mount_path')]
    public string $mountPath;

    /**
     * AWS Region of the bucket, such as `us-east-1`.
     */
    #[Required]
    public string $region;

    /**
     * The S3 folder, as `s3://bucket/folder/` with one or more folder names. Up to 1024 characters, with any `{session_id}` filled in. The bucket must be a general purpose bucket. Use the bucket's name, not an access point alias. A folder name can be the template variable `{session_id}`. Send those characters as written: the service replaces them with each session's own ID when that session is created.
     */
    #[Required('s3_uri')]
    public string $s3URI;

    /**
     * `new ManagedAgentsS3MountSkillParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsS3MountSkillParams::with(mountPath: ..., region: ..., s3URI: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsS3MountSkillParams())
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
     * Where the folder is mounted in the sandbox: a path under `/mnt/` of letters, digits, `.`, `_`, `-` and `/`, with no empty, "." or ".." segment and no trailing `/`. Up to 1024 characters, and up to 255 characters in each segment. A segment is the text between two `/`, or the text after the last `/`. Not `/mnt/workspace`, `/mnt/memory`, or anything under either.
     */
    public function withMountPath(string $mountPath): self
    {
        $self = clone $this;
        $self['mountPath'] = $mountPath;

        return $self;
    }

    /**
     * AWS Region of the bucket, such as `us-east-1`.
     */
    public function withRegion(string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * The S3 folder, as `s3://bucket/folder/` with one or more folder names. Up to 1024 characters, with any `{session_id}` filled in. The bucket must be a general purpose bucket. Use the bucket's name, not an access point alias. A folder name can be the template variable `{session_id}`. Send those characters as written: the service replaces them with each session's own ID when that session is created.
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
