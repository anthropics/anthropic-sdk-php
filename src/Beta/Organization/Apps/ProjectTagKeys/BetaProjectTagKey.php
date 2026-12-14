<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One tag key the organization defined in claude.ai.
 *
 * @phpstan-type BetaProjectTagKeyShape = array{
 *   id: string,
 *   allowAnyValue: bool,
 *   allowOnChatsAndSessions: bool,
 *   archivedAt: \DateTimeInterface|null,
 *   createdAt: \DateTimeInterface,
 *   key: string,
 *   type: 'project_tag_key',
 * }
 */
final class BetaProjectTagKey implements BaseModel
{
    /** @use SdkModel<BetaProjectTagKeyShape> */
    use SdkModel;

    /**
     * Object type. Always `project_tag_key`.
     *
     * @var 'project_tag_key' $type
     */
    #[Required(type: new ConstantOf('project_tag_key'))]
    public string $type = 'project_tag_key';

    /**
     * ID of the tag key (prefixed `tkey_`).
     */
    #[Required]
    public string $id;

    /**
     * Whether a project can be given a value that is not on the key's list. If `true`, it can be given any valid value except the key's archived listed values. If `false`, it can be given only the key's active listed values.
     */
    #[Required('allow_any_value')]
    public bool $allowAnyValue;

    /**
     * Whether the tag key is also allowed on chats and sessions. Always `false` while the key is archived.
     */
    #[Required('allow_on_chats_and_sessions')]
    public bool $allowOnChatsAndSessions;

    /**
     * RFC 3339 datetime at which the tag key was archived, or `null` while it is active.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * RFC 3339 datetime at which the tag key was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The key's name, as it appears in a project's `tags`.
     */
    #[Required]
    public string $key;

    /**
     * `new BetaProjectTagKey()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaProjectTagKey::with(
     *   id: ...,
     *   allowAnyValue: ...,
     *   allowOnChatsAndSessions: ...,
     *   archivedAt: ...,
     *   createdAt: ...,
     *   key: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaProjectTagKey())
     *   ->withID(...)
     *   ->withAllowAnyValue(...)
     *   ->withAllowOnChatsAndSessions(...)
     *   ->withArchivedAt(...)
     *   ->withCreatedAt(...)
     *   ->withKey(...)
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
        bool $allowAnyValue,
        bool $allowOnChatsAndSessions,
        ?\DateTimeInterface $archivedAt,
        \DateTimeInterface $createdAt,
        string $key,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['allowAnyValue'] = $allowAnyValue;
        $self['allowOnChatsAndSessions'] = $allowOnChatsAndSessions;
        $self['archivedAt'] = $archivedAt;
        $self['createdAt'] = $createdAt;
        $self['key'] = $key;

        return $self;
    }

    /**
     * ID of the tag key (prefixed `tkey_`).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Whether a project can be given a value that is not on the key's list. If `true`, it can be given any valid value except the key's archived listed values. If `false`, it can be given only the key's active listed values.
     */
    public function withAllowAnyValue(bool $allowAnyValue): self
    {
        $self = clone $this;
        $self['allowAnyValue'] = $allowAnyValue;

        return $self;
    }

    /**
     * Whether the tag key is also allowed on chats and sessions. Always `false` while the key is archived.
     */
    public function withAllowOnChatsAndSessions(
        bool $allowOnChatsAndSessions
    ): self {
        $self = clone $this;
        $self['allowOnChatsAndSessions'] = $allowOnChatsAndSessions;

        return $self;
    }

    /**
     * RFC 3339 datetime at which the tag key was archived, or `null` while it is active.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * RFC 3339 datetime at which the tag key was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The key's name, as it appears in a project's `tags`.
     */
    public function withKey(string $key): self
    {
        $self = clone $this;
        $self['key'] = $key;

        return $self;
    }

    /**
     * Object type. Always `project_tag_key`.
     *
     * @param 'project_tag_key' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
