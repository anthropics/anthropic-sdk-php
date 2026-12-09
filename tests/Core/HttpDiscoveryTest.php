<?php

declare(strict_types=1);

namespace Tests\Core;

use Anthropic\Client;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Http\Discovery\ClassDiscovery;
use Http\Discovery\Exception\NotFoundException;
use Http\Discovery\Strategy\DiscoveryStrategy;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;

/**
 * @internal
 *
 * @coversNothing
 */
class HttpDiscoveryTest extends TestCase
{
    /** @var string[] */
    private array $originalStrategies;

    protected function setUp(): void
    {
        $this->originalStrategies = [...ClassDiscovery::getStrategies()];
    }

    protected function tearDown(): void
    {
        ClassDiscovery::setStrategies($this->originalStrategies);
    }

    public function testMissingClientErrorNamesTheFix(): void
    {
        ClassDiscovery::setStrategies([]);

        try {
            new Client(apiKey: 'my-anthropic-api-key');
            $this->fail('Expected '.NotFoundException::class);
        } catch (NotFoundException $e) {
            $this->assertStringContainsString('composer require guzzlehttp/guzzle', $e->getMessage());
            $this->assertInstanceOf(NotFoundException::class, $e->getPrevious());
        }
    }

    public function testTimeoutIsOnlyForTheDiscoveredClient(): void
    {
        $handler = new MockHandler(array_fill(0, 4, new Response(204)));
        DiscoverClient::$client = new GuzzleClient(['handler' => $handler]);
        ClassDiscovery::prependStrategy(DiscoverClient::class);
        $timeout = static function (Client $client, ?float $timeout = null) use ($handler): mixed {
            $client->request('GET', '/', options: ['timeout' => $timeout]);

            return $handler->getLastOptions()['timeout'];
        };

        $this->assertEquals(600, $timeout(new Client(
            apiKey: 'my-anthropic-api-key'
        )));
        $this->assertEquals(4, $timeout(new Client(
            requestOptions: ['timeout' => 4],
            apiKey: 'my-anthropic-api-key',
        )));
        $this->assertEquals(5, $timeout(new Client(
            apiKey: 'my-anthropic-api-key'
        ), 5));

        $passed = new GuzzleClient(['handler' => $handler, 'timeout' => 6]);
        $this->assertEquals(6, $timeout(new Client(
            requestOptions: ['transporter' => $passed],
            apiKey: 'my-anthropic-api-key',
        )));
    }

    #[DataProvider('timeoutsThatCannotWork')]
    public function testTimeoutThatCannotWorkThrows(\Closure $call): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $call();
    }

    /** @return iterable<string,array{\Closure}> */
    public static function timeoutsThatCannotWork(): iterable
    {
        $passed = new GuzzleClient;

        yield 'client timeout' => [static fn () => new Client(
            requestOptions: ['transporter' => $passed, 'timeout' => 5],
            apiKey: 'my-anthropic-api-key',
        )];

        yield 'client idle timeout' => [static fn () => new Client(
            requestOptions: ['transporter' => $passed, 'streamIdleTimeout' => 5],
            apiKey: 'my-anthropic-api-key',
        )];

        yield 'request timeout' => [static fn () => (new Client(
            requestOptions: ['transporter' => $passed],
            apiKey: 'my-anthropic-api-key',
        ))->request('GET', '/', options: ['timeout' => 5])];

        yield 'streaming transporter' => [static fn () => new Client(
            requestOptions: ['streamingTransporter' => $passed, 'timeout' => 5],
            apiKey: 'my-anthropic-api-key',
        )];

        yield 'discovered client of another kind' => [static function (): void {
            DiscoverClient::$client = new MockClient;
            ClassDiscovery::prependStrategy(DiscoverClient::class);
            new Client(
                requestOptions: ['timeout' => 5],
                apiKey: 'my-anthropic-api-key',
            );
        }];
    }
}

/**
 * @internal
 */
final class DiscoverClient implements DiscoveryStrategy
{
    public static ClientInterface $client;

    /**
     * @param string $type
     *
     * @return list<array{class: \Closure, condition: class-string}>
     */
    public static function getCandidates($type): array
    {
        return ClientInterface::class === $type ? [['class' => static fn () => self::$client, 'condition' => ClientInterface::class]] : [];
    }
}
