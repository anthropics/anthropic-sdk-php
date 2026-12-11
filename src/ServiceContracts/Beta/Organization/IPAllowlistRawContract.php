<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

use Anthropic\Beta\BetaIPNotInAllowedRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlist;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistBusyException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistCannotRemoveLastRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistChangesDisabledException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistDuplicateRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistRangeTooBroadException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistRetrieveParams;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistTooManyChangesException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistTooManyRangesException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistUpdateParams;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistVersionMismatchException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistWouldLockOutException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\OrganizationTypeNotSupportedException;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface IPAllowlistRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|IPAllowlistRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IPAllowlist>
     *
     * @throws OrganizationTypeNotSupportedException
     * @throws BetaIPNotInAllowedRangeException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        array|IPAllowlistRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|IPAllowlistUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IPAllowlist>
     *
     * @throws IPAllowlistCannotRemoveLastRangeException
     * @throws IPAllowlistDuplicateRangeException
     * @throws IPAllowlistRangeTooBroadException
     * @throws IPAllowlistTooManyChangesException
     * @throws IPAllowlistTooManyRangesException
     * @throws IPAllowlistWouldLockOutException
     * @throws OrganizationTypeNotSupportedException
     * @throws IPAllowlistChangesDisabledException
     * @throws BetaIPNotInAllowedRangeException
     * @throws SandboxEgressRestrictedException
     * @throws IPAllowlistBusyException
     * @throws IPAllowlistVersionMismatchException
     * @throws APIException
     */
    public function update(
        array|IPAllowlistUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
