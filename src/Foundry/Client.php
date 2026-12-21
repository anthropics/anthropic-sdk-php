<?php

declare(strict_types=1);

namespace Anthropic\Foundry;

use Anthropic\Core\BaseClient;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Implementation\DiscoveredHttpClient;
use Anthropic\Core\Util;
use Anthropic\Foundry\Services\BetaService;
use Anthropic\Foundry\Services\MessagesService;
use Anthropic\RequestOptions;
use Anthropic\Services\FilesService;
use Anthropic\Services\SkillsService;
use Anthropic\Services\UserProfilesService;
use Http\Discovery\Exception\NotFoundException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;

use const Anthropic\VERSION;

/**
 * Anthropic Foundry client.
 *
 * Foundry has no message batches: `$messages` has no `batches`, and `$beta->messages->batches` throws an
 * {@see AnthropicException} before any request is sent.
 *
 * @phpstan-import-type NormalizedRequest from \Anthropic\Core\BaseClient
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type OpenTelemetryOptions from \Anthropic\Core\BaseClient
 */
final class Client extends BaseClient
{
    public string $apiKey;

    public ?string $authToken;

    /**
     * @api
     */
    public MessagesService $messages;

    /**
     * @api
     */
    public FilesService $files;

    /**
     * @api
     */
    public SkillsService $skills;

    /**
     * @api
     */
    public UserProfilesService $userProfiles;

    /**
     * @api
     */
    public BetaService $beta;

    /**
     * @param RequestOpts|null $requestOptions
     * @param OpenTelemetryOptions|null $openTelemetry
     */
    private function __construct(
        string $baseUrl,
        string $apiKey,
        ?string $authToken,
        RequestOptions|array|null $requestOptions = null,
        array|false|null $openTelemetry = null,
    ) {
        $this->apiKey = $apiKey;
        $this->authToken = $authToken;

        try {
            $options = RequestOptions::parse(
                RequestOptions::with(
                    uriFactory: Psr17FactoryDiscovery::findUriFactory(),
                    streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
                    requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
                    transporter: DiscoveredHttpClient::wrap(Psr18ClientDiscovery::find()),
                ),
                $requestOptions,
            );
        } catch (NotFoundException $e) {
            throw new NotFoundException("No PSR-18 HTTP client or PSR-17 factory found. If you don't have one in your project, run `composer require guzzlehttp/guzzle`.", previous: $e);
        }

        parent::__construct(
            headers: [
                'anthropic-version' => \Anthropic\Client::ANTHROPIC_API_VERSION,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'User-Agent' => sprintf('anthropic/PHP %s', VERSION),
                'X-Stainless-Lang' => 'php',
                'X-Stainless-Package-Version' => VERSION,
                'X-Stainless-Arch' => Util::machtype(),
                'X-Stainless-OS' => Util::ostype(),
                'X-Stainless-Runtime' => php_sapi_name(),
                'X-Stainless-Runtime-Version' => phpversion(),
            ],
            baseUrl: $baseUrl,
            options: $options,
            openTelemetry: $openTelemetry,
        );

        $this->messages = new MessagesService($this);

        $serviceClient = new ServiceClient(
            headers: $this->headers,
            baseUrl: $baseUrl,
            options: $options,
            authHeaders: $this->authHeaders(...),
            openTelemetry: $openTelemetry,
        );
        $this->files = new FilesService($serviceClient);
        $this->skills = new SkillsService($serviceClient);
        $this->userProfiles = new UserProfilesService($serviceClient);
        $this->beta = new BetaService($serviceClient);
    }

    /**
     * Create a Foundry client using environment configuration.
     *
     * Reads the following environment variables by default:
     * - ANTHROPIC_FOUNDRY_API_KEY
     * - ANTHROPIC_FOUNDRY_BASE_URL
     * - ANTHROPIC_FOUNDRY_RESOURCE
     *
     * @param RequestOpts|null $requestOptions
     * @param OpenTelemetryOptions|null $openTelemetry
     */
    public static function fromEnvironment(
        ?string $baseUrl = null,
        ?string $resource = null,
        RequestOptions|array|null $requestOptions = null,
        array|false|null $openTelemetry = null,
    ): self {
        $baseUrl ??= Util::getenv('ANTHROPIC_FOUNDRY_BASE_URL');
        $resource ??= Util::getenv('ANTHROPIC_FOUNDRY_RESOURCE');
        $apiKey = Util::getenv('ANTHROPIC_FOUNDRY_API_KEY');

        return self::build(
            apiKey: $apiKey,
            authToken: null,
            baseUrl: $baseUrl,
            resource: $resource,
            requestOptions: $requestOptions,
            openTelemetry: $openTelemetry,
        );
    }

    /**
     * Create a Foundry client using explicit credentials.
     *
     * @param RequestOpts|null $requestOptions
     * @param OpenTelemetryOptions|null $openTelemetry
     */
    public static function withCredentials(
        ?string $apiKey = null,
        ?string $authToken = null,
        ?string $baseUrl = null,
        ?string $resource = null,
        RequestOptions|array|null $requestOptions = null,
        array|false|null $openTelemetry = null,
    ): self {
        $baseUrl ??= Util::getenv('ANTHROPIC_FOUNDRY_BASE_URL');
        $resource ??= Util::getenv('ANTHROPIC_FOUNDRY_RESOURCE');

        return self::build(
            apiKey: $apiKey,
            authToken: $authToken,
            baseUrl: $baseUrl,
            resource: $resource,
            requestOptions: $requestOptions,
            openTelemetry: $openTelemetry,
        );
    }

    /** @return array<string,string> */
    protected function authHeaders(): array
    {
        return [...$this->apiKeyAuth(), ...$this->bearerAuth()];
    }

    /** @return array<string,string> */
    protected function apiKeyAuth(): array
    {
        return '' !== $this->apiKey ? ['x-api-key' => $this->apiKey] : [];
    }

    /** @return array<string,string> */
    protected function bearerAuth(): array
    {
        return $this->authToken ? [
            'Authorization' => "Bearer {$this->authToken}",
        ] : [];
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions, string}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        return parent::buildRequest(
            method: $method,
            path: $path,
            query: $query,
            headers: [...$this->authHeaders(), ...$headers],
            body: $body,
            opts: $opts,
        );
    }

    /**
     * @param RequestOpts|null $requestOptions
     * @param OpenTelemetryOptions|null $openTelemetry
     */
    private static function build(
        ?string $apiKey,
        ?string $authToken,
        ?string $baseUrl,
        ?string $resource,
        RequestOptions|array|null $requestOptions,
        array|false|null $openTelemetry,
    ): self {
        $apiKey = (string) ($apiKey ?? '');
        if ('' === $authToken) {
            $authToken = null;
        }

        if (null !== $authToken && '' !== $apiKey) {
            throw new \InvalidArgumentException(
                'The `apiKey` and `authToken` arguments are mutually exclusive; only one can be passed at a time.'
            );
        }

        if ('' === $apiKey && null === $authToken) {
            throw new \InvalidArgumentException(
                'Missing credentials. Please pass one of `apiKey` or `authToken`, or set the `ANTHROPIC_FOUNDRY_API_KEY` environment variable.'
            );
        }

        $resolvedBaseUrl = self::resolveBaseUrl($baseUrl, $resource);

        return new self(
            baseUrl: self::normalizeBaseUrl($resolvedBaseUrl),
            apiKey: $apiKey,
            authToken: $authToken,
            requestOptions: $requestOptions,
            openTelemetry: $openTelemetry,
        );
    }

    private static function resolveBaseUrl(?string $baseUrl, ?string $resource): string
    {
        if (null === $baseUrl || '' === $baseUrl) {
            if (null === $resource || '' === $resource) {
                throw new \InvalidArgumentException(
                    'Must provide one of the `baseUrl` or `resource` arguments, or the `ANTHROPIC_FOUNDRY_RESOURCE` environment variable.'
                );
            }

            return sprintf('https://%s.services.ai.azure.com/anthropic/', $resource);
        }

        if (null !== $resource && '' !== $resource) {
            throw new \InvalidArgumentException('The `baseUrl` and `resource` arguments are mutually exclusive.');
        }

        return $baseUrl;
    }

    private static function normalizeBaseUrl(string $baseUrl): string
    {
        $baseUrl = rtrim($baseUrl, '/');

        foreach (['/v1/messages', '/v1'] as $suffix) {
            if (str_ends_with($baseUrl, $suffix)) {
                $baseUrl = substr($baseUrl, 0, -strlen($suffix));

                break;
            }
        }

        return $baseUrl;
    }
}
