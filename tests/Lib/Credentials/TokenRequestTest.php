<?php

declare(strict_types=1);

namespace Tests\Lib\Credentials;

use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Lib\Credentials\TokenRequest;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * @internal
 */
#[CoversNothing]
final class TokenRequestTest extends TestCase
{
    #[DataProvider('droppedBeforeAnErrorStatus')]
    public function testDroppedConnectionRaisesConnectionException(\Exception|ResponseInterface $result, \Exception $dropped): void
    {
        try {
            self::send($result);
            $this->fail('Expected APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertSame('Anthropic API Connection Error'.PHP_EOL.'Token request failed: '.$dropped->getMessage(), $e->getMessage());
            $this->assertSame($dropped, $e->getPrevious());
        }
    }

    /** @return iterable<string, array{\Exception|ResponseInterface, \Exception}> */
    public static function droppedBeforeAnErrorStatus(): iterable
    {
        $dropped = new RequestException('Empty reply from server', new Request('POST', '/'));

        yield 'before the status' => [$dropped, $dropped];

        $dropped = new RequestException('Transfer closed', new Request('POST', '/'), new Response(200, body: '{"access_'));

        yield 'inside the body, which the client reads' => [$dropped, $dropped];

        $dropped = new \RuntimeException('Unable to read from stream');

        yield 'inside the body, which the client leaves unread' => [new Response(200, body: self::unreadable($dropped)), $dropped];
    }

    #[DataProvider('droppedAfterAnErrorStatus')]
    public function testErrorStatusOutlivesADroppedConnection(\Exception|ResponseInterface $result): void
    {
        $this->assertSame([401, ''], self::send($result));
    }

    /** @return iterable<string, array{\Exception|ResponseInterface}> */
    public static function droppedAfterAnErrorStatus(): iterable
    {
        yield 'the client reads the body' => [new RequestException('Transfer closed', new Request('POST', '/'), new Response(401, body: '{"error":"inv'))];

        yield 'the client leaves the body unread' => [new Response(401, body: self::unreadable(new \RuntimeException('Unable to read from stream')))];
    }

    public function testConnectionExceptionHasNoSecrets(): void
    {
        try {
            self::send(new RequestException('Empty reply from server', new Request('POST', '/')), 'https://user:pw-dummy@gw.invalid/v1/oauth/token');
            $this->fail('Expected APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertSame('https://gw.invalid/v1/oauth/token', (string) $e->request->getUri());
            $this->assertSame('', (string) $e->request->getBody());
        }
    }

    /** @return array{int, string} */
    private static function send(\Exception|ResponseInterface $result, string $url = 'https://gw.invalid/v1/oauth/token'): array
    {
        $httpClient = new class($result) implements ClientInterface {
            public function __construct(private \Exception|ResponseInterface $result) {}

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                return $this->result instanceof ResponseInterface ? $this->result : throw $this->result;
            }
        };

        return TokenRequest::send($httpClient, new Request('POST', $url, body: '{"refresh_token":"rt_dummy"}'), new HttpFactory, 'Token request failed');
    }

    private static function unreadable(\RuntimeException $dropped): StreamInterface
    {
        return FnStream::decorate(Utils::streamFor(), ['__toString' => static fn () => throw $dropped]);
    }
}
