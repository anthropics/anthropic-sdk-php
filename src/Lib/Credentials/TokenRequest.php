<?php

declare(strict_types=1);

namespace Anthropic\Lib\Credentials;

use Anthropic\Core\Exceptions\APIConnectionException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;

/** @internal */
final class TokenRequest
{
    /**
     * Throws `APIConnectionException` when the connection drops, unless a status of 400 or more has arrived by then.
     *
     * @return array{int, string} the status and the body of the response, which is empty if it was cut off
     */
    public static function send(
        ClientInterface $httpClient,
        #[\SensitiveParameter]
        RequestInterface $request,
        StreamFactoryInterface $streamFactory,
        string $failure,
    ): array {
        try {
            $response = $httpClient->sendRequest($request);
        } catch (ClientExceptionInterface $e) {
            // Some clients attach the response whose body failed to arrive.
            $response = method_exists($e, 'getResponse') ? $e->getResponse() : null;
            if (!$response instanceof ResponseInterface || $response->getStatusCode() < 400) {
                throw self::dropped($request, $streamFactory, $failure, $e);
            }

            // The part of the body that arrived no longer parses, so the caller could not redact it.
            return [$response->getStatusCode(), ''];
        }

        $statusCode = $response->getStatusCode();

        try {
            return [$statusCode, (string) $response->getBody()];
        } catch (\RuntimeException $e) {
            return $statusCode >= 400 ? [$statusCode, ''] : throw self::dropped($request, $streamFactory, $failure, $e);
        }
    }

    private static function dropped(
        #[\SensitiveParameter]
        RequestInterface $request,
        StreamFactoryInterface $streamFactory,
        string $failure,
        \Throwable $previous,
    ): APIConnectionException {
        $uri = $request->getUri();
        $reason = str_contains((string) $uri, '@') || str_contains($previous->getMessage(), '@')
            ? ' (the reason is left out because the URL may hold a password)'
            : ': '.$previous->getMessage();

        // The exception makes the request public, and this one's body and URL hold secrets.
        return new APIConnectionException(
            $request->withUri($uri->withUserInfo(''))->withBody($streamFactory->createStream()),
            previous: $previous,
            message: $failure.$reason,
        );
    }
}
