<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Attributes\Sensitive;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * URL-based MCP server connection as returned in API responses.
 *
 * @phpstan-import-type BetaManagedAgentsMCPSkillsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkills
 * @phpstan-import-type BetaManagedAgentsMCPSkillsVariants from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkills
 *
 * @phpstan-type BetaManagedAgentsMCPServerURLDefinitionShape = array{
 *   name: string,
 *   skills: BetaManagedAgentsMCPSkillsShape|null,
 *   type: 'url',
 *   url: string,
 * }
 */
final class BetaManagedAgentsMCPServerURLDefinition implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsMCPServerURLDefinitionShape> */
    use SdkModel;

    /** @var 'url' $type */
    #[Required(type: new ConstantOf('url'))]
    public string $type = 'url';

    #[Required]
    public string $name;

    /**
     * Whether the agent can read this server's skills.
     *
     * @var BetaManagedAgentsMCPSkillsVariants|null $skills
     */
    #[Required(union: BetaManagedAgentsMCPSkills::class)]
    public BetaManagedAgentsMCPSkillsEnabled|BetaManagedAgentsMCPSkillsDisabled|null $skills;

    #[Required]
    #[Sensitive]
    public string $url;

    /**
     * `new BetaManagedAgentsMCPServerURLDefinition()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsMCPServerURLDefinition::with(name: ..., skills: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsMCPServerURLDefinition())
     *   ->withName(...)
     *   ->withSkills(...)
     *   ->withURL(...)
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
     * @param BetaManagedAgentsMCPSkillsShape|null $skills
     */
    public static function with(
        string $name,
        BetaManagedAgentsMCPSkillsEnabled|array|BetaManagedAgentsMCPSkillsDisabled|null $skills,
        string $url,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['skills'] = $skills;
        $self['url'] = $url;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Whether the agent can read this server's skills.
     *
     * @param BetaManagedAgentsMCPSkillsShape|null $skills
     */
    public function withSkills(
        BetaManagedAgentsMCPSkillsEnabled|array|BetaManagedAgentsMCPSkillsDisabled|null $skills,
    ): self {
        $self = clone $this;
        $self['skills'] = $skills;

        return $self;
    }

    /**
     * @param 'url' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
