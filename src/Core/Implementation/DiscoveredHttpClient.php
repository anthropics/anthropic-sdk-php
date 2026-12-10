<?php

declare(strict_types=1);

namespace Anthropic\Core\Implementation;

use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APITimeoutException;
use Anthropic\Core\Util;
use GuzzleHttp\Client;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\HttpClient\Psr18Client;
use Symfony\Component\HttpClient\Response\StreamWrapper;

/**
 * @internal
 *
 * An HTTP client that the SDK found, and so sets timeouts on. One that the caller passed keeps its own
 */
final class DiscoveredHttpClient implements ClientInterface
{
    private float $timeout = 600;

    private ?float $idleTimeout = 300;

    private function __construct(private Client|Psr18Client $inner) {}

    /**
     * A client that the SDK cannot set timeouts on is returned as is.
     */
    public static function wrap(ClientInterface $client): ClientInterface
    {
        // @phpstan-ignore function.alreadyNarrowedType (new in Symfony 6.2)
        $takesTimeouts = $client instanceof Client || ($client instanceof Psr18Client && method_exists($client, 'withOptions'));

        return $takesTimeouts ? new self($client) : $client;
    }

    public function withTimeouts(?float $timeout, ?float $idleTimeout): self
    {
        $self = clone $this;
        $self->timeout = $timeout ?? $this->timeout;
        $self->idleTimeout = $idleTimeout ?? $this->idleTimeout;

        return $self;
    }

    /**
     * The exception for a response's body that could not be read.
     */
    public static function readError(
        StreamInterface $body,
        #[\SensitiveParameter]
        RequestInterface $request,
        \Throwable $e,
    ): APIConnectionException {
        $timedOut = true === $body->getMetadata('timed_out');
        $wrapper = $body->getMetadata('wrapper_data');
        if ($wrapper instanceof StreamWrapper) {
            /** @var array{error: string|null, start_time: float, max_duration: float|null} $info */
            $info = $wrapper->getResponse()->getInfo();
            // Symfony has no error for a read that only waited too long.
            $timedOut = is_null($info['error']) || microtime(true) - $info['start_time'] >= ($info['max_duration'] ?: INF);
        }

        return $timedOut
            ? new APITimeoutException($request, previous: $e)
            : new APIConnectionException($request, previous: $e, message: 'Connection dropped while reading the response');
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $start = hrtime(true);

        try {
            return $this->send($request);
        } catch (ClientExceptionInterface $e) {
            throw hrtime(true) - $start < ($this->timeout ?: INF) * 1e9 ? $e : new APITimeoutException($request, previous: $e);
        }
    }

    private function send(RequestInterface $request): ResponseInterface
    {
        $stream = Util::isStreamingRequest($request);

        if ($this->inner instanceof Client) {
            return (new StreamingHttpClient($this->inner, [
                'stream' => $stream,
                // Without `allow_url_fopen`, Guzzle buffers a stream and would limit all of it.
                'timeout' => $stream && !ini_get('allow_url_fopen') ? 0 : $this->timeout,
                'read_timeout' => $this->idleTimeout,
            ]))->sendRequest($request);
        }

        $response = $this->inner->withOptions(array_filter(['timeout' => $this->timeout, 'max_duration' => $stream ? null : $this->timeout]))->sendRequest($request);
        if ($stream && $this->idleTimeout && $body = $response->getBody()->detach()) {
            stream_set_timeout($body, (int) ceil($this->idleTimeout));
            $response = $response->withBody($this->inner->createStreamFromResource($body));
        }

        return $response;
    }
}
