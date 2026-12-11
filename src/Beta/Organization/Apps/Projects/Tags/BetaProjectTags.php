<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\Projects\Tags;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A project's tags.
 *
 * @phpstan-type BetaProjectTagsShape = array{
 *   claudeProjectID: string, tags: array<string,string>, type: 'project_tags'
 * }
 */
final class BetaProjectTags implements BaseModel
{
    /** @use SdkModel<BetaProjectTagsShape> */
    use SdkModel;

    /**
     * Object type. Always `project_tags`.
     *
     * @var 'project_tags' $type
     */
    #[Required(type: new ConstantOf('project_tags'))]
    public string $type = 'project_tags';

    /**
     * The project's ID. Treat it as an opaque string.
     */
    #[Required('claude_project_id')]
    public string $claudeProjectID;

    /**
     * The project's tags. Each name is a tag key's `key`, and each value is the project's value for that key. Archived keys are included. A key with no value is absent, and the object is empty when the project has no tags.
     *
     * @var array<string,string> $tags
     */
    #[Required(map: 'string')]
    public array $tags;

    /**
     * `new BetaProjectTags()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaProjectTags::with(claudeProjectID: ..., tags: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaProjectTags())->withClaudeProjectID(...)->withTags(...)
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
     * @param array<string,string> $tags
     */
    public static function with(string $claudeProjectID, array $tags): self
    {
        $self = new self;

        $self['claudeProjectID'] = $claudeProjectID;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * The project's ID. Treat it as an opaque string.
     */
    public function withClaudeProjectID(string $claudeProjectID): self
    {
        $self = clone $this;
        $self['claudeProjectID'] = $claudeProjectID;

        return $self;
    }

    /**
     * The project's tags. Each name is a tag key's `key`, and each value is the project's value for that key. Archived keys are included. A key with no value is absent, and the object is empty when the project has no tags.
     *
     * @param array<string,string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * Object type. Always `project_tags`.
     *
     * @param 'project_tags' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
