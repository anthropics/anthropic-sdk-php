<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta;

use Anthropic\Beta\Organization\BetaOrganization;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\OrganizationContract;
use Anthropic\Services\Beta\Organization\AcademyService;
use Anthropic\Services\Beta\Organization\AnalyticsService;
use Anthropic\Services\Beta\Organization\APIKeysService;
use Anthropic\Services\Beta\Organization\AppsService;
use Anthropic\Services\Beta\Organization\ClaudeCodeService;
use Anthropic\Services\Beta\Organization\ClaudeTagService;
use Anthropic\Services\Beta\Organization\ComplianceSettingsService;
use Anthropic\Services\Beta\Organization\ConnectorRequestBlocksService;
use Anthropic\Services\Beta\Organization\ConnectorRequestsService;
use Anthropic\Services\Beta\Organization\ConnectorsService;
use Anthropic\Services\Beta\Organization\ExternalKeysService;
use Anthropic\Services\Beta\Organization\ExternalStorageService;
use Anthropic\Services\Beta\Organization\FederationService;
use Anthropic\Services\Beta\Organization\InvitesService;
use Anthropic\Services\Beta\Organization\IPAllowlistService;
use Anthropic\Services\Beta\Organization\PluginMarketplacesService;
use Anthropic\Services\Beta\Organization\PluginsService;
use Anthropic\Services\Beta\Organization\ProvidersService;
use Anthropic\Services\Beta\Organization\RateLimitsService;
use Anthropic\Services\Beta\Organization\RBACGroupsService;
use Anthropic\Services\Beta\Organization\RBACRolesService;
use Anthropic\Services\Beta\Organization\ServiceAccountsService;
use Anthropic\Services\Beta\Organization\SpendLimitsService;
use Anthropic\Services\Beta\Organization\TelemetryDestinationsService;
use Anthropic\Services\Beta\Organization\UsersService;
use Anthropic\Services\Beta\Organization\WebhooksService;
use Anthropic\Services\Beta\Organization\WorkspacesService;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class OrganizationService implements OrganizationContract
{
    /**
     * @api
     */
    public OrganizationRawService $raw;

    /**
     * @api
     */
    public APIKeysService $apiKeys;

    /**
     * @api
     */
    public ExternalKeysService $externalKeys;

    /**
     * @api
     */
    public FederationService $federation;

    /**
     * @api
     */
    public InvitesService $invites;

    /**
     * @api
     */
    public ServiceAccountsService $serviceAccounts;

    /**
     * @api
     */
    public ExternalStorageService $externalStorage;

    /**
     * @api
     */
    public ProvidersService $providers;

    /**
     * @api
     */
    public UsersService $users;

    /**
     * @api
     */
    public WorkspacesService $workspaces;

    /**
     * @api
     */
    public RateLimitsService $rateLimits;

    /**
     * @api
     */
    public ComplianceSettingsService $complianceSettings;

    /**
     * @api
     */
    public IPAllowlistService $ipAllowlist;

    /**
     * @api
     */
    public AnalyticsService $analytics;

    /**
     * @api
     */
    public SpendLimitsService $spendLimits;

    /**
     * @api
     */
    public RBACGroupsService $rbacGroups;

    /**
     * @api
     */
    public RBACRolesService $rbacRoles;

    /**
     * @api
     */
    public PluginsService $plugins;

    /**
     * @api
     */
    public PluginMarketplacesService $pluginMarketplaces;

    /**
     * @api
     */
    public AcademyService $academy;

    /**
     * @api
     */
    public ConnectorsService $connectors;

    /**
     * @api
     */
    public ConnectorRequestsService $connectorRequests;

    /**
     * @api
     */
    public ConnectorRequestBlocksService $connectorRequestBlocks;

    /**
     * @api
     */
    public TelemetryDestinationsService $telemetryDestinations;

    /**
     * @api
     */
    public WebhooksService $webhooks;

    /**
     * @api
     */
    public AppsService $apps;

    /**
     * @api
     */
    public ClaudeCodeService $claudeCode;

    /**
     * @api
     */
    public ClaudeTagService $claudeTag;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new OrganizationRawService($client);
        $this->apiKeys = new APIKeysService($client);
        $this->externalKeys = new ExternalKeysService($client);
        $this->federation = new FederationService($client);
        $this->invites = new InvitesService($client);
        $this->serviceAccounts = new ServiceAccountsService($client);
        $this->externalStorage = new ExternalStorageService($client);
        $this->providers = new ProvidersService($client);
        $this->users = new UsersService($client);
        $this->workspaces = new WorkspacesService($client);
        $this->rateLimits = new RateLimitsService($client);
        $this->complianceSettings = new ComplianceSettingsService($client);
        $this->ipAllowlist = new IPAllowlistService($client);
        $this->analytics = new AnalyticsService($client);
        $this->spendLimits = new SpendLimitsService($client);
        $this->rbacGroups = new RBACGroupsService($client);
        $this->rbacRoles = new RBACRolesService($client);
        $this->plugins = new PluginsService($client);
        $this->pluginMarketplaces = new PluginMarketplacesService($client);
        $this->academy = new AcademyService($client);
        $this->connectors = new ConnectorsService($client);
        $this->connectorRequests = new ConnectorRequestsService($client);
        $this->connectorRequestBlocks = new ConnectorRequestBlocksService(
            $client
        );
        $this->telemetryDestinations = new TelemetryDestinationsService(
            $client
        );
        $this->webhooks = new WebhooksService($client);
        $this->apps = new AppsService($client);
        $this->claudeCode = new ClaudeCodeService($client);
        $this->claudeTag = new ClaudeTagService($client);
    }

    /**
     * @api
     *
     * Retrieve information about the organization associated with the authenticated API key.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        RequestOptions|array|null $requestOptions = null
    ): BetaOrganization {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve(requestOptions: $requestOptions);

        return $response->parse();
    }
}
