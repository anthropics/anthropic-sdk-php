<?php

declare(strict_types=1);

namespace Anthropic\Bedrock;

use Anthropic\Aws\AwsAuth;
use Anthropic\Client;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\RequestTransformer;
use Anthropic\RequestOptions;
use Psr\Http\Message\RequestInterface;

/**
 * @internal
 *
 * @phpstan-import-type OpenTelemetryOptions from \Anthropic\Core\BaseClient
 */
final class MantleServiceClient extends Client
{
    private const USER_PROFILE_ID_HEADER = 'anthropic-user-profile-id';

    /**
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param OpenTelemetryOptions|null $openTelemetry
     */
    public function __construct(
        array $headers,
        RequestOptions $options,
        private AwsAuth $auth,
        array|false|null $openTelemetry,
    ) {
        parent::__construct(
            apiKey: '',
            webhookKey: '',
            baseUrl: $auth->getBaseUrl(),
            requestOptions: $options,
            openTelemetry: $openTelemetry,
        );

        $this->authToken = '';
        $this->headers = $headers;
    }

    public function supportsMessageThreads(): bool
    {
        return false;
    }

    /** @return array<string,string> */
    protected function authHeaders(): array
    {
        return $this->auth->getAuthHeaders();
    }

    protected function transformRequest(RequestInterface $request): RequestInterface
    {
        if (1 === preg_match('~(?:/v1/messages/batches(?:/.*)?)$~', $request->getUri()->getPath(), $matches)) {
            throw new AnthropicException($matches[0].' is not available via Bedrock Mantle — use new Anthropic\Client() for this resource.');
        }

        return $this->auth->signRequest($this->moveUserProfileIdToBody($request));
    }

    private function moveUserProfileIdToBody(RequestInterface $request): RequestInterface
    {
        $path = $request->getUri()->getPath();
        if (!$request->hasHeader(self::USER_PROFILE_ID_HEADER) || !(str_ends_with($path, '/v1/messages') || str_ends_with($path, '/v1/messages/count_tokens'))) {
            return $request;
        }

        assert(null !== $this->options->streamFactory);
        $transformer = new RequestTransformer($request, $this->options->streamFactory);

        return $transformer
            ->setBodyParamDefault('user_profile_id', $transformer->getHeader(self::USER_PROFILE_ID_HEADER))
            ->dropHeader(self::USER_PROFILE_ID_HEADER)
            ->build()
        ;
    }
}
