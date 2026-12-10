<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\Projects\Tags;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\MapOf;

/**
 * Set or remove a project's tags, merging the changes into the tags it has. Values for keys you don't name are kept.
 *
 * Not every project can have tags. See [Which projects can have tags](/docs/en/manage-claude/project-tags#which-projects-can-have-tags).
 *
 * A tag set with an upgraded project's classic ID stays on the classic project and doesn't reach the upgraded project.
 *
 * On the project that the request names, all of the changes apply, or none do. A project can have values for at most 16 tag keys, archived keys included. The limit applies to the result, so one request can remove a tag and add another.
 *
 * **Accepted credentials:** an organization-level Admin API key with the `write:project_tags` scope.
 *
 * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
 *
 * A write that returns `503` may have applied. Retrying it is safe.
 *
 * @see Anthropic\Services\Beta\Organization\Apps\Projects\TagsService::update()
 *
 * @phpstan-type TagUpdateParamsShape = array{
 *   tags: array<string,string|null>,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class TagUpdateParams implements BaseModel
{
    /** @use SdkModel<TagUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Changes to merge into the project's tags, at most 64 tag keys. Each name must match a tag key's `key` exactly, including letter case. A string of 1 to 256 characters sets or replaces the tag key's value, and `null` removes it. Tag keys that you don't name keep their values, and `{}` changes nothing.
     *
     * @var array<string,string|null> $tags
     */
    #[Required(type: new MapOf('string', nullable: true))]
    public array $tags;

    /**
     * This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new TagUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TagUpdateParams::with(tags: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TagUpdateParams())->withTags(...)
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
     * @param array<string,string|null> $tags
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(array $tags, ?array $betas = null): self
    {
        $self = new self;

        $self['tags'] = $tags;

        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Changes to merge into the project's tags, at most 64 tag keys. Each name must match a tag key's `key` exactly, including letter case. A string of 1 to 256 characters sets or replaces the tag key's value, and `null` removes it. Tag keys that you don't name keep their values, and `{}` changes nothing.
     *
     * @param array<string,string|null> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
