<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One of a tag key's listed values.
 *
 * @phpstan-type BetaProjectTagValueShape = array{
 *   archivedAt: \DateTimeInterface|null,
 *   createdAt: \DateTimeInterface,
 *   projectTagKeyID: string,
 *   type: 'project_tag_value',
 *   value: string,
 * }
 */
final class BetaProjectTagValue implements BaseModel
{
    /** @use SdkModel<BetaProjectTagValueShape> */
    use SdkModel;

    /**
     * Object type. Always `project_tag_value`.
     *
     * @var 'project_tag_value' $type
     */
    #[Required(type: new ConstantOf('project_tag_value'))]
    public string $type = 'project_tag_value';

    /**
     * RFC 3339 datetime at which the value was archived, or `null` while it is active.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * RFC 3339 datetime at which the tag key first had this value, whether it was added to the list or set on a project.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * ID of the tag key the value belongs to (prefixed `tkey_`).
     */
    #[Required('project_tag_key_id')]
    public string $projectTagKeyID;

    /**
     * The value's text. Unique within its tag key and matched exactly, including letter case.
     */
    #[Required]
    public string $value;

    /**
     * `new BetaProjectTagValue()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaProjectTagValue::with(
     *   archivedAt: ...,
     *   createdAt: ...,
     *   projectTagKeyID: ...,
     *   value: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaProjectTagValue())
     *   ->withArchivedAt(...)
     *   ->withCreatedAt(...)
     *   ->withProjectTagKeyID(...)
     *   ->withValue(...)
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
        ?\DateTimeInterface $archivedAt,
        \DateTimeInterface $createdAt,
        string $projectTagKeyID,
        string $value,
    ): self {
        $self = new self;

        $self['archivedAt'] = $archivedAt;
        $self['createdAt'] = $createdAt;
        $self['projectTagKeyID'] = $projectTagKeyID;
        $self['value'] = $value;

        return $self;
    }

    /**
     * RFC 3339 datetime at which the value was archived, or `null` while it is active.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * RFC 3339 datetime at which the tag key first had this value, whether it was added to the list or set on a project.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * ID of the tag key the value belongs to (prefixed `tkey_`).
     */
    public function withProjectTagKeyID(string $projectTagKeyID): self
    {
        $self = clone $this;
        $self['projectTagKeyID'] = $projectTagKeyID;

        return $self;
    }

    /**
     * Object type. Always `project_tag_value`.
     *
     * @param 'project_tag_value' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The value's text. Unique within its tag key and matched exactly, including letter case.
     */
    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
