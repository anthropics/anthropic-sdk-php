<?php

declare(strict_types=1);

namespace Tests\Core;

use Anthropic\Core\BaseClient;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APITimeoutException;
use Anthropic\Core\Implementation\DiscoveredHttpClient;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use GuzzleHttp\Client as GuzzleClient;
use Http\Discovery\Psr17FactoryDiscovery;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Symfony\Component\HttpClient\Psr18Client;

/**
 * @internal
 */
#[CoversNothing]
class DiscoveredHttpClientTest extends TestCase
{
    private const HEADERS = "HTTP/1.1 200 OK\r\nConnection: close\r\nContent-Type: ";

    /** @var resource|null */
    private $server;

    protected function tearDown(): void
    {
        if (!is_null($this->server)) {
            proc_terminate($this->server);
            proc_close($this->server);
        }
    }

    #[DataProvider('transporters')]
    public function testTimeoutLimitsAWholeCall(ClientInterface $transporter): void
    {
        $client = $this->client($transporter, [self::HEADERS."application/json\r\n\r\n[", 0.3, '1', 0.3, ']']);

        $this->expectException(APITimeoutException::class);
        $client->request('GET', '/', convert: 'mixed', options: ['timeout' => 0.5])->parse();
    }

    #[DataProvider('transporters')]
    public function testTimeoutLimitsTheOpeningOfAStream(ClientInterface $transporter): void
    {
        $client = $this->client($transporter, [2, self::HEADERS."text/event-stream\r\n\r\n"]);

        $this->expectException(APITimeoutException::class);
        $client->request('GET', '/', headers: ['Accept' => 'text/event-stream'], options: ['timeout' => 0.5]);
    }

    #[DataProvider('transporters')]
    #[WithoutErrorHandler]
    public function testIdleTimeoutLimitsTheWaitForBytesOfAStream(ClientInterface $transporter): void
    {
        $client = $this->client($transporter, [self::HEADERS."text/event-stream\r\n\r\na", 0.8, 'b', 0.8, 'c', 3]);

        $response = $client->request('GET', '/', headers: ['Accept' => 'text/event-stream'], options: ['timeout' => 0.5, 'streamIdleTimeout' => 1.0]);
        $stream = Util::streamIterator($response->getBody(), $response->getRequest());
        $this->assertSame('a', $stream->current());
        $stream->next();
        $this->assertSame('b', $stream->current());
        // A reader that takes longer than the limit does not trip it.
        usleep(1_200_000);
        $stream->next();
        $this->assertSame('c', $stream->current());

        $this->expectException(APITimeoutException::class);
        @$stream->next();
    }

    /** @return array<string,array{ClientInterface}> */
    public static function transporters(): array
    {
        return ['Guzzle' => [new GuzzleClient], 'Symfony' => [new Psr18Client]];
    }

    /**
     * @param list<string> $script
     */
    #[DataProvider('drops')]
    #[WithoutErrorHandler]
    public function testADroppedConnectionIsNotATimeout(ClientInterface $transporter, array $script, string $accept): void
    {
        $client = $this->client($transporter, $script);

        try {
            $response = $client->request('GET', '/', headers: ['Accept' => $accept], convert: 'mixed');
            'application/json' === $accept ? @$response->parse() : @iterator_to_array(Util::bodyIterator($response, $response->getRequest()));
            $this->fail('The drop went unnoticed');
        } catch (APIConnectionException $e) {
            $this->assertNotInstanceOf(APITimeoutException::class, $e);
        }
    }

    /** @return iterable<string,array{ClientInterface,list<string>,string}> */
    public static function drops(): iterable
    {
        foreach (self::transporters() as $name => [$transporter]) {
            yield "{$name}, before a response" => [$transporter, [], 'application/json'];

            yield "{$name}, in a response" => [$transporter, [self::HEADERS."application/json\r\nContent-Length: 2\r\n\r\n["], 'application/json'];

            yield "{$name}, before a stream" => [$transporter, [], 'text/event-stream'];

            yield "{$name}, in a stream" => [$transporter, [self::HEADERS."text/event-stream\r\nContent-Length: 2\r\n\r\na"], 'text/event-stream'];
        }
    }

    /**
     * @param list<string|float> $script what the server sends, and how many seconds it waits in between
     */
    private function client(ClientInterface $transporter, array $script): BaseClient
    {
        $server = proc_open([PHP_BINARY, '-r', <<<'PHP'
            $server = stream_socket_server('tcp://127.0.0.1:0');
            echo stream_socket_get_name($server, false), "\n";
            $conn = stream_socket_accept($server, 30);
            while (!in_array(fgets($conn), ["\r\n", false], true));
            foreach (json_decode($argv[1]) as $step) {
                is_string($step) ? fwrite($conn, $step) : usleep((int) ($step * 1e6));
            }
            PHP, '--', json_encode($script, JSON_THROW_ON_ERROR)], [1 => ['pipe', 'w']], $pipes);
        $this->assertIsResource($server);
        $this->server = $server;

        $options = RequestOptions::with(
            maxRetries: 0,
            transporter: DiscoveredHttpClient::wrap($transporter),
            uriFactory: Psr17FactoryDiscovery::findUriFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
            requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
        );

        return new class(headers: [], baseUrl: 'http://'.trim((string) fgets($pipes[1])), options: $options) extends BaseClient {};
    }
}
