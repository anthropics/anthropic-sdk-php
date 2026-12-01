<?php

namespace Anthropic\Core\Exceptions;

use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;

class APIConnectionException extends APIException
{
    /** @var string */
    protected const DESC = 'Anthropic API Connection Error';

    public function __construct(RequestInterface $request, ?\Throwable $previous = null, string $message = '')
    {
        if ('' === $message && null !== $previous) {
            $uri = $request->getUri();
            $port = $uri->getPort();
            $host = $uri->getHost().(null === $port ? '' : ":{$port}");
            // Any other failure can quote a header's value, and a network failure can quote a URL with its user info.
            $cause = $previous instanceof NetworkExceptionInterface && !str_contains($previous->getMessage(), '@') ? $previous->getMessage() : $previous::class;
            $message = 'Connection'.('' === $host ? '' : " to {$host}")." failed: {$cause}";
        }

        parent::__construct(request: $request, previous: $previous, message: $message);
    }
}
