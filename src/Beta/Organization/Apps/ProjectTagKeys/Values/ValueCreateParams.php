<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Add a value to a tag key's list. A value that's already on the list is returned unchanged. If it's archived, it stays archived, so check `archived_at` in the response.
 *
 * If the key's `allow_any_value` is `true`, the request returns a `400` with error code `tag_key_not_list`. If the key is archived, it returns a `400` with error code `tag_key_archived`.
 *
 * **Accepted credentials:** an organization-level Admin API key with the `write:project_tags` scope.
 *
 * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
 *
 * A write that returns `503` may have applied. Retrying it is safe.
 *
 * @see Anthropic\Services\Beta\Organization\Apps\ProjectTagKeys\ValuesService::create()
 *
 * @phpstan-type ValueCreateParamsShape = array{
 *   value: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null
 * }
 */
final class ValueCreateParams implements BaseModel
{
    /** @use SdkModel<ValueCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The value to add, 1 to 256 characters. A value that's already on the list, compared exactly and case-sensitively, is returned unchanged. If it's archived, it stays archived, so check `archived_at` in the response.
     */
    #[Required]
    public string $value;

    /**
     * This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new ValueCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ValueCreateParams::with(value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ValueCreateParams())->withValue(...)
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
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(string $value, ?array $betas = null): self
    {
        $self = new self;

        $self['value'] = $value;

        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The value to add, 1 to 256 characters. A value that's already on the list, compared exactly and case-sensitively, is returned unchanged. If it's archived, it stays archived, so check `archived_at` in the response.
     */
    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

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
