<?php

namespace Tests\Core;

use Anthropic\Core\BaseClient;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\ListOf;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
#[CoversNothing]
class UtilTest extends TestCase
{
    #[Test]
    public function testMapRecursive(): void
    {
        $cases = [
            [
                [],
                [],
                static fn ($v) => $v,
            ],
            [
                ['a' => null, 'b' => [null, null], 'c' => ['d' => null, 'e' => 0], 'f' => ['g' => null]],
                ['b' => [null, null], 'c' => ['e' => 0], 'f' => []],
                static fn ($vs) => is_array($vs) && !array_is_list($vs) ? array_filter($vs, callback: static fn ($v) => !is_null($v)) : $vs,
            ],
            [
                ['a' => null, 'b' => 2, 'c' => true, 'd' => [1, 2]],
                ['a' => null, 'b' => '2', 'c' => true, 'd' => ['1', '2']],
                static fn ($v) => is_bool($v) || is_numeric($v) ? Util::strVal($v) : $v,
            ],
        ];

        foreach ($cases as [$input, $expected, $xform]) {
            $actual = Util::mapRecursive($xform, value: $input);
            $this->assertEquals($expected, $actual);
        }
    }

    #[Test]
    public function testStrValKeepsTheFractionOfASecondOfADateTime(): void
    {
        $cases = [
            ['2026-11-01T12:00:00Z', '2026-11-01T12:00:00+00:00'],
            ['2026-11-01T12:00:00.123456Z', '2026-11-01T12:00:00.123456+00:00'],
            ['2026-11-01T00:00:00.5+02:00', '2026-11-01T00:00:00.500000+02:00'],
        ];

        foreach ($cases as [$dateTime, $expected]) {
            $this->assertSame($expected, Util::strVal(new \DateTimeImmutable($dateTime)));
        }
    }

    #[Test]
    public function testRemoveNulls(): void
    {
        $this->assertSame(['b' => 0, 'c' => ['d' => null]], Util::removeNulls(['a' => null, 'b' => 0, 'c' => ['d' => null]]));
        $this->assertSame(['a' => null], Util::removeNulls(['a' => null, 'b' => null], except: ['a']));
    }

    #[Test]
    public function testDigTreatsAFunctionNameAsAKey(): void
    {
        $this->assertSame(1, Util::dig(['strrev' => 1], key: 'strrev'));
        $this->assertNull(Util::dig(['a' => 1], key: 'strrev'));
    }

    #[Test]
    public function testJoinUri(): void
    {
        $factory = Psr17FactoryDiscovery::findUriFactory();
        $base = $factory->createUri('http://localhost');
        $cases = [
            [
                '',
                [],
                'http://localhost',
            ],
            [
                'dog',
                [],
                'http://localhost/dog',
            ],
            [
                '',
                ['dog' => 'dog'],
                'http://localhost?dog=dog',
            ],
            [
                '',
                ['dog' => ['dog']],
                'http://localhost?dog[]=dog',
            ],
            [
                '',
                ['dog' => [true, false]],
                'http://localhost?dog[]=true&dog[]=false',
            ],
            [
                '',
                ['dog' => ['dog' => ['dog']]],
                'http://localhost?dog[dog][]=dog',
            ],
        ];

        foreach ($cases as [$path, $query, $output]) {
            $expected = $factory->createUri($output);
            $actual = Util::joinUri($base, path: $path, query: $query);
            $this->assertEquals($expected, $actual);
        }
    }

    #[Test]
    public function testJoinUriResolvesPathsAgainstBase(): void
    {
        $factory = Psr17FactoryDiscovery::findUriFactory();
        $base = $factory->createUri('http://localhost/prefix');
        $cases = [
            ['model/vendor.model-v1:0/invoke', 'http://localhost/prefix/model/vendor.model-v1:0/invoke'],
            ['dog?cat=meow#tail', 'http://localhost/prefix/dog?cat=meow'],
            ['/dog', 'http://localhost/prefix/dog'],
            ['https://example.com/absolute/path?dog=woof', 'https://example.com/absolute/path?dog=woof'],
            ['//example.com/absolute/path', 'http://localhost/prefix/example.com/absolute/path'],
        ];

        foreach ($cases as [$path, $output]) {
            $expected = $factory->createUri($output);
            $actual = Util::joinUri($base, path: $path);
            $this->assertEquals($expected, $actual);
        }
    }

    #[Test]
    public function testParsePathEscapesOnlyCharactersUnsafeInAPathSegment(): void
    {
        $cases = [
            ['a@b+c&d:e', 'a@b+c&d:e'],
            ['!$\'()*,;=', '!$\'()*,;='],
            ['a/b?c#d%e f', 'a%2Fb%3Fc%23d%25e%20f'],
            ['%3A%40', '%253A%2540'],
        ];

        foreach ($cases as [$value, $output]) {
            $this->assertSame('cards/'.$output, Util::parsePath(['cards/%1$s', $value]));
        }
    }

    #[Test]
    public function testParsePathRejectsDotSegments(): void
    {
        $this->assertSame('cards/..%2Fsecrets', Util::parsePath(['cards/%1$s', '../secrets']));
        $this->assertSame('cards/%252e%252e', Util::parsePath(['cards/%1$s', '%2e%2e']));
        $this->assertSame('cards/a;b', Util::parsePath(['cards/%1$s', 'a;b']));
        $this->assertSame('cards/...;x', Util::parsePath(['cards/%1$s', '...;x']));

        foreach ([['cards/%1$s', '.'], ['cards/%1$s', '..'], ['cards/%1$s/items', '..'], ['cards/%1$s?beta=true', '..'], ['cards/%1$s#top', '..'], ['cards/%1$s', '..;x'], ['cards/%1$s', '.;x'], ['cards/%1$s', '..;']] as $path) {
            try {
                Util::parsePath($path);
                $this->fail('Expected a dot segment to be rejected: '.json_encode($path));
            } catch (\InvalidArgumentException) {
            }
        }
    }

    #[Test]
    public function testParsePathRejectsEmptyValues(): void
    {
        $this->assertSame('cards/0', Util::parsePath(['cards/%1$s', '0']));
        $this->assertSame('cards/a;', Util::parsePath(['cards/%1$s', 'a;']));

        foreach ([['cards/%1$s', ''], ['cards/%1$s', null], ['cards/%1$s/items', ''], ['cards/%1$s%2$s', '', 'x'], ['cards/%1$s', ';x'], ['cards/%1$s', ';']] as $path) {
            try {
                // @phpstan-ignore argument.type
                Util::parsePath($path);
                $this->fail('Expected an empty value to be rejected: '.json_encode($path));
            } catch (\InvalidArgumentException) {
            }
        }
    }

    #[Test]
    public function testMergeBodyStdClassBaseWithArrayExtra(): void
    {
        $body = (object) ['model' => 'model-x', 'max_tokens' => 1];
        $actual = Util::mergeBody($body, extraBody: ['max_tokens' => 2, 'extra' => 'yes']);

        $this->assertSame(
            ['model' => 'model-x', 'max_tokens' => 2, 'extra' => 'yes'],
            $actual,
        );
    }

    #[Test]
    public function testMergeBodyStdClassExtraIntoArrayBase(): void
    {
        $actual = Util::mergeBody(['a' => 1], extraBody: (object) ['b' => 2]);

        $this->assertSame(['a' => 1, 'b' => 2], $actual);
    }

    #[Test]
    public function testMergeBodyKeepsNumericStringKeys(): void
    {
        $actual = Util::mergeBody(['2024' => 'a', 'x' => 1], extraBody: ['2025' => 'b', 'x' => 2]);

        $this->assertSame(['2024' => 'a', 'x' => 2, '2025' => 'b'], $actual);
        $this->assertSame('{"2024":"a","x":2,"2025":"b"}', json_encode($actual));
    }

    #[Test]
    public function testMergeBodyNullBaseTakesExtras(): void
    {
        $this->assertSame(['a' => 1], Util::mergeBody(null, extraBody: ['a' => 1]));
    }

    #[Test]
    public function testMergeBodyListBaseUntouched(): void
    {
        $body = [1, 2, 3];

        $this->assertSame($body, Util::mergeBody($body, extraBody: ['a' => 1]));
    }

    #[Test]
    public function testMergeBodyEmptyOrNullExtraIsNoOp(): void
    {
        $body = ['a' => 1];

        $this->assertSame($body, Util::mergeBody($body, extraBody: []));
        $this->assertSame($body, Util::mergeBody($body, extraBody: null));
    }

    #[Test]
    public function testPrettyEncodeJsonKeepsSlashes(): void
    {
        $this->assertSame('"https://example.com/a"', Util::prettyEncodeJson('https://example.com/a'));
    }

    #[Test]
    public function testDecodeLinesGivesTheSameLinesHoweverTheTextIsSplit(): void
    {
        $text = "one\n\ntwo\r\nlast";

        foreach ([1, 2, 3, 100] as $size) {
            $chunks = new \ArrayIterator(str_split($text, $size));
            $lines = iterator_to_array(Util::decodeLines($chunks), preserve_keys: false);

            $this->assertSame(['one', '', "two\r", 'last'], $lines, "chunks of {$size}");
        }
    }

    #[Test]
    public function testGetenvFromGlobalEnv(): void
    {
        $_ENV[__FUNCTION__] = __FUNCTION__;

        try {
            $this->assertSame(__FUNCTION__, Util::getenv(__FUNCTION__));
        } finally {
            unset($_ENV[__FUNCTION__]);
        }
    }

    #[Test]
    public function testGetenvAfterPutEnv(): void
    {
        putenv(__FUNCTION__.'='.__FUNCTION__);

        try {
            $this->assertSame(__FUNCTION__, Util::getenv(__FUNCTION__));
        } finally {
            putenv(__FUNCTION__);
        }
    }

    #[Test]
    public function testGetenvThrowsWithMessageForInvalidEnv(): void
    {
        $_ENV[__FUNCTION__] = 123;

        $this->expectException(\InvalidArgumentException::class);

        try {
            Util::getenv(__FUNCTION__);
        } finally {
            unset($_ENV[__FUNCTION__]);
        }
    }

    #[Test]
    public function testWithSetHeadersTrimsACredential(): void
    {
        $cases = [
            ["Bearer made-up-secret\n", 'Bearer made-up-secret'],
            ["Bearer made-up-secret\r", 'Bearer made-up-secret'],
            ["Bearer made-up-secret\r\n", 'Bearer made-up-secret'],
            ["Bearer \r\n    made-up-secret\r\n  ", 'Bearer made-up-secret'],
            ['Bearer  made-up  secret', 'Bearer  made-up  secret'],
        ];

        foreach ($cases as [$value, $sent]) {
            $request = Util::withSetHeaders(new Request('GET', 'http://localhost'), headers: ['Authorization' => $value]);

            $this->assertSame($sent, $request->getHeaderLine('Authorization'));
        }
    }

    #[Test]
    public function testWithSetHeadersLeavesAnInvalidCredentialOutOfTheException(): void
    {
        foreach (["\n", "\r", "\0"] as $character) {
            try {
                Util::withSetHeaders(new Request('GET', 'http://localhost'), headers: ['Authorization' => "Bearer made-up-secret{$character}more"]);
                $this->fail('Expected the credential to be rejected: '.json_encode($character));
            } catch (\InvalidArgumentException $e) {
                $this->assertStringNotContainsString('made-up', (string) $e);
                $this->assertStringContainsString('`Authorization` header', $e->getMessage());
            }
        }
    }

    #[Test]
    public function testStreamedBodyThatCannotBeReadRaisesConnectionException(): void
    {
        $failure = new \RuntimeException('Unable to read from stream');
        $body = FnStream::decorate(Utils::streamFor('abc'), [
            'eof' => static fn () => false,
            'read' => static fn () => throw $failure,
        ]);

        try {
            iterator_to_array($this->streamed(new Response(200, [], $body)), preserve_keys: false);
            $this->fail('Expected the connection exception');
        } catch (APIConnectionException $e) {
            $this->assertSame($failure, $e->getPrevious());
        }
    }

    #[Test]
    public function testStreamedBodyThatDoesNotReadTheNetworkRaisesItsOwnException(): void
    {
        $failure = new \RuntimeException('no');
        $body = Utils::streamFor(static fn () => throw $failure, ['metadata' => ['reads_network' => false]]);

        $this->expectExceptionObject($failure);
        iterator_to_array($this->streamed(new Response(200, [], $body)), preserve_keys: false);
    }

    #[Test]
    public function testBodyThatCannotBeReadRaisesConnectionException(): void
    {
        $cases = [
            'JSON' => [200, 'application/json', 'mixed'],
            'file' => [200, 'application/json', 'binary'],
        ];

        foreach ($cases as $name => [$status, $type, $convert]) {
            $failure = new \RuntimeException('Unable to read from stream');
            $body = FnStream::decorate(Utils::streamFor('abc'), [
                'eof' => static fn () => false,
                'read' => static fn () => throw $failure,
                'getContents' => static fn () => throw $failure,
                '__toString' => static fn () => throw $failure,
            ]);
            $thrown = null;

            try {
                $parsed = $this->parsed(new Response($status, ['Content-Type' => $type], $body), $convert);
                if ($parsed instanceof \Iterator) {
                    iterator_to_array($parsed, preserve_keys: false);
                }
            } catch (\Exception $e) {
                $thrown = $e;
            }

            $this->assertInstanceOf(APIConnectionException::class, $thrown, $name);
        }
    }

    #[Test]
    public function testEmptyBodyOfAValueRaisesConnectionException(): void
    {
        foreach ([['Content-Type' => 'application/json'], []] as $headers) {
            try {
                $this->parsed(new Response(200, $headers), new ListOf('string'));
                $this->fail('Expected the connection exception');
            } catch (APIConnectionException) {
            }
        }

        $this->assertNull($this->parsed(new Response(200), 'null'));
    }

    #[Test]
    public function testStreamedBodyShorterThanDeclaredRaisesConnectionException(): void
    {
        $read = '';
        $thrown = null;

        try {
            foreach ($this->streamed(new Response(200, ['Content-Length' => '10'], 'abc')) as $chunk) {
                $read .= $chunk;
            }
        } catch (APIConnectionException $e) {
            $thrown = $e;
        }

        $this->assertNotNull($thrown);
        $this->assertSame('abc', $read);
    }

    #[Test]
    public function testWholeStreamedBodyEndsCleanly(): void
    {
        $cases = [
            'as long as declared' => ['Content-Length' => '3'],
            'no declared length' => [],
            'declared length of the encoded body' => ['Content-Length' => '10', 'Content-Encoding' => 'gzip'],
        ];

        foreach ($cases as $name => $headers) {
            $chunks = iterator_to_array($this->streamed(new Response(200, $headers, 'abc')), preserve_keys: false);

            $this->assertSame('abc', implode('', $chunks), $name);
        }
    }

    /**
     * @return \Iterator<string> the body of `$response`, as a client's caller gets it
     */
    private function streamed(Response $response): \Iterator
    {
        $chunks = $this->parsed($response, 'mixed');
        $this->assertInstanceOf(\Iterator::class, $chunks);

        // @phpstan-ignore-next-line return.type
        return $chunks;
    }

    private function parsed(Response $response, Converter|string $convert): mixed
    {
        $transporter = new MockClient;
        $transporter->addResponse($response);
        $options = RequestOptions::with(
            transporter: $transporter,
            uriFactory: Psr17FactoryDiscovery::findUriFactory(),
            requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
        );
        $client = new class(headers: [], baseUrl: 'http://localhost', options: $options) extends BaseClient {};

        return $client->request('GET', '/', convert: $convert)->parse();
    }
}
