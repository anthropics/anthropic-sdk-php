<?php

declare(strict_types=1);

namespace Anthropic\Beta\Skills;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaDeletedSkillShape = array{
 *   id: string, skillID: string, type: 'skill_deleted'
 * }
 */
final class BetaDeletedSkill implements BaseModel
{
    /** @use SdkModel<BetaDeletedSkillShape> */
    use SdkModel;

    /**
     * Deleted object type.
     *
     * For Skills, this is always `"skill_deleted"`.
     *
     * @var 'skill_deleted' $type
     */
    #[Required(type: new ConstantOf('skill_deleted'))]
    public string $type = 'skill_deleted';

    /**
     * @deprecated Use `skill_id` instead; `id` always has the same value.
     *
     * Unique identifier for the skill.
     *
     * The format and length of IDs may change over time.
     */
    #[Required]
    public string $id;

    /**
     * ID of the deleted Skill.
     */
    #[Required('skill_id')]
    public string $skillID;

    /**
     * `new BetaDeletedSkill()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaDeletedSkill::with(id: ..., skillID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaDeletedSkill())->withID(...)->withSkillID(...)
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
    public static function with(string $id, string $skillID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['skillID'] = $skillID;

        return $self;
    }

    /**
     * Unique identifier for the skill.
     *
     * The format and length of IDs may change over time.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * ID of the deleted Skill.
     */
    public function withSkillID(string $skillID): self
    {
        $self = clone $this;
        $self['skillID'] = $skillID;

        return $self;
    }

    /**
     * Deleted object type.
     *
     * For Skills, this is always `"skill_deleted"`.
     *
     * @param 'skill_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
