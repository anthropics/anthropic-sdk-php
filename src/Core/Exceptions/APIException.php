<?php

namespace Anthropic\Core\Exceptions;

use Anthropic\Core\Util;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class APIException extends AnthropicException
{
    public ?int $status = null;

    public mixed $body = null;

    public ?ResponseInterface $response = null;

    public function __construct(
        public RequestInterface $request,
        ?\Throwable $previous = null,
        string $message = '',
    ) {
        parent::__construct(message: $message, previous: $previous);
    }

    /**
     * @internal
     *
     * `print_r()` and `var_dump()` show `REDACTED` in place of the value of each header of `$request` that holds a credential.
     *
     * @return array<int|string,mixed>
     */
    public function __debugInfo(): array
    {
        $request = $this->request;
        foreach (Util::SENSITIVE_HEADERS as $header) {
            if ($request->hasHeader($header)) {
                $request = $request->withHeader($header, 'REDACTED');
            }
        }

        return [...(array) $this, 'request' => $request];
    }

    public function getRequestID(): ?string
    {
        return $this->response?->getHeaderLine('request-id') ?: null;
    }

    public function getWorkspaceID(): ?string
    {
        return $this->response?->getHeaderLine(
            'anthropic-workspace-id'
        ) ?: null;
    }
}
