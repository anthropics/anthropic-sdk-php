<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyNotListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyListedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\BetaProjectTagValue;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\ValueCreateParams;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\ValueListParams;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ValuesRawContract
{
    /**
     * @api
     *
     * @param string $projectTagKeyID Path param: ID of the tag key (prefixed `tkey_`).
     * @param array<string,mixed>|ValueCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTagValue>
     *
     * @throws BetaInvalidTagValueException
     * @throws BetaTagKeyArchivedException
     * @throws BetaTagKeyNotListException
     * @throws BetaTooManyListedTagValuesException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function create(
        string $projectTagKeyID,
        array|ValueCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $projectTagKeyID Path param: ID of the tag key (prefixed `tkey_`).
     * @param array<string,mixed>|ValueListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaProjectTagValue>>
     *
     * @throws BetaTagKeyNotListException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function list(
        string $projectTagKeyID,
        array|ValueListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
