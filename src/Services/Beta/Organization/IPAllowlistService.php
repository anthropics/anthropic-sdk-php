<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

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
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\OrganizationTypeNotSupportedException;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\IPAllowlistContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class IPAllowlistService implements IPAllowlistContract
{
    /**
     * @api
     */
    public IPAllowlistRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new IPAllowlistRawService($client);
    }

    /**
     * @api
     *
     * Retrieve the organization's IP allowlist and whether it is enforced.
     *
     * **Accepted credentials:** in a Claude Enterprise organization, an organization-level Admin API key with the `read:ip_allowlist`, `write:ip_allowlist` or `read:org_audit` scope. In a Claude Console organization, an Admin API key, an OAuth access token with the `org:admin` scope, or a personal key or service account key that isn't scoped to a workspace and whose linked account has the admin role.
     *
     * While the list is enforced and holds a range, a request from an address outside it returns `403`.
     *
     * Every request must include the beta header `anthropic-beta: admin-ip-allowlist-2026-10-22`. A request without it, or from an organization not enabled for this beta, returns `404`. The IP Allowlist API is in beta and is available to Claude Enterprise and Claude Console organizations. It is not available to organizations managed through a cloud provider.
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
    ): IPAllowlist {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replace the organization's IP allowlist with a new list, in one atomic write. Ranges the request leaves out are removed. This does not turn enforcement on or off.
     *
     * Send the `ip_ranges_version` from the read the change is based on. If the list has changed since then and the request would change it, the request returns `409` with the error code `ip_allowlist_version_mismatch`: read the list again, reapply your change to it, and send the new version.
     *
     * While the list is enforced, it cannot be empty and must include the address the request comes from. Only that address is checked, so a replace can shut out your other systems. A change normally applies within about 15 minutes and can take longer. Until then, a removed range can still be accepted and an added one refused, so wait before you move traffic to a new range.
     *
     * A request cannot grow the list past 1,000 ranges, and a new range can be no broader than `/8` in IPv4 or `/32` in IPv6. One request can add and remove up to 450 ranges in total, so make a larger change over several requests.
     *
     * An SDK can retry a request by itself, so an error can follow an attempt that applied. Wait a few seconds and read the list before you retry.
     *
     * **Accepted credentials:** in a Claude Enterprise organization, an organization-level Admin API key with the `write:ip_allowlist` scope. In a Claude Console organization, an Admin API key, an OAuth access token with the `org:admin` scope, or a personal key or service account key that isn't scoped to a workspace and whose linked account has the admin role.
     *
     * While the list is enforced and holds a range, a request from an address outside it returns `403`.
     *
     * Every request must include the beta header `anthropic-beta: admin-ip-allowlist-2026-10-22`. A request without it, or from an organization not enabled for this beta, returns `404`. The IP Allowlist API is in beta and is available to Claude Enterprise and Claude Console organizations. It is not available to organizations managed through a cloud provider.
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
    ): IPAllowlist {
        $params = Util::removeNulls(
            [
                'ipRanges' => $ipRanges,
                'ipRangesVersion' => $ipRangesVersion,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
