<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\EligibilityLists;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List the versions of the eligibility list that `policy` names, newest first. To learn whether the newest version has changed from the one you hold, send `limit=1` and compare the `id`. Only platforms that Anthropic has approved for this can call it.
 *
 * @see Anthropic\Services\Beta\UserProfiles\EligibilityListsService::list()
 *
 * @phpstan-type EligibilityListListParamsShape = array{
 *   policy: string,
 *   limit?: int|null,
 *   page?: string|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 *   workspaceID?: string|null,
 * }
 */
final class EligibilityListListParams implements BaseModel
{
    /** @use SdkModel<EligibilityListListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The policy attestation key that names the list. A value that names no list returns no versions.
     */
    #[Required]
    public string $policy;

    /**
     * The maximum number of versions to return, from 1 to 1000. Defaults to 20.
     */
    #[Optional]
    public ?int $limit;

    /**
     * The cursor for the page to return, taken from `next_page` in a previous response.
     *
     * Leave it out to get the first page.
     */
    #[Optional]
    public ?string $page;

    /**
     * This endpoint is in beta: requests must send `platform-efs-attestation-2026-11-05` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * Optional header to select the Workspace for this request. The value is a Workspace ID (for example, `wrkspc_011CZkZaBF1tNoB5wlCeusgy`).
     *
     * Only needed for credentials that can act on more than one Workspace. A credential that belongs to a specific Workspace may omit it; if sent, it must match that Workspace.
     */
    #[Optional]
    public ?string $workspaceID;

    /**
     * `new EligibilityListListParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * EligibilityListListParams::with(policy: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new EligibilityListListParams())->withPolicy(...)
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
    public static function with(
        string $policy,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        ?string $workspaceID = null,
    ): self {
        $self = new self;

        $self['policy'] = $policy;

        null !== $limit && $self['limit'] = $limit;
        null !== $page && $self['page'] = $page;
        null !== $betas && $self['betas'] = $betas;
        null !== $workspaceID && $self['workspaceID'] = $workspaceID;

        return $self;
    }

    /**
     * The policy attestation key that names the list. A value that names no list returns no versions.
     */
    public function withPolicy(string $policy): self
    {
        $self = clone $this;
        $self['policy'] = $policy;

        return $self;
    }

    /**
     * The maximum number of versions to return, from 1 to 1000. Defaults to 20.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * The cursor for the page to return, taken from `next_page` in a previous response.
     *
     * Leave it out to get the first page.
     */
    public function withPage(string $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `platform-efs-attestation-2026-11-05` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }

    /**
     * Optional header to select the Workspace for this request. The value is a Workspace ID (for example, `wrkspc_011CZkZaBF1tNoB5wlCeusgy`).
     *
     * Only needed for credentials that can act on more than one Workspace. A credential that belongs to a specific Workspace may omit it; if sent, it must match that Workspace.
     */
    public function withWorkspaceID(string $workspaceID): self
    {
        $self = clone $this;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }
}
