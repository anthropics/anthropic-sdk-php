<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\Apps\Projects;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\Projects\Tags\BetaProjectTags;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueNotOnListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyUnlistedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaUnknownTagKeyException;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface TagsContract
{
    /**
     * @api
     *
     * @param string $claudeProjectID ID of the project. Treat it as an opaque string. These endpoints don't list projects. To get the ID, see [Find a project's ID](/docs/en/manage-claude/project-tags#find-a-projects-id).
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        string $claudeProjectID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaProjectTags;

    /**
     * @api
     *
     * @param string $claudeProjectID Path param: ID of the project. Treat it as an opaque string. These endpoints don't list projects. To get the ID, see [Find a project's ID](/docs/en/manage-claude/project-tags#find-a-projects-id).
     * @param array<string,string|null> $tags Body param: Changes to merge into the project's tags, at most 64 tag keys. Each name must match a tag key's `key` exactly, including letter case. A string of 1 to 256 characters sets or replaces the tag key's value, and `null` removes it. Tag keys that you don't name keep their values, and `{}` changes nothing.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-project-tags-2026-10-09` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws BetaInvalidTagValueException
     * @throws BetaTagKeyArchivedException
     * @throws BetaTagValueArchivedException
     * @throws BetaTagValueNotOnListException
     * @throws BetaTooManyUnlistedTagValuesException
     * @throws BetaUnknownTagKeyException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function update(
        string $claudeProjectID,
        array $tags,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaProjectTags;
}
