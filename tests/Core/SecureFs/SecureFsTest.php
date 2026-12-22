<?php

namespace Tests\Core\SecureFs;

use Anthropic\Core\SecureFs\Entry;
use Anthropic\Core\SecureFs\ErrorCode;
use Anthropic\Core\SecureFs\IfExists;
use Anthropic\Core\SecureFs\IfUnlistable;
use Anthropic\Core\SecureFs\Lookup;
use Anthropic\Core\SecureFs\Os;
use Anthropic\Core\SecureFs\ReplacedFiles;
use Anthropic\Core\SecureFs\Root;
use Anthropic\Core\SecureFs\SecureFs;
use Anthropic\Core\SecureFs\SecureFsException;
use Anthropic\Core\SecureFs\SubprocessPath;
use Anthropic\Core\SecureFs\TreeEntry;
use Anthropic\Core\SecureFs\TrustedPath;
use Anthropic\Core\SecureFs\Verdict;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

// The module calls these functions unqualified, so a function of that name in its namespace is called instead.
foreach ([
    'chmod', 'fopen', 'fread', 'fstat', 'fsync', 'function_exists', 'fwrite', 'is_dir', 'is_writable', 'link', 'lstat',
    'mkdir', 'opendir', 'posix_geteuid', 'posix_mknod', 'readlink', 'realpath', 'rename', 'rmdir', 'scandir', 'stat',
    'symlink', 'touch', 'unlink',
] as $op) {
    $body = 'return \\'.SecureFsTest::class.'::call("'.$op.'", $args);';
    eval('namespace Anthropic\Core\SecureFs; function '.$op.'(mixed ...$args): mixed { '.$body.' }');
}

/**
 * @internal
 */
#[CoversNothing]
class SecureFsTest extends TestCase
{
    /** @var bool|null what Lookup::$anchoring is for every test. SecureFsPortableTest runs them all once more. */
    protected const ANCHORING = null;

    private const TEMP_PREFIX = '.secure-fs-tmp-';

    /**
     * Runs right before each file system call of the module, and is given the call's name, its path and its number.
     * It can change the disk. What it returns is returned in place of making the call, unless that is null.
     *
     * @var (\Closure(string, string, int): mixed)|null
     */
    private static ?\Closure $before = null;

    private static int $calls = 0;

    private int $umask;

    private Sandbox $box;

    private string $base;

    private Root $root;

    protected function setUp(): void
    {
        parent::setUp();

        // The tests need fifos, mode bits, /proc and names that are not UTF-8.
        if ('Linux' !== PHP_OS_FAMILY) {
            $this->markTestSkipped('only on Linux');
        }
        // The modes the module sets must not depend on it.
        $this->umask = umask(0);
        Lookup::$anchoring = static::ANCHORING;
        $this->box = new Sandbox;
        $this->base = $this->box->base;
        mkdir($this->base.'/root/d', 0755, true);
        file_put_contents($this->base.'/root/d/f', 'inside');
        file_put_contents($this->base.'/root/a.txt', 'A');
        $this->root = Root::at($this->at('root'), ReplacedFiles::KeepPermissions);
    }

    protected function tearDown(): void
    {
        // It also runs after a skip in setUp.
        if (isset($this->umask)) {
            umask($this->umask);
            $this->box->dispose();
        }
        Lookup::$anchoring = null;

        parent::tearDown();
    }

    /**
     * @param callable-string $op
     * @param list<mixed> $args
     */
    public static function call(string $op, array $args): mixed
    {
        $path = is_string($args[0] ?? null) ? $args[0] : '';

        return (null === self::$before ? null : (self::$before)($op, $path, ++self::$calls)) ?? $op(...$args);
    }

    /**
     * @param array{name: string, requires?: list<string>} $case
     * @param array<string, mixed> $fixtures
     */
    #[Test]
    #[DataProvider('cases')]
    public function testCase(array $case, array $fixtures): void
    {
        $unmet = [
            'nanosecond-times',
            ...(0 === posix_geteuid() ? ['not-root-user'] : []),
            ...(false === static::ANCHORING ? ['anchored-lookup', 'anchored-times'] : ['portable-lookup']),
        ];
        foreach (array_intersect($case['requires'] ?? [], $unmet) as $need) {
            $this->markTestSkipped('needs '.$need);
        }
        // One broken open of a fifo blocks for ever. The signal ends the open, and the case fails.
        pcntl_async_signals(true);
        pcntl_signal(SIGALRM, static fn () => throw new \RuntimeException('the case took more than 60 seconds'), false);
        pcntl_alarm(60);

        try {
            RunCase::runCase($case, $fixtures);
        } finally {
            pcntl_alarm(0);
        }
    }

    /** @return iterable<string, array{array<string, mixed>, array<string, mixed>}> */
    public static function cases(): iterable
    {
        /** @var array{cases: list<array{name: string}>, fixtures: array<string, mixed>} $table */
        $table = json_decode((string) file_get_contents(__DIR__.'/cases.json'), true, flags: JSON_THROW_ON_ERROR);
        foreach ($table['cases'] as $case) {
            yield $case['name'] => [$case, $table['fixtures']];
        }
    }

    #[Test]
    public function testAConfigFileThatTheRootUserOwnsIsRead(): void
    {
        $st = @stat('/etc/hostname');
        if (false === $st || 0100000 !== ($st['mode'] & 0170022) || 0 !== $st['uid']) {
            $this->markTestSkipped('no /etc/hostname that only the root user can write');
        }

        $bytes = SecureFs::readConfigFile(TrustedPath::trust('/etc/hostname'));

        $this->assertSame(file_get_contents('/etc/hostname'), $bytes);
    }

    #[Test]
    #[DataProvider('readers')]
    public function testAConfigFileThatSomeoneElseOwns(int $reader, string $expected): void
    {
        if (0 === posix_geteuid() && 0 !== $reader) {
            $this->markTestSkipped('a file that the root user owns is fine for everyone');
        }
        file_put_contents($this->base.'/config', '');
        chmod($this->base.'/config', 0644);
        $asReader = static fn (string $op) => 'posix_geteuid' === $op ? $reader : null;

        $outcome = self::outcome(fn () => SecureFs::readConfigFile($this->at('config')), $asReader);

        $this->assertSame($expected, $outcome);
    }

    /** @return iterable<string, array{int, string}> */
    public static function readers(): iterable
    {
        return ['another user' => [posix_geteuid() + 1, 'insecure-permissions'], 'the root user' => [0, 'ok']];
    }

    #[Test]
    public function testANotFoundThatTheCallbackOfReadStreamThrowsDoesNotMeanThatThereIsNoFile(): void
    {
        $thrown = new SecureFsException(ErrorCode::NotFound, 'elsewhere');

        try {
            $this->root->readStream('a.txt', static fn () => throw $thrown);
        } catch (SecureFsException $caught) {
        }

        $this->assertSame($thrown, $caught ?? null);
    }

    #[Test]
    public function testWhatPathForSubprocessReturnsIsNoTrustedPath(): void
    {
        $found = $this->root->pathForSubprocess('');

        $this->assertSame($this->base.'/root', $found->value());
        $this->assertTrue((new \ReflectionMethod(SubprocessPath::class, '__construct'))->isPrivate());
        foreach ([
            static fn () => Root::at($found, ReplacedFiles::OwnerOnly), // @phpstan-ignore argument.type
            fn () => Root::locate([$this->at('root'), $found], 'a', ReplacedFiles::OwnerOnly), // @phpstan-ignore argument.type
        ] as $call) {
            try {
                $call();
                $this->fail('a SubprocessPath was taken for a TrustedPath');
            } catch (\TypeError) {
            }
        }
    }

    #[Test]
    public function testReadOnlyAPathThroughALinkWhoseTargetIsNotValidUtf8RefusesEveryChange(): void
    {
        symlink('./', $this->base."/root/\xc3\x28");
        symlink("\xc3\x28", $this->base.'/root/to-odd');
        $guarded = $this->root->withReadOnly([$this->at('root/to-odd')]);

        $outcomes = [
            self::outcome(static fn () => $guarded->write('unrelated', 'X', IfExists::Replace)),
            self::outcome(static fn () => $guarded->ensureRoot('unrelated')),
            self::outcome(static fn () => $guarded->read('a.txt', 1000)),
            self::outcome(static fn () => $guarded->read('to-odd/a.txt', 1000)),
            // A string holds any bytes here, so the link is followed.
            self::outcome(fn () => SecureFs::insideAny([$this->at('root/to-odd')])),
        ];

        $this->assertSame(['read-only', 'read-only', 'ok', 'invalid-path', 'ok'], $outcomes);
        $this->assertFileDoesNotExist($this->base.'/root/unrelated');
        $this->assertTrue(SecureFs::insideAny([$this->at("\xffABC")])($this->base."/\xffabc/x"));
    }

    /** By path the OS refuses, one byte later. */
    #[Test]
    #[DataProvider('depths')]
    public function testAHostPathThatIsTooLongForFopenIsRefusedAndStays(int $bytes, string $read, string $removed): void
    {
        $this->onTheAnchoredLookupOnly();
        $names = ['deep'];
        for ($left = $bytes - strlen($this->base.'/root/deep'); $left > 0; $left -= strlen('/'.end($names))) {
            // No name is longer than 255 bytes.
            $names[] = str_repeat('n', $left > 256 ? 128 : $left - 1);
        }
        $here = (string) getcwd();
        // Down by chdir, because no call takes a path that long.
        chdir($this->base.'/root');
        foreach ($names as $name) {
            mkdir($name);
            chdir($name);
        }
        chdir($here);
        $open = RunCase::openDescriptors();

        $outcomes = [
            self::outcome(fn () => $this->root->read(implode('/', $names), 1000)),
            self::outcome(fn () => $this->root->removeTree('deep')),
        ];

        $this->assertSame([[$read, $removed], $open], [$outcomes, RunCase::openDescriptors()]);
        $this->assertSame('ok' !== $removed, is_dir($this->base.'/root/deep'));
    }

    /** @return iterable<string, array{int, string, string}> */
    public static function depths(): iterable
    {
        return [
            'as long as fopen takes' => [PHP_MAXPATHLEN - 2, 'not-a-file', 'ok'],
            'one byte more' => [PHP_MAXPATHLEN - 1, 'invalid-path', 'invalid-path'],
        ];
    }

    #[Test]
    public function testRemoveTreeAnEntryThatSomeoneElseRemovesFirstIsNoFailureAndTheRestGoes(): void
    {
        touch($this->base.'/root/d/g');

        self::withCalls(function (string $op, string $path): void {
            if ('lstat' === $op && str_ends_with($path, '/f') && is_file($path)) {
                unlink($path);
            }
        }, fn () => $this->root->removeTree('d'));

        $this->assertDirectoryDoesNotExist($this->base.'/root/d');
    }

    #[Test]
    public function testTheTemporaryFileOfAReplacingWriteIsOwnerOnlyUntilItHasTheOldMode(): void
    {
        chmod($this->base.'/root/d/f', 0664);
        $seen = [];

        self::withCalls(function (string $op) use (&$seen): void {
            if ('chmod' === $op || 'fwrite' === $op) {
                $seen[] = $op.' '.RunCase::modeOf(self::tempsIn($this->base)[0]);
            }
        }, fn () => $this->root->write('d/f', 'y', IfExists::Replace));

        $this->assertSame(['chmod 600', 'fwrite 664'], $seen);
        $this->assertSame('664', RunCase::modeOf($this->base.'/root/d/f'));
    }

    #[Test]
    #[DataProvider('missingSteps')]
    public function testADiskThatCannotDoAStepIsWrittenAllTheSame(string $op, string $text, IfExists $ifExists): void
    {
        chmod($this->base.'/root/a.txt', 0644);
        $path = IfExists::Replace === $ifExists ? 'a.txt' : 'new';

        self::withCalls(self::failing($op, $text), fn () => $this->root->write($path, 'new', $ifExists));

        $this->assertStringEqualsFile($this->base.'/root/'.$path, 'new');
    }

    /** @return iterable<string, array{string, string, IfExists}> */
    public static function missingSteps(): iterable
    {
        return [
            'chmod' => ['chmod', 'Not supported', IfExists::Replace],
            'link' => ['link', 'Function not implemented', IfExists::Refuse],
        ];
    }

    #[Test]
    #[DataProvider('failedWrites')]
    public function testAReplacingWriteThatFailsLeavesTheOldFileAndNothingElse(
        string $op,
        string $text,
        string $expected,
    ): void {
        $before = RunCase::snapshot($this->base);
        $open = RunCase::openDescriptors();

        $write = fn () => $this->root->write('a.txt', 'new', IfExists::Replace);
        $failed = self::outcome($write, self::failing($op, $text));

        $this->assertSame([$expected, $open], [$failed, RunCase::openDescriptors()]);
        $this->assertSame($before, RunCase::snapshot($this->base));
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function failedWrites(): iterable
    {
        return [
            // PHP does not say why an fsync failed.
            'fsync' => ['fsync', '', 'io UNKNOWN'],
            'fwrite' => ['fwrite', 'No space left on device', 'io ENOSPC'],
            'rename' => ['rename', 'Input/output error', 'io EIO'],
        ];
    }

    #[Test]
    public function testAFailureThatSaysNothingAboutProcIsThrownAndNotRemembered(): void
    {
        $open = RunCase::openDescriptors();

        $failed = $this->readWhileTheCheckForProcFailsWith('Input/output error');

        $this->assertSame(['io EIO', $open], [$failed, RunCase::openDescriptors()]);
        $this->assertSame(['anchored, asked', 'anchored'], [$this->nextLookup(), $this->nextLookup()]);
    }

    /** No /proc is mounted, or a sandbox denies it: Landlock and AppArmor say EACCES, a seccomp filter EPERM. */
    #[Test]
    #[TestWith(['No such file or directory'])]
    #[TestWith(['Permission denied'])]
    #[TestWith(['Operation not permitted'])]
    public function testWithoutAProcThatItMayReadThePortableLookupIsTakenAndProcIsNotAskedAgain(string $text): void
    {
        $read = $this->readWhileTheCheckForProcFailsWith($text);

        $this->assertSame(['ok', 'portable'], [$read, $this->nextLookup()]);
    }

    /** The portable lookup holds nothing in place, so there a swapped directory wins. */
    #[Test]
    #[DataProvider('swaps')]
    public function testALinkThatLeavesPutThereRightBeforeAnyOneOsCall(string $swapped, string $name): void
    {
        $this->onTheAnchoredLookupOnly();
        [$dir, $outside, $parent] = [$this->base.'/root', $this->base.'/outside', $this->base.'/root/d'];
        $fill = static function (string $dir, string $tag): void {
            mkdir($dir.'/t/u', 0755, true);
            foreach (['f', 'g', 'h', 'm', 't/u/x'] as $name) {
                file_put_contents($dir.'/'.$name, $tag);
            }
        };
        $renew = static function () use ($dir, $parent, $fill): void {
            RunCase::removeTree($dir);
            $fill($parent, 'inside');
            // A mode that a replacing write has to set, and that nothing outside has.
            chmod($parent.'/g', 0640);
            file_put_contents($dir.'/top', 'in');
        };
        [$entry, $run] = self::operations()[$name];
        $fill($outside, 'OUTSIDE');
        touch($outside.'/only-outside');
        $before = RunCase::snapshot($outside);
        $renew();
        $open = RunCase::openDescriptors();
        self::withCalls(static fn () => null, fn () => $run($this->root));
        $calls = self::$calls;
        $wins = [];

        for ($k = 1; $k <= $calls; ++$k) {
            $renew();
            $at = '';
            $value = null;
            $swap = static function (string $op, string $path, int $n) use ($k, &$at, $swapped, $entry, $parent): void {
                if ($n !== $k) {
                    return;
                }
                $at = $op;
                if ('the parent' === $swapped) {
                    rename($parent, $parent.'.was');
                    symlink('../outside', $parent);

                    return;
                }
                $temps = array_filter(self::tempsIn($parent), static fn ($path) => dirname($path) === $parent);
                foreach ('the entry' === $swapped ? [$parent.'/'.$entry] : $temps as $gone) {
                    $kind = RunCase::kindAt($gone);
                    // A directory for a directory: through a link to a file, a module that follows it would only fail.
                    $alike = 'dir' === $kind ? 't' : 'f';
                    'missing' === $kind || RunCase::removeTree($gone);
                    symlink('../../outside/'.$alike, $gone);
                }
            };

            try {
                $value = self::withCalls($swap, fn () => $run($this->root));
            } catch (SecureFsException) {
            }
            $tempLeft = [] !== self::tempsIn($dir);
            $told = is_string($value) && 1 === preg_match('/OUTSIDE|only-outside/', $value);
            if (RunCase::snapshot($outside) !== $before || $tempLeft || $told) {
                $wins[] = 'call '.$k.' ('.$at.')';
            }
        }

        $this->assertSame([[], $open], [$wins, RunCase::openDescriptors()]);
    }

    /** @return iterable<string, array{string, string}> */
    public static function swaps(): iterable
    {
        foreach (['the parent', 'the entry', 'the temporary name'] as $swapped) {
            foreach (array_keys(self::operations()) as $name) {
                // The calls that have a temporary name. Here a refusing write has one too.
                if ('the temporary name' !== $swapped || str_starts_with($name, 'write')) {
                    yield 'in place of '.$swapped.': '.$name => [$swapped, $name];
                }
            }
        }
    }

    /** fopen follows the link, and the proof after the open fails. walk takes the directory for gone. */
    #[Test]
    public function testWalkADirectoryThatBecomesALinkRightBeforeItIsOpenedIsPassedOver(): void
    {
        $this->onTheAnchoredLookupOnly();
        mkdir($this->base.'/outside');
        touch($this->base.'/outside/x');
        $seen = [];
        $visit = static function (Entry $entry) use (&$seen): ?Verdict {
            $seen[] = $entry->path;

            return null;
        };

        self::withCalls(function (string $op, string $path): void {
            if ('fopen' === $op && str_ends_with($path, '/d')) {
                rename($this->base.'/root/d', $this->base.'/root/was');
                symlink('../outside', $this->base.'/root/d');
            }
        }, fn () => $this->root->walk('', IfUnlistable::Refuse, null, null, $visit));

        $this->assertSame(['a.txt', 'd'], $seen);
    }

    #[Test]
    #[DataProvider('streamWrappers')]
    public function testAStreamWrapperIsOnlyEverAFileName(string $url): void
    {
        $read = [SecureFs::readUncheckedFile(TrustedPath::trust($url)), $this->root->read($url, 1000)];

        $this->assertSame([null, null], $read);
    }

    /** @return iterable<string, array{string}> */
    public static function streamWrappers(): iterable
    {
        return ['php' => ['php://stdin'], 'data' => ['data://text/plain,secret'], 'file' => ['file:///etc/hostname']];
    }

    #[Test]
    public function testWalkSortsNamesThatLookLikeNumbersByBytesToo(): void
    {
        array_map(fn (string $name) => touch($this->base.'/root/d/'.$name), ['10', '1e1', '9', '00', '0']);
        $seen = [];

        $this->root->walk('d', IfUnlistable::Refuse, null, null, static function (Entry $entry) use (&$seen): ?Verdict {
            $seen[] = $entry->path;

            return null;
        });

        $this->assertSame(['d/0', 'd/00', 'd/10', 'd/1e1', 'd/9', 'd/f'], $seen);
    }

    #[Test]
    public function testTheErrorHandlerOfTheProgramIsNeitherCalledNorReplaced(): void
    {
        $called = 0;
        $handler = static function () use (&$called): bool {
            ++$called;

            return true;
        };
        set_error_handler($handler);

        try {
            $this->root->read('none', 1000);
            $this->root->write('new/f', 'x', IfExists::Replace);
            $this->root->removeTree('d');
            $current = set_error_handler(null);
            restore_error_handler();
        } finally {
            restore_error_handler();
        }

        $this->assertSame([0, $handler], [$called, $current]);
    }

    #[Test]
    public function testWithoutExtPosixAFileIsMadeOwnerOnlyByPathAndTheUmaskIsPutBack(): void
    {
        $seen = [];
        $failing = self::failing('touch', 'Input/output error');
        $hidden = function (string $op, string $path) use (&$seen): ?bool {
            if ('fopen' === $op && str_contains($path, self::TEMP_PREFIX)) {
                $seen = [$path === self::tempsIn($this->base)[0], RunCase::modeOf($path)];
            }

            return 'function_exists' === $op && 'posix_mknod' === $path ? false : null;
        };
        $write = fn () => $this->root->write('new', 'x', IfExists::Replace);

        self::withCalls($hidden, $write);
        $afterAWrite = umask();
        $failed = self::outcome($write, static fn (string $op, string $path) => $hidden($op, $path) ?? $failing($op));

        $this->assertSame([[true, '600'], 0, 'io EIO', 0], [$seen, $afterAWrite, $failed, umask()]);
    }

    #[Test]
    public function testAMoveWhoseSourceCannotBeRemovedIsUndone(): void
    {
        $before = RunCase::snapshot($this->base);

        $move = fn () => $this->root->rename('a.txt', 'moved');
        $failed = self::outcome($move, self::failing('unlink', 'Permission denied'));

        $this->assertSame(['io EACCES', $before], [$failed, RunCase::snapshot($this->base)]);
    }

    /**
     * symlink goes by text, so no descriptor holds the directory that it writes to.
     * touch sets the times by name once the file is made, through a link that has taken the name by then.
     */
    #[Test]
    public function testTheAnchoredLookupCallsNeitherSymlinkNorTouch(): void
    {
        $this->onTheAnchoredLookupOnly();
        symlink('../outside/secret', $this->base.'/root/l');
        $ops = [];

        self::withCalls(static function (string $op) use (&$ops): void {
            $ops[] = $op;
        }, function (): void {
            $this->root->rename('l', 'l2');
            $this->root->write('new', 'x', IfExists::Refuse);
        });

        $this->assertSame('../outside/secret', readlink($this->base.'/root/l2'));
        $this->assertSame([], array_intersect(['symlink', 'touch'], $ops));
    }

    #[Test]
    #[DataProvider('openBasedirs')]
    public function testUnderOpenBasedirTheLookupIsThePortableOneAndNoWarningGetsOut(string $more): void
    {
        $this->onTheAnchoredLookupOnly();
        $sdk = dirname(__DIR__, 3);
        $script = <<<'PHP'
            namespace Anthropic\Core\SecureFs;
            require $argv[1].'/vendor/autoload.php';
            $root = Root::at(TrustedPath::trust($argv[2]), ReplacedFiles::OwnerOnly);
            $root->write('x/y', 'data', IfExists::Replace);
            echo $root->read('x/y', null), "\n";
            echo Root::locate([TrustedPath::trust('/etc')], '/etc/x', ReplacedFiles::OwnerOnly)[1], "\n";
            try {
                Root::ensure(TrustedPath::trust('/etc/none'), ReplacedFiles::OwnerOnly);
            } catch (SecureFsException $e) {
                echo $e->errorCode->value;
            }
            PHP;
        $ini = ['-d', 'display_errors=1', '-d', 'open_basedir='.$this->base.':'.$sdk.$more];
        $command = [PHP_BINARY, ...$ini, '-r', $script, '--', $sdk, $this->base];

        exec(implode(' ', array_map(escapeshellarg(...), $command)), $output);

        $this->assertSame(['data', 'x', 'io'], $output);
    }

    /** @return iterable<string, array{string}> */
    public static function openBasedirs(): iterable
    {
        return ['without /proc' => [''], 'with /proc' => [':/proc']];
    }

    #[Test]
    #[TestWith(['readlink'])]
    #[TestWith(['scandir'])]
    #[TestWith(['fsync'])]
    #[TestWith(['link,symlink'])]
    public function testASecretIsReadAndWrittenWhereAFunctionIsDisabled(string $function): void
    {
        $script = <<<'PHP'
            namespace Anthropic\Core\SecureFs;
            require $argv[1].'/vendor/autoload.php';
            $path = TrustedPath::trust($argv[2]);
            echo SecureFs::readSecretFile($path) ?? 'none', "\n";
            SecureFs::writeSecretFile($path, 'old');
            SecureFs::writeSecretFile($path, 'data');
            echo SecureFs::readSecretFile($path), "\n";
            ini_set('open_basedir', $argv[1].PATH_SEPARATOR.sys_get_temp_dir());
            try {
                SecureFs::writeSecretFile(TrustedPath::trust('/etc/none/new'), 'data');
            } catch (SecureFsException $e) {
                echo $e->errorCode->value;
            }
            PHP;
        $ini = ['-d', 'display_errors=1', '-d', 'disable_functions='.$function];
        $command = [PHP_BINARY, ...$ini, '-r', $script, '--', dirname(__DIR__, 3), $this->base.'/new'];

        exec(implode(' ', array_map(escapeshellarg(...), $command)), $output);

        $this->assertSame(['none', 'data', 'io'], $output);
    }

    #[Test]
    #[DataProvider('locales')]
    public function testAWarningInAnotherLanguageIsUnderstoodOrARefusalAndNeverTakenForAbsent(
        bool $sameForAMissingFile,
        string $expected,
    ): void {
        $german = static function (string $op, string $path) use ($sameForAMissingFile): ?bool {
            $provoked = $sameForAMissingFile && 'readlink' === $op && str_contains($path, self::TEMP_PREFIX);
            if ('fopen' !== $op && !$provoked) {
                return null;
            }
            trigger_error($op.'(): Datei oder Verzeichnis nicht gefunden', E_USER_WARNING);

            return false;
        };

        $outcome = self::outcome(fn () => SecureFs::readSecretFile($this->at('none')), $german);

        $this->assertSame($expected, $outcome);
    }

    /** @return iterable<string, array{bool, string}> */
    public static function locales(): iterable
    {
        return [
            'what a missing file gets today' => [true, 'ok'],
            'what nothing gets' => [false, 'io UNKNOWN'],
        ];
    }

    /** In a temporary directory that cannot be written the sample would be EACCES, so none is taken. */
    #[Test]
    #[TestWith([true, 'ok'])]
    #[TestWith([false, 'io UNKNOWN'])]
    public function testADirectoryIsMovedWhateverLanguageLinkRefusesItIn(bool $writable, string $expected): void
    {
        $german = static function (string $op) use ($writable): ?bool {
            if ('link' !== $op) {
                return 'is_writable' === $op ? $writable : null;
            }
            trigger_error('link(): Die Operation ist nicht erlaubt', E_USER_WARNING);

            return false;
        };

        $outcome = self::outcome(fn () => $this->root->rename('d', 'moved'), $german);

        $this->assertSame($expected, $outcome);
        $this->assertFileExists($this->base.('ok' === $expected ? '/root/moved/f' : '/root/d/f'));
    }

    #[Test]
    public function testStatTellsTheTwoTimesApartInWholeSeconds(): void
    {
        touch($this->base.'/root/a.txt', 946684800);
        clearstatcache();
        $changed = (int) filectime($this->base.'/root/a.txt');

        $stat = $this->root->stat('a.txt');

        $this->assertSame([946684800_000_000_000, $changed * 1_000_000_000], [$stat?->mtimeNs, $stat?->ctimeNs]);
    }

    /** @param \Closure(string, string): mixed $plant */
    #[Test]
    #[DataProvider('plants')]
    public function testWhatTakesThePlaceOfTheTemporaryFileBeforeItIsOpenedIsNotWrittenTo(\Closure $plant): void
    {
        touch($this->base.'/outside');
        $before = RunCase::snapshot($this->base);

        $write = fn () => $this->root->write('a.txt', 'DATA', IfExists::Replace);
        $outcome = self::outcome($write, function (string $op, string $path) use ($plant): void {
            if ('fopen' === $op && str_contains($path, self::TEMP_PREFIX)) {
                [$temp] = self::tempsIn($this->base);
                unlink($temp);
                $plant($temp, $this->base.'/outside');
            }
        });

        $this->assertSame(['escapes-root', $before], [$outcome, RunCase::snapshot($this->base)]);
    }

    /** @return iterable<string, array{\Closure(string, string): mixed}> */
    public static function plants(): iterable
    {
        $asAnother = static fn (string $op) => 'posix_geteuid' === $op ? posix_geteuid() + 1 : null;

        return [
            'a second name of an empty file' => [static fn (string $temp, string $outside) => link($outside, $temp)],
            'a file that is not empty' => [static fn (string $temp) => file_put_contents($temp, 'planted')],
            'an empty file of another user' => [static fn (string $temp) => touch($temp) && self::$before = $asAnother],
        ];
    }

    #[Test]
    public function testANumberThatSomethingElseTakesRightBeforeTheOpenIsNotTakenForTheHandle(): void
    {
        $this->onTheAnchoredLookupOnly();
        mkdir($this->base.'/outside/d', 0755, true);
        file_put_contents($this->base.'/outside/d/f', 'OUTSIDE');
        $other = null;

        $outcome = self::outcome(fn () => $this->root->read('d/f', 1000), function (string $op) use (&$other): void {
            if ('fopen' === $op) {
                $other ??= fopen($this->base.'/outside', 'r');
            }
        });

        $this->assertSame('escapes-root', $outcome);
    }

    /** The anchored lookup rests on this. No swap can be timed inside a call of PHP, so a change of PHP shows here. */
    #[Test]
    public function testFopenGoesByTextAndTheOtherCallsHandTheOsTheStringAsItIs(): void
    {
        $this->onTheAnchoredLookupOnly();
        if (0 === posix_geteuid()) {
            $this->markTestSkipped('mode bits do not stop the root user');
        }
        [$handle, $held] = Os::openNumbered($this->base.'/root/d', 'rn');
        // Nobody can reach d by its path now. Only the descriptor still leads there.
        chmod($this->base.'/root', 0);
        clearstatcache(true);

        $results = array_map(static fn (\Closure $call) => Os::ignore(null, $call), [
            'lstat' => static fn () => lstat($held.'/f'),
            'stat' => static fn () => stat($held.'/f'),
            'mkdir' => static fn () => mkdir($held.'/m', 0700),
            'posix_mknod' => static fn () => posix_mknod($held.'/t', POSIX_S_IFREG | 0600),
            'rename' => static fn () => rename($held.'/t', $held.'/t2'),
            'chmod' => static fn () => chmod($held.'/t2', 0640),
            'scandir' => static fn () => scandir($held),
            'opendir' => static function () use ($held): bool {
                $listing = opendir($held);
                // PHP keeps the last listing open as the one that readdir() reads with no argument.
                false === $listing || closedir($listing);

                return false !== $listing;
            },
            'unlink' => static fn () => unlink($held.'/t2'),
            'rmdir' => static fn () => rmdir($held.'/m'),
            'fopen' => static fn () => fopen($held.'/f', 'r'),
        ]);
        chmod($this->base.'/root', 0755);
        fclose($handle);

        $this->assertSame(['fopen'], array_keys($results, null, true));
    }

    /** Shown another way: both first ask PHP's own resolver about the path, and that fails below a closed directory. */
    #[Test]
    public function testReadlinkAndLinkHandTheOsTheStringAsItIs(): void
    {
        $this->onTheAnchoredLookupOnly();
        mkdir($this->base.'/root/other');
        symlink('target', $this->base.'/root/d/l');
        [$handle, $held] = Os::openNumbered($this->base.'/root/d', 'rn');
        // PHP remembers that the descriptor's path is d. Then the directory moves, and a link takes its name.
        fopen($held.'/f', 'r');
        rename($this->base.'/root/d', $this->base.'/root/moved');
        symlink('other', $this->base.'/root/d');

        $done = [readlink($held.'/l'), link($held.'/f', $held.'/f2')];
        fclose($handle);

        $this->assertSame(['target', true], $done);
        $this->assertSame(['f', 'f2', 'l'], RunCase::namesIn($this->base.'/root/moved'));
        $this->assertSame([], RunCase::namesIn($this->base.'/root/other'));
    }

    /** @return array<string, array{string, \Closure(Root): mixed}> the entry that is swapped, and the call */
    private static function operations(): array
    {
        $told = static fn (?int $size): string => strlen('OUTSIDE') === $size ? 'OUTSIDE' : '';
        $walk = static function (Root $root, IfUnlistable $ifUnlistable) use ($told): string {
            $seen = '';
            $root->walk('d', $ifUnlistable, null, null, static function (Entry $e) use (&$seen, $told): ?Verdict {
                $seen .= $e->path.' '.$told($e->size).' ';

                return null;
            });

            return $seen;
        };
        $tree = [TreeEntry::file('a/b', true, 'DATA'), TreeEntry::file('c', false, 'DATA')];

        return [
            'read' => ['f', static fn (Root $root) => $root->read('d/f', 1000)],
            'readStream' => ['f', static fn (Root $root) => $root->readStream(
                'd/f',
                static fn (int $size, iterable $chunks) => implode('', [...$chunks]),
            )],
            'stat' => ['f', static fn (Root $root) => $told($root->stat('d/f')?->size)],
            'walk, skip' => ['t', static fn (Root $root) => $walk($root, IfUnlistable::Skip)],
            'walk, refuse' => ['t', static fn (Root $root) => $walk($root, IfUnlistable::Refuse)],
            'write, refuse' => ['w', static fn (Root $root) => $root->write('d/w', 'DATA', IfExists::Refuse)],
            'write, replace' => ['g', static fn (Root $root) => $root->write('d/g', 'DATA', IfExists::Replace)],
            'remove' => ['h', static fn (Root $root) => $root->remove('d/h')],
            'removeTree' => ['t', static fn (Root $root) => $root->removeTree('d/t')],
            'rename, from' => ['m', static fn (Root $root) => $root->rename('d/m', 'got')],
            'rename, to' => ['n', static fn (Root $root) => $root->rename('top', 'd/n')],
            'createRoot' => ['c', static fn (Root $root) => $root->ensureRoot('d')->createRoot('c')],
            'ensureRoot' => ['e', static fn (Root $root) => $root->ensureRoot('d')->ensureRoot('e')->ensureRoot('e')],
            'writeTree' => ['i', static fn (Root $root) => $root->ensureRoot('d')->writeTree('i', $tree, null, null)],
            'destroy' => ['o', static fn (Root $root) => $root->ensureRoot('d')->createRoot('o')->destroy()],
            'pathForSubprocess' => ['f', static fn (Root $root) => $root->pathForSubprocess('d/f')],
        ];
    }

    private function at(string $relative): TrustedPath
    {
        return TrustedPath::trust($this->base.'/'.$relative);
    }

    /** @return list<string> the host path of each temporary file or directory at or below a directory */
    private static function tempsIn(string $dir): array
    {
        $isTemp = static fn (string $path) => str_starts_with(basename($path), self::TEMP_PREFIX);

        return array_values(array_filter(array_column(RunCase::snapshot($dir, $dir), 0), $isTemp));
    }

    /** For what only the anchored lookup does, and for a test that sets the lookup itself, so one run is enough. */
    private function onTheAnchoredLookupOnly(): void
    {
        if (null !== static::ANCHORING) {
            $this->markTestSkipped('not on the portable lookup');
        }
    }

    /** lstat gives no reason, so the module asks readlink for it. */
    private function readWhileTheCheckForProcFailsWith(string $text): string
    {
        $this->onTheAnchoredLookupOnly();
        $failing = static function (string $op, string $path) use ($text): ?bool {
            if ('/proc/self/fd' !== $path) {
                return null;
            }
            'readlink' !== $op || trigger_error('readlink(): '.$text, E_USER_WARNING);

            return false;
        };

        return self::outcome(fn () => $this->root->read('d/f', 1000), $failing);
    }

    /** Which lookup the next call takes, and whether it asks /proc again. */
    private function nextLookup(): string
    {
        $seen = [];
        self::withCalls(static function (string $op, string $path) use (&$seen): void {
            if (str_starts_with($path, '/proc/self/fd')) {
                $seen['/proc/self/fd' === $path ? 'asked' : 'anchored'] = true;
            }
        }, fn () => $this->root->read('d/f', 1000));

        return (isset($seen['anchored']) ? 'anchored' : 'portable').(isset($seen['asked']) ? ', asked' : '');
    }

    /**
     * @template T
     *
     * @param \Closure(string, string, int): mixed $before
     * @param callable(): T $run
     *
     * @return T
     */
    private static function withCalls(\Closure $before, callable $run): mixed
    {
        [self::$before, self::$calls] = [$before, 0];

        try {
            return $run();
        } finally {
            self::$before = null;
        }
    }

    /**
     * The first call of op fails, with this text at the end of its warning. Empty: it says nothing.
     *
     * @return \Closure(string): (bool|null)
     */
    private static function failing(string $op, string $text): \Closure
    {
        $done = false;

        return static function (string $name) use ($op, $text, &$done): ?bool {
            if ($name !== $op || $done) {
                return null;
            }
            $done = true;
            '' === $text || trigger_error($op.'(): '.$text, E_USER_WARNING);

            return false;
        };
    }

    /**
     * 'ok', or the code of the refusal, with its errno if it has one.
     *
     * @param (\Closure(string, string, int): mixed)|null $before
     */
    private static function outcome(callable $call, ?\Closure $before = null): string
    {
        try {
            self::withCalls($before ?? static fn () => null, $call);

            return 'ok';
        } catch (SecureFsException $e) {
            return $e->errorCode->value.(null !== $e->errno ? ' '.$e->errno : '');
        }
    }
}
