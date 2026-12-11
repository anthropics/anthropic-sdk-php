<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\Apps\Projects;

use Anthropic\Beta\Organization\Apps\Projects\Tags\BetaProjectTags;
use Anthropic\Beta\Organization\Apps\Projects\Tags\TagRetrieveParams;
use Anthropic\Beta\Organization\Apps\Projects\Tags\TagUpdateParams;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueNotOnListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyUnlistedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaUnknownTagKeyException;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface TagsRawContract
{
    /**
     * @api
     *
     * @param string $claudeProjectID ID of the project. Treat it as an opaque string. These endpoints don't list projects. To get the ID, see [Find a project's ID](/docs/en/manage-claude/project-tags#find-a-projects-id).
     * @param array<string,mixed>|TagRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTags>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        string $claudeProjectID,
        array|TagRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $claudeProjectID Path param: ID of the project. Treat it as an opaque string. These endpoints don't list projects. To get the ID, see [Find a project's ID](/docs/en/manage-claude/project-tags#find-a-projects-id).
     * @param array<string,mixed>|TagUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTags>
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
        array|TagUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
