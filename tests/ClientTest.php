<?php

namespace Tests;

use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Util;
use Anthropic\Messages\Model;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Http\Client\Exception\NetworkException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * @internal
 *
 * @coversNothing
 */
class ClientTest extends TestCase
{
    public function testDefaultHeaders(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        $client->messages->create(
            maxTokens: 1024,
            messages: [['content' => 'Hello, world', 'role' => 'user']],
            model: 'claude-opus-4-6',
        );

        $this->assertNotFalse($requested = $transporter->getRequests()[0] ?? false);

        foreach (['accept', 'content-type'] as $header) {
            $sent = $requested->getHeaderLine($header);
            $this->assertNotEmpty($sent);
        }
    }

    public function testCustomRequestPathResolvesAgainstBaseUrl(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost/prefix',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        $cases = [
            'model/vendor.model-v1:0/invoke' => ['http', 'localhost', '/prefix/model/vendor.model-v1:0/invoke'],
            '/model/vendor.model-v1:0/invoke' => ['http', 'localhost', '/prefix/model/vendor.model-v1:0/invoke'],
            'https://example.com/absolute/path?dog=woof' => ['https', 'example.com', '/absolute/path'],
            '/https://example.com/absolute/path' => ['http', 'localhost', '/prefix/https://example.com/absolute/path'],
        ];

        foreach ($cases as $path => [$scheme, $host, $expectedPath]) {
            $client->request('post', $path, body: ['hello' => 'world']);
            $this->assertInstanceOf(RequestInterface::class, $requested = $transporter->getLastRequest());
            $this->assertSame($scheme, $requested->getUri()->getScheme());
            $this->assertSame($host, $requested->getUri()->getHost());
            $this->assertSame($expectedPath, $requested->getUri()->getPath());
        }
    }

    public function testProtocolRelativeRedirectSwitchesHost(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost/prefix',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        $transporter->addResponse(Psr17FactoryDiscovery::findResponseFactory()->createResponse(302)->withHeader('Location', '//cdn.example.com/file?sig=abc'));

        $client->request('get', 'v1/thing');
        $this->assertInstanceOf(RequestInterface::class, $requested = $transporter->getLastRequest());
        $this->assertSame('http', $requested->getUri()->getScheme());
        $this->assertSame('cdn.example.com', $requested->getUri()->getHost());
        $this->assertSame('/file', $requested->getUri()->getPath());
        $this->assertStringContainsString('sig=abc', $requested->getUri()->getQuery());
    }

    public function testNonJsonErrorBody(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(413)
            ->withHeader('Content-Type', 'text/plain')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream('length limit exceeded'))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        try {
            $client->messages->create(
                maxTokens: 1024,
                messages: [['content' => 'Hello, world', 'role' => 'user']],
                model: Model::CLAUDE_OPUS_5_5,
            );
            $this->fail('Expected an API status exception');
        } catch (APIStatusException $e) {
            $this->assertSame(413, $e->status);
            $this->assertSame('length limit exceeded', $e->body);
            $this->assertStringContainsString('413 length limit exceeded', $e->getMessage());
        }
    }

    public function testEmptyErrorBody(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(413)
            ->withHeader('Content-Type', 'text/plain')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        try {
            $client->messages->create(
                maxTokens: 1024,
                messages: [['content' => 'Hello, world', 'role' => 'user']],
                model: Model::CLAUDE_OPUS_5_5,
            );
            $this->fail('Expected an API status exception');
        } catch (APIStatusException $e) {
            $this->assertSame(413, $e->status);
            $this->assertNull($e->body);
            $this->assertStringContainsString('413 status code (no body)', $e->getMessage());
        }
    }

    public function testStackTraceOmitsCredentials(): void
    {
        ini_set('zend.exception_ignore_args', '0');

        try {
            new \Anthropic\Client(
                baseUrl: 'http://:',
                apiKey: 'my-anthropic-api-key',
                authToken: 'my-auth-token',
                webhookKey: 'My Webhook Key',
            );
            $this->fail('Expected the constructor to throw');
        } catch (\InvalidArgumentException $e) {
            $trace = print_r($e->getTrace(), true);
            $this->assertStringContainsString('http://:', $trace);
            foreach ([
                'my-anthropic-api-key', 'my-auth-token', 'My Webhook Key',
            ] as $credential) {
                $this->assertStringNotContainsString($credential, $trace);
            }
        } finally {
            ini_restore('zend.exception_ignore_args');
        }
    }

    public function testStackTraceOfAnErrorOmitsCredentials(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        $credentials = ['my-anthropic-api-key'];
        ini_set('zend.exception_ignore_args', '0');

        try {
            // Each case fails in another call that holds the credentials: a status error, a redirect with no Location header, an empty path parameter, a header that PSR-7 rejects, and a body that JSON can't encode.
            $cases = [
                [401, 'v1/thing', [], null],
                [302, 'v1/thing', [], null],
                [200, ['v1/thing/%1$s', ''], [], null],
                [200, 'v1/thing', ['X-Invalid' => "a\nb"], null],
                [200, 'v1/thing', ['Content-Type' => 'application/json'], ["\xE9"]],
            ];
            // The request for a next page passes the query of the page before, which holds a credential that is sent in the query.
            $query = ['credential' => $credentials[0]];
            foreach ($cases as [$status, $path, $headers, $body]) {
                $transporter->setDefaultResponse($mockRsp->withStatus($status));

                try {
                    $client->request('post', $path, query: $query, headers: $headers, body: $body, options: ['maxRetries' => 0]);
                    $this->fail('Expected an exception');
                } catch (APIException|\InvalidArgumentException|\JsonException $e) {
                    // The trace reaches the mock transporter, which keeps what it sent.
                    $transporter->reset();
                    $trace = print_r($e->getTrace(), true);
                    $this->assertStringContainsString('v1/thing', $trace);
                    foreach ($credentials as $credential) {
                        $this->assertStringNotContainsString($credential, $trace);
                    }
                }
            }

            // A response that can't be read fails in a call that holds the request: JSON that can't be decoded, a body that ends before its Content-Length, and a body that fails to read.
            $closed = Psr17FactoryDiscovery::findStreamFactory()->createStream();
            $closed->close();
            $responses = [
                $mockRsp->withStatus(200)->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream('{')),
                $mockRsp->withStatus(200)->withHeader('Content-Type', 'text/plain')->withHeader('Content-Length', '10'),
                $mockRsp->withStatus(200)->withBody($closed),
            ];
            foreach ($responses as $response) {
                $transporter->setDefaultResponse($response);

                try {
                    $parsed = $client->request('post', 'v1/thing', convert: 'mixed')->parse();
                    $this->assertInstanceOf(\Iterator::class, $parsed);
                    iterator_to_array($parsed);
                    $this->fail('Expected an exception');
                } catch (APIException|\JsonException $e) {
                    $trace = print_r($e->getTrace(), true);
                    foreach ($credentials as $credential) {
                        $this->assertStringNotContainsString($credential, $trace);
                    }
                }
            }
        } finally {
            ini_restore('zend.exception_ignore_args');
        }
    }

    public function testStreamedErrorStatusRaisesStatusException(): void
    {
        $mock = new MockHandler([
            new Response(400, ['Content-Type' => 'application/json'], '{"error":{"message":"invalid"}}'),
        ]);
        $transporter = new \GuzzleHttp\Client(['handler' => HandlerStack::create($mock)]);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        try {
            foreach ($client->messages->createStream(
                maxTokens: 1024,
                messages: [['content' => 'Hello, world', 'role' => 'user']],
                model: Model::CLAUDE_OPUS_5_5,
            ) as $_);

            $this->fail('expected an APIStatusException');
        } catch (APIStatusException $e) {
            $this->assertSame(400, $e->status);
        }
    }

    public function testErrorsPrintTheirRequestWithItsCredentialRedacted(): void
    {
        $transporter = new Client;
        $mockRsp = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $transporter->setDefaultResponse($mockRsp);

        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        $sent = null;

        foreach ([APIStatusException::class, APIConnectionException::class] as $class) {
            $transporter->setDefaultResponse($mockRsp);
            $transporter->setDefaultException($sent ? new NetworkException('connection refused', $sent) : null);

            try {
                $client->request('get', 'v1/thing', headers: ['X-Custom' => 'kept'], options: ['maxRetries' => 0]);
                $this->fail("Expected {$class}");
            } catch (APIException $e) {
                $this->assertInstanceOf($class, $e);
                $this->assertInstanceOf(RequestInterface::class, $sent = $transporter->getLastRequest());
                // The trace reaches the mock transporter, which keeps what it sent.
                $transporter->reset();
                ob_start();
                var_dump($e);
                foreach ([print_r($e, true), (string) ob_get_clean()] as $printed) {
                    $this->assertStringNotContainsString('Bearer my-anthropic-api-key', $printed);
                    $this->assertStringContainsString('REDACTED', $printed);
                    $this->assertStringContainsString('kept', $printed);
                    $this->assertStringNotContainsString('set-cookie', $printed);
                    $this->assertStringContainsString($e->getMessage(), $printed);
                }
                $this->assertSame('Bearer my-anthropic-api-key', $e->request->getHeaderLine('Authorization'));
            }
        }
    }
}
