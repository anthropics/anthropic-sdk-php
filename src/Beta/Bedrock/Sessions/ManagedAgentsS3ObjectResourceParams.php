<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One S3 object to copy into the session's sandbox. It is copied when the sandbox first starts, and again at a later start only if the copy is gone. To keep a changed file, have the agent save it in an `s3_mount` folder mounted `read_write`. An object can be up to 100 MB, and the objects of one session up to 250 MB in all, where 1 MB is 1,000,000 bytes. S3 folders and files must be turned on for your account (ask your AWS contact), or the create-session request fails with a 400 error. The session's `environment_id` must name an AgentCore Runtime on platform version V2, or an endpoint of one, and that runtime's image must be able to mount S3 folders (the Claude Managed Agents for Amazon Bedrock guide shows how to build one). Otherwise the create-session request fails with a 400 error, or every start of the sandbox fails with `s3_copy_error`. The session's agent must have the `read` tool enabled. The runtime's execution role must be able to read the object. That role is not the one in `execution_identity`.
 *
 * @phpstan-type ManagedAgentsS3ObjectResourceParamsShape = array{
 *   mountPath: string,
 *   region: string,
 *   s3URI: string,
 *   type: 's3_object',
 *   description?: string|null,
 *   instructions?: string|null,
 * }
 */
final class ManagedAgentsS3ObjectResourceParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsS3ObjectResourceParamsShape> */
    use SdkModel;

    /** @var 's3_object' $type */
    #[Required(type: new ConstantOf('s3_object'))]
    public string $type = 's3_object';

    /**
     * Full path of the copied file, its name included: a path under `/mnt/` of letters, digits, `.`, `_`, `-` and `/`, with no empty, "." or ".." segment and no trailing `/`. Up to 1024 characters, and up to 255 characters in each segment. A segment is the text between two `/`, or the text after the last `/`. Not `/mnt/workspace` itself; a path under it is accepted. The copy fails with `s3_copy_error` if the session's tools cannot write there, so use a path they can write to, such as one under `/mnt/workspace`. It fails with `mount_path_conflict_error` if the path is on storage shared between sessions.
     */
    #[Required('mount_path')]
    public string $mountPath;

    /**
     * AWS Region of the bucket, such as `us-east-1`.
     */
    #[Required]
    public string $region;

    /**
     * The S3 object, as `s3://bucket/name` or `s3://bucket/folder/name`, with no trailing `/`. Up to 1024 bytes in total, with any `{session_id}` filled in, and up to 255 bytes in each name after the bucket. The bucket must be a general purpose bucket. Use the bucket's name, not an access point alias.
     *
     * Each folder name must begin with an ASCII letter or digit and hold only ASCII letters, digits, `.`, `_` and `-`.
     *
     * The object's own name can hold spaces and letters of any script, as in `Q3 report.xlsx`. It cannot hold a control character, a double quote, a backtick, a backslash, braces, square or angle brackets, or any of `#`, `$`, `%`, `*`, `?`, `^`, `|` and `~`. It cannot begin with `-`, begin or end with a space, or be `.` or `..`. Some invisible or unassigned characters also fail with a 400 error. Write the name as S3 stores it: a space stays a space, not `%20`.
     *
     * If the service does not support spaces or other such characters in the object's name, the request fails with a 400 error, and a retry does not help. Copy the object to a name that begins with an ASCII letter or digit and holds only ASCII letters, digits, `.`, `_` and `-`, and send that name.
     *
     * Any name after the bucket can be exactly the template variable `{session_id}`, with no other text in that name. Send those characters as written: the service replaces them with the session's ID when the session is created.
     */
    #[Required('s3_uri')]
    public string $s3URI;

    /**
     * What the file holds. Given to the model as context. Up to 1024 characters.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * How the agent should use the file. Given to the model as context. Up to 4096 characters.
     */
    #[Optional(nullable: true)]
    public ?string $instructions;

    /**
     * `new ManagedAgentsS3ObjectResourceParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsS3ObjectResourceParams::with(
     *   mountPath: ...,
     *   region: ...,
     *   s3URI: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsS3ObjectResourceParams())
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
        ?string $description = null,
        ?string $instructions = null,
    ): self {
        $self = new self;

        $self['mountPath'] = $mountPath;
        $self['region'] = $region;
        $self['s3URI'] = $s3URI;

        null !== $description && $self['description'] = $description;
        null !== $instructions && $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * Full path of the copied file, its name included: a path under `/mnt/` of letters, digits, `.`, `_`, `-` and `/`, with no empty, "." or ".." segment and no trailing `/`. Up to 1024 characters, and up to 255 characters in each segment. A segment is the text between two `/`, or the text after the last `/`. Not `/mnt/workspace` itself; a path under it is accepted. The copy fails with `s3_copy_error` if the session's tools cannot write there, so use a path they can write to, such as one under `/mnt/workspace`. It fails with `mount_path_conflict_error` if the path is on storage shared between sessions.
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
     * The S3 object, as `s3://bucket/name` or `s3://bucket/folder/name`, with no trailing `/`. Up to 1024 bytes in total, with any `{session_id}` filled in, and up to 255 bytes in each name after the bucket. The bucket must be a general purpose bucket. Use the bucket's name, not an access point alias.
     *
     * Each folder name must begin with an ASCII letter or digit and hold only ASCII letters, digits, `.`, `_` and `-`.
     *
     * The object's own name can hold spaces and letters of any script, as in `Q3 report.xlsx`. It cannot hold a control character, a double quote, a backtick, a backslash, braces, square or angle brackets, or any of `#`, `$`, `%`, `*`, `?`, `^`, `|` and `~`. It cannot begin with `-`, begin or end with a space, or be `.` or `..`. Some invisible or unassigned characters also fail with a 400 error. Write the name as S3 stores it: a space stays a space, not `%20`.
     *
     * If the service does not support spaces or other such characters in the object's name, the request fails with a 400 error, and a retry does not help. Copy the object to a name that begins with an ASCII letter or digit and holds only ASCII letters, digits, `.`, `_` and `-`, and send that name.
     *
     * Any name after the bucket can be exactly the template variable `{session_id}`, with no other text in that name. Send those characters as written: the service replaces them with the session's ID when the session is created.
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
     * What the file holds. Given to the model as context. Up to 1024 characters.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * How the agent should use the file. Given to the model as context. Up to 4096 characters.
     */
    public function withInstructions(?string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }
}
