<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3MountResourceParams\MountAs;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An S3 folder to mount into the session's sandbox. It is mounted each time the sandbox starts. S3 folders and files must be turned on for your account (ask your AWS contact), or the create-session request fails with a 400 error. The session's `environment_id` must name an AgentCore Runtime on platform version V2, or an endpoint of one, and that runtime's image must be able to mount S3 folders (the Claude Managed Agents for Amazon Bedrock guide shows how to build one). Otherwise the create-session request fails with a 400 error, or every start of the sandbox fails with `s3_mount_error`. The session's agent must have the `read` tool enabled.
 *
 * @phpstan-type ManagedAgentsS3MountResourceParamsShape = array{
 *   mountAs: MountAs|value-of<MountAs>,
 *   mountPath: string,
 *   region: string,
 *   s3URI: string,
 *   type: 's3_mount',
 *   description?: string|null,
 *   instructions?: string|null,
 *   isOutput?: bool|null,
 * }
 */
final class ManagedAgentsS3MountResourceParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsS3MountResourceParamsShape> */
    use SdkModel;

    /** @var 's3_mount' $type */
    #[Required(type: new ConstantOf('s3_mount'))]
    public string $type = 's3_mount';

    /**
     * The mode the folder is mounted in each time the sandbox starts. Required, so no folder starts writable unless you ask for it. In a `read_write` folder a tool can create, replace and delete files, but cannot append to or rename them. A save that appends, renames or changes a file in place fails and can leave the file empty, so a tool should build the file elsewhere and copy it in.
     *
     * This is only the starting mode. Code in the sandbox may be able to mount the folder again in the other mode, and can call S3 directly as the execution role of the sandbox that `environment_id` names. That role is not the one in `execution_identity`. To keep a folder read-only, give the sandbox's execution role no write access to it.
     *
     * In either mode, the sandbox's execution role must be able to list and read the folder. A folder that it can write but not read can mount while it is empty, and then fail at every start with `s3_access_denied_error` once it holds a file.
     *
     * @var value-of<MountAs> $mountAs
     */
    #[Required('mount_as', enum: MountAs::class)]
    public string $mountAs;

    /**
     * Where the folder is mounted in the sandbox: a path under `/mnt/` of letters, digits, `.`, `_`, `-` and `/`, with no empty, "." or ".." segment and no trailing `/`. Up to 1024 characters, and up to 255 characters in each segment. A segment is the text between two `/`, or the text after the last `/`. Not `/mnt/workspace` or anything under it.
     */
    #[Required('mount_path')]
    public string $mountPath;

    /**
     * AWS Region of the bucket, such as `us-east-1`.
     */
    #[Required]
    public string $region;

    /**
     * The S3 folder, as `s3://bucket/folder/` with one or more folder names. Up to 1024 characters, with any `{session_id}` filled in. The bucket must be a general purpose bucket. Use the bucket's name, not an access point alias. A folder name can be the template variable `{session_id}`. Send those characters as written: the service replaces them with the session's ID when the session is created.
     */
    #[Required('s3_uri')]
    public string $s3URI;

    /**
     * What the folder holds. Given to the model as context. Up to 1024 characters.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * How the agent should use the folder. Given to the model as context. Up to 4096 characters.
     */
    #[Optional(nullable: true)]
    public ?string $instructions;

    /**
     * Whether the agent writes finished work here. If true, the model is told to put finished work there. Defaults to false, which null also selects. Needs `mount_as` to be `read_write`.
     */
    #[Optional('is_output', nullable: true)]
    public ?bool $isOutput;

    /**
     * `new ManagedAgentsS3MountResourceParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsS3MountResourceParams::with(
     *   mountAs: ...,
     *   mountPath: ...,
     *   region: ...,
     *   s3URI: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsS3MountResourceParams())
     *   ->withMountAs(...)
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
     *
     * @param MountAs|value-of<MountAs> $mountAs
     */
    public static function with(
        MountAs|string $mountAs,
        string $mountPath,
        string $region,
        string $s3URI,
        ?string $description = null,
        ?string $instructions = null,
        ?bool $isOutput = null,
    ): self {
        $self = new self;

        $self['mountAs'] = $mountAs;
        $self['mountPath'] = $mountPath;
        $self['region'] = $region;
        $self['s3URI'] = $s3URI;

        null !== $description && $self['description'] = $description;
        null !== $instructions && $self['instructions'] = $instructions;
        null !== $isOutput && $self['isOutput'] = $isOutput;

        return $self;
    }

    /**
     * The mode the folder is mounted in each time the sandbox starts. Required, so no folder starts writable unless you ask for it. In a `read_write` folder a tool can create, replace and delete files, but cannot append to or rename them. A save that appends, renames or changes a file in place fails and can leave the file empty, so a tool should build the file elsewhere and copy it in.
     *
     * This is only the starting mode. Code in the sandbox may be able to mount the folder again in the other mode, and can call S3 directly as the execution role of the sandbox that `environment_id` names. That role is not the one in `execution_identity`. To keep a folder read-only, give the sandbox's execution role no write access to it.
     *
     * In either mode, the sandbox's execution role must be able to list and read the folder. A folder that it can write but not read can mount while it is empty, and then fail at every start with `s3_access_denied_error` once it holds a file.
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
     * Where the folder is mounted in the sandbox: a path under `/mnt/` of letters, digits, `.`, `_`, `-` and `/`, with no empty, "." or ".." segment and no trailing `/`. Up to 1024 characters, and up to 255 characters in each segment. A segment is the text between two `/`, or the text after the last `/`. Not `/mnt/workspace` or anything under it.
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
     * The S3 folder, as `s3://bucket/folder/` with one or more folder names. Up to 1024 characters, with any `{session_id}` filled in. The bucket must be a general purpose bucket. Use the bucket's name, not an access point alias. A folder name can be the template variable `{session_id}`. Send those characters as written: the service replaces them with the session's ID when the session is created.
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
     * What the folder holds. Given to the model as context. Up to 1024 characters.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * How the agent should use the folder. Given to the model as context. Up to 4096 characters.
     */
    public function withInstructions(?string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * Whether the agent writes finished work here. If true, the model is told to put finished work there. Defaults to false, which null also selects. Needs `mount_as` to be `read_write`.
     */
    public function withIsOutput(?bool $isOutput): self
    {
        $self = clone $this;
        $self['isOutput'] = $isOutput;

        return $self;
    }
}
