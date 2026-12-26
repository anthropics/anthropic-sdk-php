<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Plugins\BetaClaudeTagBundlePlugins;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\PluginLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\PluginNotAvailableException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles\PluginsContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class PluginsService implements PluginsContract
{
    /**
     * @api
     */
    public PluginsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new PluginsRawService($client);
    }

    /**
     * @api
     *
     * Get the identifiers of the Plugins a Bundle holds.
     *
     * @param string $bundleID The Bundle's identifier, starting with `capp_`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $bundleID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundlePlugins {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($bundleID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replace the Plugins a Bundle holds. `plugin_ids` replaces the whole list, null or an empty list clears it, and leaving it out changes nothing. Each Plugin the update adds must be available to the organization; one the Bundle already holds can always be kept. The later of two updates wins. Some Bundles are managed in claude.ai, and an update of one returns 400.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string>|null $pluginIDs Body param: The Plugins the Bundle is to hold, which replace the whole list. Each one the update adds is an identifier starting with `plugin_`, and entries the Bundle already holds can be sent back as they are. At most 200 distinct entries when the update adds one. Null or an empty list clears it.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws PluginLimitExceededException
     * @throws PluginNotAvailableException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function update(
        string $bundleID,
        ?array $pluginIDs = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundlePlugins {
        $params = Util::removeNulls(
            ['pluginIDs' => $pluginIDs, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($bundleID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
