<?php

declare(strict_types=1);

namespace Tests\Core\SecureFs;

use Anthropic\Core\SecureFs\Root;
use PHPUnit\Framework\Assert;

/** The temp directory of one case, and what the runner itself does to the disk. */
final class Sandbox
{
    private const TEMP_NAME = '/\A\.secure-fs-tmp-[0-9a-f]{16}\z/';

    public readonly string $base;

    /** @var array<string, Root> */
    public array $roots = [];

    /** @var array<string, true> temp names the case itself put there */
    public array $planted = [];

    /** @var array<string, list<array{string, string}>> */
    public array $before = [];

    /** @var array{array<string, string>, array<string, mixed>} the environment as the case found it */
    private readonly array $env;

    public function __construct()
    {
        $this->base = RunCase::makeTempDir('secure-fs-');
        $this->env = [getenv(), $_ENV];
    }

    public function at(string $relative): string
    {
        return $this->base.'/'.$relative;
    }

    public function make(array $entry): void
    {
        $at = $this->at(isset($entry['rawPath']) ? rawurldecode($entry['rawPath']) : $entry['path']);
        is_dir(dirname($at)) || mkdir(dirname($at), 0755, true);
        if (isset($entry['path']) && 1 === preg_match(self::TEMP_NAME, basename($entry['path']))) {
            $this->planted['./'.$entry['path']] = true;
        }
        if ('link' === $entry['kind']) {
            // PHP's own symlink refuses a target that ends in a separator.
            $byShell = 'ln -sn -- '.escapeshellarg($entry['target']).' '.escapeshellarg($at);
            str_ends_with($entry['target'], '/') ? exec($byShell) : symlink($entry['target'], $at);

            return;
        }
        if ('hard-link' === $entry['kind']) {
            link($this->at($entry['target']), $at);

            return;
        }
        match ($entry['kind']) {
            'dir' => is_dir($at) || mkdir($at),
            'file' => file_put_contents($at, RunCase::bytesOf($entry)),
            'fifo' => posix_mkfifo($at, 0644),
            default => throw new \RuntimeException('unknown kind '.RunCase::show($entry)),
        };
        chmod($at, (int) octdec($entry['mode'] ?? ('dir' === $entry['kind'] ? '755' : '644')));
    }

    public function host(array $step): void
    {
        // The module looks there first.
        unset($_ENV[$step['name'] ?? '']);
        match ($step['host']) {
            'add' => array_map($this->make(...), $step['entries']),
            'remove' => RunCase::removeTree($this->at($step['path'])),
            'rename' => rename($this->at($step['from']), $this->at($step['to'])),
            'chmod' => chmod($this->at($step['path']), (int) octdec($step['mode'])),
            'umask' => umask((int) octdec($step['mode'])),
            'set-env' => putenv($step['name'].'='.$step['value']),
            'unset-env' => putenv($step['name']),
            default => throw new \RuntimeException('unknown host step '.RunCase::show($step)),
        };
    }

    /** What the runner's own code does in the middle of a call. */
    public function during(array $steps): void
    {
        foreach ($steps as $step) {
            isset($step['host']) ? $this->host($step) : array_map($this->check(...), $step['check']);
        }
    }

    public function check(array $a): void
    {
        $at = $this->at($a['path']);
        $what = $a['path'].' is '.$a['is'];
        if ('unchanged' === $a['is']) {
            Assert::assertSame($this->before[$a['path']], RunCase::snapshot($at), $what);

            return;
        }
        Assert::assertSame($a['is'], RunCase::kindAt($at), $what);
        if (isset($a['mode'])) {
            Assert::assertSame($a['mode'], RunCase::modeOf($at), 'mode of '.$a['path']);
        }
        if (RunCase::hasContent($a)) {
            RunCase::expectBytes((string) file_get_contents($at), $a, 'content of '.$a['path']);
        }
        if (isset($a['names'])) {
            Assert::assertSame($a['names'], RunCase::namesIn($at), 'names in '.$a['path']);
        }
        if (isset($a['target'])) {
            Assert::assertSame($a['target'], readlink($at), 'target of '.$a['path']);
        }
    }

    /** @return list<string> */
    public function leftoverTempNames(): array
    {
        return array_values(array_filter(
            array_column(RunCase::snapshot($this->base), 0),
            fn (string $name) => 1 === preg_match(self::TEMP_NAME, basename($name)) && !isset($this->planted[$name]),
        ));
    }

    public function dispose(): void
    {
        @RunCase::removeTree($this->base);
        // A tree that a removal refused is too deep for a call by path.
        is_dir($this->base) && exec('rm -rf '.escapeshellarg($this->base));
        [$env, $_ENV] = $this->env;
        array_map(putenv(...), array_keys(array_diff_key(getenv(), $env)));
        foreach (array_diff_assoc($env, getenv()) as $name => $value) {
            putenv($name.'='.$value);
        }
    }
}
