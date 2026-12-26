<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Apps\Projects;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\Projects\Tags\BetaProjectTags;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueNotOnListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyUnlistedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaUnknownTagKeyException;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\Apps\Projects\TagsContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class TagsService implements TagsContract
{
    /**
     * @api
     */
    public TagsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TagsRawService($client);
    }

    /**
     * @api
     *
     * Retrieve a project's tags.
     *
     * Not every project can have tags. See [Which projects can have tags](/docs/en/manage-claude/project-tags#which-projects-can-have-tags).
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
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
    ): BetaProjectTags {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($claudeProjectID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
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
    ): BetaProjectTags {
        $params = Util::removeNulls(['tags' => $tags, 'betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($claudeProjectID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
