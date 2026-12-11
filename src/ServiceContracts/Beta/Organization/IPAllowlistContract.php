<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\BetaIPNotInAllowedRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlist;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistBusyException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistCannotRemoveLastRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistChangesDisabledException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistDuplicateRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistRangeTooBroadException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistTooManyChangesException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistTooManyRangesException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistVersionMismatchException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistWouldLockOutException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\OrganizationTypeNotSupportedException;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface IPAllowlistContract
{
    /**
     * @api
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `admin-ip-allowlist-2026-10-22` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws OrganizationTypeNotSupportedException
     * @throws BetaIPNotInAllowedRangeException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): IPAllowlist;

    /**
     * @api
     *
     * @param list<string> $ipRanges Body param: Every range the list should hold, each an IPv4 or IPv6 range in CIDR notation or a single address. The response returns each range in a normalized form, so `10.0.0.5/24` becomes `10.0.0.0/24`.
     * @param string $ipRangesVersion Body param: The `ip_ranges_version` from the read or replace this change is based on.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `admin-ip-allowlist-2026-10-22` in this header.
     * @param RequestOpts|null $requestOptions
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
        array $ipRanges,
        string $ipRangesVersion,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): IPAllowlist;
}
