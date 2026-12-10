<?php

namespace Tests\Core\Exceptions;

use Anthropic\Core\Contracts\BaseStream;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\SSEStream;
use GuzzleHttp\Psr7\Response;
use Http\Mock\Client;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @internal
 *
 * @coversNothing
 */
class APIStatusExceptionTest extends TestCase
{
    /**
     * @param array<string, string> $headers
     */
    #[DataProvider('responses')]
    public function testMessage(?string $body, array $headers, string $message): void
    {
        $transporter = new Client;
        $transporter->addResponse(new Response(400, $headers, $body));
        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        try {
            $client->request('get', '/foo', query: ['bar' => 'baz']);
            $this->fail('Expected an API status exception');
        } catch (APIStatusException $e) {
            $this->assertSame('Anthropic Bad Request Exception'.PHP_EOL.$message, $e->getMessage());
        }
    }

    /**
     * @return iterable<string, array{string|null, array<string, string>, string}>
     */
    public static function responses(): iterable
    {
        return [
            'message' => [
                '{"error":{"message":"Something went wrong.","details":{"error_code":"example_error_code_in_body","retry_after":3},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"}',
                ['request-id' => 'example_request_id_in_header'],
                "400 Something went wrong. (error_code: example_error_code_in_body, request_id: example_request_id_in_header, path: /foo, type: example_type_in_body)\n\n{\n    \"error_code\": \"example_error_code_in_body\",\n    \"retry_after\": 3\n}",
            ],
            'message alone' => [
                '{"error":{"message":"Something went wrong."}}',
                [],
                '400 Something went wrong. (path: /foo)',
            ],
            'message with values only in the body' => [
                '{"error":{"message":"Something went wrong.","details":{"error_code":"example_error_code_in_body"},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"}',
                [],
                '400 Something went wrong. (error_code: example_error_code_in_body, request_id: example_request_id_in_body, path: /foo, type: example_type_in_body)',
            ],
            'message with values only in headers' => [
                '{"error":{"message":"Something went wrong."}}',
                ['request-id' => 'example_request_id_in_header'],
                '400 Something went wrong. (request_id: example_request_id_in_header, path: /foo)',
            ],
            'message with values that are numbers' => [
                '{"error":{"message":"Something went wrong.","details":{"error_code":5},"type":5},"request_id":5}',
                [],
                '400 Something went wrong. (path: /foo)',
            ],
            'message with empty values' => [
                '{"error":{"message":"Something went wrong.","details":{"error_code":""},"type":""},"request_id":""}',
                [],
                '400 Something went wrong. (path: /foo)',
            ],
            'message that is a number' => [
                '{"error":{"message":5,"details":{"error_code":"example_error_code_in_body","retry_after":3},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"}',
                ['request-id' => 'example_request_id_in_header'],
                '400 {"error":{"message":5,"details":{"error_code":"example_error_code_in_body","retry_after":3},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"} (error_code: example_error_code_in_body, request_id: example_request_id_in_header, path: /foo, type: example_type_in_body)',
            ],
            'empty message' => [
                '{"error":{"message":"","details":{"error_code":"example_error_code_in_body"},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"}',
                ['request-id' => 'example_request_id_in_header'],
                '400 {"error":{"message":"","details":{"error_code":"example_error_code_in_body"},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"} (error_code: example_error_code_in_body, request_id: example_request_id_in_header, path: /foo, type: example_type_in_body)',
            ],
            'details with the code last' => [
                '{"error":{"message":"Something went wrong.","details":{"retry_after":3,"error_code":"example_error_code_in_body"},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"}',
                [],
                "400 Something went wrong. (error_code: example_error_code_in_body, request_id: example_request_id_in_body, path: /foo, type: example_type_in_body)\n\n{\n    \"retry_after\": 3,\n    \"error_code\": \"example_error_code_in_body\"\n}",
            ],
            'details with nested values' => [
                '{"error":{"message":"Something went wrong.","details":{"error_code":"example_error_code_in_body","docs":"https://example.com/docs?a=1&b=2","limits":[{"max":3,"strict":true},null]},"type":"example_type_in_body"},"request_id":"example_request_id_in_body"}',
                [],
                "400 Something went wrong. (error_code: example_error_code_in_body, request_id: example_request_id_in_body, path: /foo, type: example_type_in_body)\n\n{\n    \"error_code\": \"example_error_code_in_body\",\n    \"docs\": \"https://example.com/docs?a=1&b=2\",\n    \"limits\": [\n        {\n            \"max\": 3,\n            \"strict\": true\n        },\n        null\n    ]\n}",
            ],
            'details without the code' => [
                '{"error":{"message":"Something went wrong.","details":{"retry_after":3}}}',
                [],
                "400 Something went wrong. (path: /foo)\n\n{\n    \"retry_after\": 3\n}",
            ],
            'empty details' => [
                '{"error":{"message":"Something went wrong.","details":{}}}',
                [],
                '400 Something went wrong. (path: /foo)',
            ],
            'details that are null' => [
                '{"error":{"message":"Something went wrong.","details":null}}',
                [],
                '400 Something went wrong. (path: /foo)',
            ],
            'details that are a string' => [
                '{"error":{"message":"Something went wrong.","details":"oops"}}',
                [],
                "400 Something went wrong. (path: /foo)\n\n\"oops\"",
            ],
            'details that are an array' => [
                '{"error":{"message":"Something went wrong.","details":[{"@type":"type.googleapis.com/google.rpc.ErrorInfo","reason":"IAM_PERMISSION_DENIED"}]}}',
                [],
                "400 Something went wrong. (path: /foo)\n\n[\n    {\n        \"@type\": \"type.googleapis.com/google.rpc.ErrorInfo\",\n        \"reason\": \"IAM_PERMISSION_DENIED\"\n    }\n]",
            ],
            'array of errors' => [
                '[{"error":{"message":"Something went wrong."}}]',
                ['request-id' => 'example_request_id_in_header'],
                '400 [{"error":{"message":"Something went wrong."}}] (request_id: example_request_id_in_header, path: /foo)',
            ],
            'top-level message' => [
                '{"message":"Something went wrong."}',
                ['request-id' => 'example_request_id_in_header'],
                '400 {"message":"Something went wrong."} (request_id: example_request_id_in_header, path: /foo)',
            ],
            'capitalized Message' => [
                '{"Message":"Something went wrong."}',
                ['request-id' => 'example_request_id_in_header'],
                '400 {"Message":"Something went wrong."} (request_id: example_request_id_in_header, path: /foo)',
            ],
            'plain text' => [
                'Something went wrong.',
                ['request-id' => 'example_request_id_in_header'],
                '400 Something went wrong. (request_id: example_request_id_in_header, path: /foo)',
            ],
            'JSON null' => [
                'null',
                ['request-id' => 'example_request_id_in_header'],
                '400 status code (no body) (request_id: example_request_id_in_header, path: /foo)',
            ],
            'empty body' => [
                null,
                ['request-id' => 'example_request_id_in_header'],
                '400 status code (no body) (request_id: example_request_id_in_header, path: /foo)',
            ],
        ];
    }

    public function testMessageOfAnErrorEventHasNoStatus(): void
    {
        $transporter = new Client;
        $transporter->addResponse(new Response(
            200,
            [
                'request-id' => 'example_request_id_in_header',
                'Content-Type' => 'text/event-stream',
            ],
            "event: error\ndata: {\"error\":{\"message\":\"Something went wrong.\",\"details\":{\"error_code\":\"example_error_code_in_body\",\"retry_after\":3},\"type\":\"example_type_in_body\"},\"request_id\":\"example_request_id_in_body\"}\n\n",
        ));
        $client = new \Anthropic\Client(
            baseUrl: 'http://localhost',
            apiKey: 'my-anthropic-api-key',
            requestOptions: ['transporter' => $transporter],
        );

        $stream = $client->request('get', '/foo', stream: SSEStream::class)->parse();
        $this->assertInstanceOf(SSEStream::class, $stream);

        try {
            foreach ($stream as $_);
            $this->fail('Expected an API status exception');
        } catch (APIStatusException $e) {
            $this->assertSame('Anthropic API Status Error'.PHP_EOL."Something went wrong. (error_code: example_error_code_in_body, request_id: example_request_id_in_header, path: /foo, type: example_type_in_body)\n\n{\n    \"error_code\": \"example_error_code_in_body\",\n    \"retry_after\": 3\n}", $e->getMessage());
        }
    }

    /**
     * @param class-string<BaseStream<mixed>>|null $stream
     */
    #[DataProvider('failures')]
    public function testMessageHasThePathThatWasSent(ResponseInterface $response, ?string $stream, string $message): void
    {
        $transporter = new Client;
        $transporter->addResponse($response);
        $client = new class($transporter) extends \Anthropic\Client {
            public function __construct(Client $transporter)
            {
                parent::__construct(
                    baseUrl: 'http://localhost',
                    apiKey: 'my-anthropic-api-key',
                    requestOptions: ['transporter' => $transporter],
                );
            }

            protected function transformRequest(RequestInterface $request): RequestInterface
            {
                return $request->withUri($request->getUri()->withPath('/sent'));
            }
        };

        try {
            $events = $client->request('get', '/foo', stream: $stream)->parse();
            $this->assertIsIterable($events);
            foreach ($events as $_);
            $this->fail('Expected an API status exception');
        } catch (APIStatusException $e) {
            $this->assertSame($message, $e->getMessage());
        }
    }

    /**
     * @return iterable<string, array{ResponseInterface, class-string<BaseStream<mixed>>|null, string}>
     */
    public static function failures(): iterable
    {
        yield 'failed response' => [
            new Response(
                400,
                ['request-id' => 'example_request_id_in_header'],
                '{"error":{"message":"Something went wrong.","details":{"error_code":"example_error_code_in_body"}},"request_id":"example_request_id_in_body"}',
            ),
            null,
            'Anthropic Bad Request Exception'.PHP_EOL.'400 Something went wrong. (error_code: example_error_code_in_body, request_id: example_request_id_in_header, path: /sent)',
        ];

        yield 'error event' => [
            new Response(
                200,
                [
                    'request-id' => 'example_request_id_in_header',
                    'Content-Type' => 'text/event-stream',
                ],
                "event: error\ndata: {\"error\":{\"message\":\"Something went wrong.\",\"details\":{\"error_code\":\"example_error_code_in_body\"}},\"request_id\":\"example_request_id_in_body\"}\n\n",
            ),
            SSEStream::class,
            'Anthropic API Status Error'.PHP_EOL.'Something went wrong. (error_code: example_error_code_in_body, request_id: example_request_id_in_header, path: /sent)',
        ];
    }
}
