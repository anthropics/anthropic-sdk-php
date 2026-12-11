<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Analytics\Usage\UsageListParams;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ListOf;

/**
 * Filters by the tags of the claude.ai Project the usage ran in, such as `tags[claude_project][cost_code][]=CC4410`. Values for one key combine with OR, and different keys combine with AND. An empty value matches usage with no value for that key. A request may hold at most 20 values across all keys. A filter's keys and values are part of the URL, so they can appear in request logs. For a parent organization's API key, or where the organization can't use Project tags, a request with this filter gets a 400.
 *
 * @phpstan-type TagsShape = array{claudeProject?: array<string,list<string>>|null}
 */
final class Tags implements BaseModel
{
    /** @use SdkModel<TagsShape> */
    use SdkModel;

    /** @var array<string,list<string>>|null $claudeProject */
    #[Optional('claude_project', map: new ListOf('string'))]
    public ?array $claudeProject;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param array<string,list<string>>|null $claudeProject
     */
    public static function with(?array $claudeProject = null): self
    {
        $self = new self;

        null !== $claudeProject && $self['claudeProject'] = $claudeProject;

        return $self;
    }

    /**
     * @param array<string,list<string>> $claudeProject
     */
    public function withClaudeProject(array $claudeProject): self
    {
        $self = clone $this;
        $self['claudeProject'] = $claudeProject;

        return $self;
    }
}
