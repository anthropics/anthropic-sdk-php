<?php

declare(strict_types=1);

namespace Tests\Core\SecureFs;

use Anthropic\Core\SecureFs\Entry;
use Anthropic\Core\SecureFs\IfExists;
use Anthropic\Core\SecureFs\IfUnlistable;
use Anthropic\Core\SecureFs\Lookup;
use Anthropic\Core\SecureFs\ReplacedFiles;
use Anthropic\Core\SecureFs\Root;
use Anthropic\Core\SecureFs\SecureFs;
use Anthropic\Core\SecureFs\SecureFsException;
use Anthropic\Core\SecureFs\Stat;
use Anthropic\Core\SecureFs\Stream;
use Anthropic\Core\SecureFs\TreeEntry;
use Anthropic\Core\SecureFs\TrustedPath;
use Anthropic\Core\SecureFs\Verdict;
use PHPUnit\Framework\Assert;

/** Runs one case of cases.json. */
final class RunCase
{
    public static function show(mixed $value): string
    {
        $text = (string) json_encode($value, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);

        return strlen($text) > 300 ? substr($text, 0, 300).'...' : $text;
    }

    public static function hasContent(array $c): bool
    {
        return isset($c['text']) || isset($c['hex']);
    }

    public static function bytesOf(array $c): string
    {
        return str_repeat(isset($c['hex']) ? (string) hex2bin($c['hex']) : ($c['text'] ?? ''), $c['times'] ?? 1);
    }

    public static function expectBytes(string $got, array $want, string $what): void
    {
        $shown = strlen($got).' bytes '.self::show(substr($got, 0, 40));
        Assert::assertTrue(self::bytesOf($want) === $got, $what.': expected '.self::show($want).', got '.$shown);
    }

    public static function modeOf(string $path): string
    {
        clearstatcache();

        return decoct(lstat($path)['mode'] & 07777);
    }

    /** Replaces the placeholder in every string of a case. */
    public static function fill(mixed $value, string $base): mixed
    {
        if (is_string($value)) {
            return str_replace('${BASE}', $base, $value);
        }

        return is_array($value) ? array_map(static fn ($item) => self::fill($item, $base), $value) : $value;
    }

    public static function kindAt(string $at): string
    {
        clearstatcache();
        $st = is_link($at) || file_exists($at) ? lstat($at) : false;

        return false === $st ? 'missing' : match ($st['mode'] & 0170000) {
            0100000 => 'file', 0040000 => 'dir', 0120000 => 'link', default => 'other',
        };
    }

    /** @return list<string> as bytes, sorted by bytes */
    public static function namesIn(string $at): array
    {
        $names = array_values(array_diff((array) scandir($at, SCANDIR_SORT_NONE), ['.', '..']));
        sort($names, SORT_STRING);

        return $names;
    }

    /**
     * Every entry at and below a path: its name, then its kind, mode, and content or link target.
     *
     * @return list<array{string, string}>
     */
    public static function snapshot(string $at, string $shown = '.', array &$out = []): array
    {
        $kind = self::kindAt($at);
        $out[] = [$shown, match ($kind) {
            'missing' => 'missing',
            'link' => 'link '.readlink($at),
            'file' => 'file '.self::modeOf($at).' '.bin2hex((string) file_get_contents($at)),
            default => $kind.' '.self::modeOf($at),
        }];
        if ('dir' === $kind) {
            foreach (self::namesIn($at) as $name) {
                self::snapshot($at.'/'.$name, $shown.'/'.$name, $out);
            }
        }

        return $out;
    }

    public static function makeTempDir(string $prefix): string
    {
        $dir = sys_get_temp_dir().'/'.$prefix.bin2hex(random_bytes(6));
        mkdir($dir, 0755);

        return (string) realpath($dir);
    }

    /** Whatever the modes. */
    public static function removeTree(string $at): void
    {
        clearstatcache();
        if (!is_dir($at) || is_link($at)) {
            unlink($at);

            return;
        }
        chmod($at, 0700);
        foreach (self::namesIn($at) as $name) {
            self::removeTree($at.'/'.$name);
        }
        rmdir($at);
    }

    public static function trusted(array $t): ?TrustedPath
    {
        $at = match (true) {
            isset($t['trust']) => TrustedPath::trust($t['trust']),
            isset($t['fromEnv']) => TrustedPath::fromEnv($t['fromEnv']),
            isset($t['home']) => TrustedPath::home(),
            default => throw new \RuntimeException('unknown trusted path '.self::show($t)),
        };
        foreach ([...$t['child'] ?? [], ...array_map(rawurldecode(...), $t['rawChild'] ?? [])] as $name) {
            $at = $at->child($name);
        }

        return $at;
    }

    /** Makes the call a step describes. */
    public static function call(array $step, ?Root $root, Sandbox $box): mixed
    {
        $at = $step['path'] ?? rawurldecode($step['rawPath'] ?? '');

        switch ($step['call']) {
            case 'trusted-path': return self::trusted($step['trusted']);

            case 'root-at': return Root::at(self::trusted($step['dir']), ReplacedFiles::from($step['replacedFiles']));

            case 'root-ensure':
                return Root::ensure(self::trusted($step['dir']), ReplacedFiles::from($step['replacedFiles']));

            case 'locate':
                $dirs = array_map(self::trusted(...), $step['dirs']);
                [$found, $rest] = Root::locate($dirs, $at, ReplacedFiles::from($step['replacedFiles']));
                if (isset($step['as'])) {
                    $box->roots[$step['as']] = $found;
                }

                return $rest;

            case 'read-secret-file': return SecureFs::readSecretFile(self::trusted($step['file']));

            case 'read-config-file': return SecureFs::readConfigFile(self::trusted($step['file']));

            case 'read-unchecked-file': return SecureFs::readUncheckedFile(self::trusted($step['file']));

            case 'write-secret-file':
                return SecureFs::writeSecretFile(self::trusted($step['file']), self::bytesOf($step));

            case 'open-upload-file':
                $handle = SecureFs::openUploadFile(self::trusted($step['file']));

                try {
                    return stream_get_contents($handle);
                } finally {
                    fclose($handle);
                }

            case 'write-download-file':
                $ifExists = IfExists::from($step['ifExists']);

                return SecureFs::writeDownloadFile(self::trusted($step['file']), [self::bytesOf($step)], $ifExists);

            case 'read': return $root->read($at, $step['maxBytes']);

            case 'read-stream':
                return $root->readStream($at, static fn (int $size, iterable $chunks): array => [
                    'size' => $size,
                    'bytes' => false === ($step['readChunks'] ?? null) ? '' : implode('', [...$chunks]),
                ]);

            case 'stat': return $root->stat($at);

            case 'walk':
                $entries = [];
                $ifUnlistable = IfUnlistable::from($step['ifUnlistable']);
                $visit = static function (Entry $entry) use (&$entries, $step, $box): ?Verdict {
                    $entries[] = $entry;
                    if ($entry->path === ($step['duringAt'] ?? null)) {
                        $box->during($step['during']);
                    }
                    if ($entry->path === ($step['stopAt'] ?? null)) {
                        return Verdict::Stop;
                    }

                    return in_array($entry->path, $step['skipAt'] ?? [], true) ? Verdict::Skip : null;
                };
                $root->walk($at, $ifUnlistable, $step['maxEntries'] ?? null, $step['maxDepth'] ?? null, $visit);

                return $entries;

            case 'write':
                $stream = static function () use ($step, $box): \Generator {
                    yield from $step['chunks'];
                    $box->during($step['during'] ?? []);
                };

                $data = isset($step['chunks']) ? new Stream($stream(), $step['maxBytes']) : self::bytesOf($step);

                return $root->write($at, $data, IfExists::from($step['ifExists']));

            case 'remove': return $root->remove($at);

            case 'remove-tree': return $root->removeTree($at);

            case 'rename': return $root->rename($step['from'], $step['to']);

            case 'write-tree':
                $entries = static function () use ($step, $box): \Generator {
                    foreach ($step['entries'] as $e) {
                        if (isset($e['host']) || isset($e['check'])) {
                            $box->during([$e]);
                        } elseif ('dir' === $e['kind']) {
                            yield TreeEntry::dir($e['path']);
                        } else {
                            yield TreeEntry::file($e['path'], $e['executable'], self::bytesOf($e));
                        }
                    }
                };

                return $root->writeTree($at, $entries(), $step['maxEntries'], $step['maxTotalBytes']);

            case 'ensure-root': return $root->ensureRoot($at);

            case 'create-root': return $root->createRoot($at);

            case 'with-read-only': return $root->withReadOnly(array_map(self::trusted(...), $step['dirs']));

            case 'path-for-subprocess': return $root->pathForSubprocess($at)->value();

            case 'inside-any':
                return SecureFs::insideAny(array_map(self::trusted(...), $step['dirs']))($step['resolved']);

            case 'name-accepted': return null === Lookup::nameProblem($step['name'], $step['windows']);

            case 'same-name':
                $fold = static fn (string $name) => SecureFs::foldName($name, $step['windows']);

                return $fold($step['a']) === $fold($step['b']);

            case 'destroy': return $root->destroy();
        }

        throw new \RuntimeException('unknown call '.self::show($step));
    }

    public static function expectInfo(Entry|Stat $got, array $want, string $what): void
    {
        if (isset($want['size'])) {
            Assert::assertSame($want['size'], $got->size, 'size of '.$what);
        }
        if (isset($want['executable'])) {
            Assert::assertSame($want['executable'], $got->executable, 'executable bit of '.$what);
        }
    }

    public static function expectValue(array $step, mixed $got): void
    {
        $want = $step['expect'];
        if (isset($want['error'])) {
            throw new \RuntimeException('expected '.self::show($want).', but it succeeded with '.self::show($got));
        }
        if (isset($want['absent'])) {
            Assert::assertNull($got, 'absent');

            return;
        }
        if (null === $got && !isset($want['ok'])) {
            throw new \RuntimeException('expected '.self::show($want).', got absent');
        }
        if (isset($want['ok'])) {
            'trusted-path' !== $step['call'] || Assert::assertInstanceOf(TrustedPath::class, $got);
        } elseif (isset($want['root'])) {
            Assert::assertInstanceOf(Root::class, $got);
            Assert::assertSame($want['root'], method_exists($got, 'destroy') ? 'owned' : 'plain', 'kind of root');
        } elseif (isset($want['string'])) {
            Assert::assertSame($want['string'], $got);
        } elseif (isset($want['boolean'])) {
            Assert::assertSame($want['boolean'], $got);
        } elseif (isset($want['stat'])) {
            Assert::assertSame($want['stat']['kind'], $got->kind->value, 'kind');
            self::expectInfo($got, $want['stat'], $step['path']);
        } elseif (isset($want['entries'])) {
            $wanted = array_map(static fn (array $e) => $e['kind'].' '.$e['path'], $want['entries']);
            $found = array_map(static fn (Entry $e) => $e->kind->value.' '.$e->path, $got);
            Assert::assertSame($wanted, $found, 'entries');
            foreach ($want['entries'] as $i => $entry) {
                self::expectInfo($got[$i], $entry, $entry['path']);
            }
        } elseif (self::hasContent($want) || isset($want['size'])) {
            if (isset($want['size'])) {
                Assert::assertSame($want['size'], $got['size'], 'reported size');
            }
            if (self::hasContent($want)) {
                self::expectBytes('read-stream' === $step['call'] ? $got['bytes'] : $got, $want, 'content');
            }
        } else {
            throw new \RuntimeException('unknown expectation '.self::show($want));
        }
    }

    public static function expectError(array $step, SecureFsException $e, Sandbox $box): void
    {
        $want = $step['expect'];
        $message = $e->getMessage();
        Assert::assertSame($want['error'] ?? null, $e->errorCode->value, str_replace($box->base, '<BASE>', $message));
        if (isset($want['errno'])) {
            Assert::assertSame($want['errno'], $e->errno);
        }
        if (isset($want['errorPath'])) {
            Assert::assertSame($want['errorPath'], $e->path);
        }
        if (isset($step['on'])) {
            Assert::assertStringNotContainsString($box->base, $message);
        }
        foreach ($want['messageHas'] ?? [] as $part) {
            Assert::assertStringContainsString($part, $message);
        }
        foreach ($want['messageLacks'] ?? [] as $part) {
            Assert::assertStringNotContainsString($part, $message);
        }
    }

    public static function openDescriptors(): int
    {
        return count((array) scandir('/proc/self/fd'));
    }

    public static function runStep(array $step, Sandbox $box): void
    {
        if (!isset($step['call'])) {
            $box->during([$step]);

            return;
        }
        $root = isset($step['on']) ? $box->roots[$step['on']] : null;

        try {
            $got = self::call($step, $root, $box);
        } catch (SecureFsException $e) {
            self::expectError($step, $e, $box);

            return;
        }
        self::expectValue($step, $got);
        if (isset($step['as']) && $got instanceof Root) {
            $box->roots[$step['as']] = $got;
        }
    }

    public static function runCase(array $c, array $fixtures): void
    {
        $box = new Sandbox;

        try {
            $shared = array_map(static fn (string $name) => $fixtures[$name], $c['fixtures']);
            ['tree' => $tree, 'steps' => $steps, 'after' => $after] = self::fill([
                'tree' => array_merge(...$shared, ...[$c['tree'] ?? []]),
                'steps' => $c['steps'],
                // No case changes anything outside its roots.
                'after' => [...$c['after'] ?? [], ['path' => 'outside', 'is' => 'unchanged']],
            ], $box->base);
            array_map($box->make(...), $tree);
            foreach (array_merge($after, ...array_column($steps, 'check')) as $a) {
                if ('unchanged' === $a['is']) {
                    $box->before[$a['path']] = self::snapshot($box->at($a['path']));
                }
            }
            $openBefore = self::openDescriptors();
            foreach ($steps as $i => $step) {
                try {
                    self::runStep($step, $box);
                } catch (\Throwable $e) {
                    $where = 'step '.($i + 1).' '.self::show($c['steps'][$i]);

                    throw new \RuntimeException($where.': '.$e->getMessage(), previous: $e);
                }
            }
            array_map($box->check(...), $after);
            Assert::assertSame($openBefore, self::openDescriptors(), 'open descriptors');
            Assert::assertSame([], $box->leftoverTempNames(), 'temp names left behind');
        } finally {
            $box->dispose();
        }
    }
}
