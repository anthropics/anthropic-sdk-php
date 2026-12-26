<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Beta\MemoryStores\MemoryVersions\ManagedAgentsMemoryVersionOperation;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One entry in a memory's history on Amazon Bedrock, recording a single change and who made it.
 *
 * Every change to a memory adds one version, whether it came through the API or through a memory tool. Retrieving a redacted version succeeds, with `content`, `path`, `content_size_bytes`, and `content_sha256` set to `null`. Check `redacted_at` to find out whether a version was redacted.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockMemoryActorShape from \Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BetaManagedAgentsBedrockMemoryActor
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type BetaManagedAgentsBedrockMemoryActorVariants from \Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BetaManagedAgentsBedrockMemoryActor
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type BetaManagedAgentsBedrockMemoryVersionShape = array{
 *   id: string,
 *   content: string|null,
 *   contentSha256: string|null,
 *   contentSizeBytes: int|null,
 *   createdAt: \DateTimeInterface,
 *   createdBy: BetaManagedAgentsBedrockMemoryActorShape,
 *   memoryID: string,
 *   memoryStoreID: string,
 *   operation: ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation>,
 *   path: string|null,
 *   redactedAt: \DateTimeInterface|null,
 *   redactedBy: ManagedAgentsCallerIdentityShape|null,
 *   type: 'memory_version',
 * }
 */
final class BetaManagedAgentsBedrockMemoryVersion implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockMemoryVersionShape> */
    use SdkModel;

    /** @var 'memory_version' $type */
    #[Required(type: new ConstantOf('memory_version'))]
    public string $type = 'memory_version';

    /**
     * Unique identifier for this version (a `memver_...` value).
     */
    #[Required]
    public string $id;

    /**
     * The memory's UTF-8 text content as of this version. `null` when `view=basic`, when `operation` is `deleted`, or when redacted.
     */
    #[Required]
    public ?string $content;

    /**
     * Lowercase hex SHA-256 digest of `content` as of this version (64 characters). `null` when `operation` is `deleted` or when redacted.
     */
    #[Required('content_sha256')]
    public ?string $contentSha256;

    /**
     * Size of `content` in bytes as of this version. `null` when `operation` is `deleted` or when redacted.
     */
    #[Required('content_size_bytes')]
    public ?int $contentSizeBytes;

    /**
     * When this version was written.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Who made this change to the memory. Redacting the version doesn't change this field.
     *
     * @var BetaManagedAgentsBedrockMemoryActorVariants $createdBy
     */
    #[Required('created_by', union: BetaManagedAgentsBedrockMemoryActor::class)]
    public BetaManagedAgentsBedrockSessionActor|ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor $createdBy;

    /**
     * The ID of the memory that this version belongs to (`mem_...`). It stays valid as a filter after the memory is deleted.
     */
    #[Required('memory_id')]
    public string $memoryID;

    /**
     * ID of the memory store this version belongs to (a `memstore_...` value).
     */
    #[Required('memory_store_id')]
    public string $memoryStoreID;

    /**
     * The kind of change this version records: `created`, `modified`, or `deleted`.
     *
     * @var value-of<ManagedAgentsMemoryVersionOperation> $operation
     */
    #[Required(enum: ManagedAgentsMemoryVersionOperation::class)]
    public string $operation;

    /**
     * The memory's path at the time of this write. `null` when redacted.
     */
    #[Required]
    public ?string $path;

    /**
     * When the version was redacted, or `null` if it hasn't been.
     */
    #[Required('redacted_at')]
    public ?\DateTimeInterface $redactedAt;

    /**
     * The caller that redacted this version, or `null` if it has not been redacted. Never a session: no memory tool redacts.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $redactedBy
     */
    #[Required('redacted_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $redactedBy;

    /**
     * `new BetaManagedAgentsBedrockMemoryVersion()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockMemoryVersion::with(
     *   id: ...,
     *   content: ...,
     *   contentSha256: ...,
     *   contentSizeBytes: ...,
     *   createdAt: ...,
     *   createdBy: ...,
     *   memoryID: ...,
     *   memoryStoreID: ...,
     *   operation: ...,
     *   path: ...,
     *   redactedAt: ...,
     *   redactedBy: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockMemoryVersion())
     *   ->withID(...)
     *   ->withContent(...)
     *   ->withContentSha256(...)
     *   ->withContentSizeBytes(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedBy(...)
     *   ->withMemoryID(...)
     *   ->withMemoryStoreID(...)
     *   ->withOperation(...)
     *   ->withPath(...)
     *   ->withRedactedAt(...)
     *   ->withRedactedBy(...)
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
     * @param BetaManagedAgentsBedrockMemoryActorShape $createdBy
     * @param ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation> $operation
     * @param ManagedAgentsCallerIdentityShape|null $redactedBy
     */
    public static function with(
        string $id,
        ?string $content,
        ?string $contentSha256,
        ?int $contentSizeBytes,
        \DateTimeInterface $createdAt,
        BetaManagedAgentsBedrockSessionActor|array|ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor $createdBy,
        string $memoryID,
        string $memoryStoreID,
        ManagedAgentsMemoryVersionOperation|string $operation,
        ?string $path,
        ?\DateTimeInterface $redactedAt,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $redactedBy,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['content'] = $content;
        $self['contentSha256'] = $contentSha256;
        $self['contentSizeBytes'] = $contentSizeBytes;
        $self['createdAt'] = $createdAt;
        $self['createdBy'] = $createdBy;
        $self['memoryID'] = $memoryID;
        $self['memoryStoreID'] = $memoryStoreID;
        $self['operation'] = $operation;
        $self['path'] = $path;
        $self['redactedAt'] = $redactedAt;
        $self['redactedBy'] = $redactedBy;

        return $self;
    }

    /**
     * Unique identifier for this version (a `memver_...` value).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The memory's UTF-8 text content as of this version. `null` when `view=basic`, when `operation` is `deleted`, or when redacted.
     */
    public function withContent(?string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Lowercase hex SHA-256 digest of `content` as of this version (64 characters). `null` when `operation` is `deleted` or when redacted.
     */
    public function withContentSha256(?string $contentSha256): self
    {
        $self = clone $this;
        $self['contentSha256'] = $contentSha256;

        return $self;
    }

    /**
     * Size of `content` in bytes as of this version. `null` when `operation` is `deleted` or when redacted.
     */
    public function withContentSizeBytes(?int $contentSizeBytes): self
    {
        $self = clone $this;
        $self['contentSizeBytes'] = $contentSizeBytes;

        return $self;
    }

    /**
     * When this version was written.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Who made this change to the memory. Redacting the version doesn't change this field.
     *
     * @param BetaManagedAgentsBedrockMemoryActorShape $createdBy
     */
    public function withCreatedBy(
        BetaManagedAgentsBedrockSessionActor|array|ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor $createdBy,
    ): self {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * The ID of the memory that this version belongs to (`mem_...`). It stays valid as a filter after the memory is deleted.
     */
    public function withMemoryID(string $memoryID): self
    {
        $self = clone $this;
        $self['memoryID'] = $memoryID;

        return $self;
    }

    /**
     * ID of the memory store this version belongs to (a `memstore_...` value).
     */
    public function withMemoryStoreID(string $memoryStoreID): self
    {
        $self = clone $this;
        $self['memoryStoreID'] = $memoryStoreID;

        return $self;
    }

    /**
     * The kind of change this version records: `created`, `modified`, or `deleted`.
     *
     * @param ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation> $operation
     */
    public function withOperation(
        ManagedAgentsMemoryVersionOperation|string $operation
    ): self {
        $self = clone $this;
        $self['operation'] = $operation;

        return $self;
    }

    /**
     * The memory's path at the time of this write. `null` when redacted.
     */
    public function withPath(?string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * When the version was redacted, or `null` if it hasn't been.
     */
    public function withRedactedAt(?\DateTimeInterface $redactedAt): self
    {
        $self = clone $this;
        $self['redactedAt'] = $redactedAt;

        return $self;
    }

    /**
     * The caller that redacted this version, or `null` if it has not been redacted. Never a session: no memory tool redacts.
     *
     * @param ManagedAgentsCallerIdentityShape|null $redactedBy
     */
    public function withRedactedBy(
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $redactedBy,
    ): self {
        $self = clone $this;
        $self['redactedBy'] = $redactedBy;

        return $self;
    }

    /**
     * @param 'memory_version' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
