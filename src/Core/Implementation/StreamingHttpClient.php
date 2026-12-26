<?php

declare(strict_types=1);

namespace Anthropic\Core\Implementation;

use GuzzleHttp\Exception\ConnectException;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @internal
 *
 * Wraps a PSR-18 client and produces a response with a non-buffered body when
 * the underlying client requires an opt-in for streaming
 */
final class StreamingHttpClient implements ClientInterface
{
    /**
     * @param array<string,mixed> $options for Guzzle
     */
    public function __construct(private ClientInterface $inner, private array $options = []) {}

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        if (is_a($this->inner, '\GuzzleHttp\Client')) {
            // Same options as Guzzle's PSR-18 sendRequest(): error statuses and redirects must
            // come back as responses so the base client can decide whether to retry or follow.
            $response = $this->inner->send($request, [
                'stream' => true,
                'http_errors' => false,
                'allow_redirects' => false,
                ...$this->options,
            ]);
            // PHP's HTTP wrapper takes a connection that closes inside the headers for the end of them, and is
            // then at the end of the stream before anything has read the body. Guzzle reads it to decode it.
            $body = $response->getBody();
            if ($response->getStatusCode() < 400 && 'http' === $body->getMetadata('wrapper_type') && $body->getMetadata('eof') && !$response->hasHeader('x-encoded-content-encoding')) {
                throw new ConnectException('Connection closed before the response headers arrived', $request);
            }

            return $response;
        }

        return $this->inner->sendRequest($request);
    }
}
