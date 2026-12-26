<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\Apps;

use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaProjectTagKey;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\ProjectTagKeyListParams;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\ProjectTagKeyRetrieveParams;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ProjectTagKeysRawContract
{
    /**
     * @api
     *
     * @param string $projectTagKeyID ID of the tag key (prefixed `tkey_`).
     * @param array<string,mixed>|ProjectTagKeyRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTagKey>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        string $projectTagKeyID,
        array|ProjectTagKeyRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ProjectTagKeyListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaProjectTagKey>>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function list(
        array|ProjectTagKeyListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
