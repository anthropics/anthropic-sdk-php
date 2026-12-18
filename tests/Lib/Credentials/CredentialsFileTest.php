<?php

declare(strict_types=1);

namespace Tests\Lib\Credentials;

use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Lib\Credentials\CredentialsFile;
use Anthropic\Lib\Credentials\ExternallyRotatedToken;
use Anthropic\Lib\Credentials\TokenCache;
use Anthropic\Lib\Credentials\WorkloadIdentityCredentials;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
class CredentialsFileTest extends TestCase
{
    private string $configDir;

    private int $umask;

    protected function setUp(): void
    {
        $this->umask = umask(0077);
        $this->configDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'anthropic_cf_test_'.uniqid().DIRECTORY_SEPARATOR.'Anthropic';
        mkdir($this->configDir.DIRECTORY_SEPARATOR.'configs', 0700, true);
        mkdir($this->configDir.DIRECTORY_SEPARATOR.'credentials', 0700, true);
    }

    protected function tearDown(): void
    {
        foreach (['configs', 'credentials'] as $sub) {
            $dir = $this->configDir.DIRECTORY_SEPARATOR.$sub;
            foreach (glob($dir.DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
                @unlink($file);
            }
            @rmdir($dir);
        }
        @rmdir($this->configDir);
        @rmdir(dirname($this->configDir));
        umask($this->umask);
    }

    public function testOidcFederationProfilePropagatesWorkspaceId(): void
    {
        $this->writeProfile('test-profile', [
            'base_url' => 'https://api.anthropic.com',
            'organization_id' => 'org_x',
            'workspace_id' => 'wrkspc_x',
            'authentication' => [
                'type' => 'oidc_federation',
                'federation_rule_id' => 'fdrl_x',
                'service_account_id' => 'svac_x',
                'identity_token' => ['source' => 'literal', 'token' => 'jwt'],
            ],
        ]);

        $result = (new CredentialsFile(configDir: $this->configDir, profile: 'test-profile'))->resolve();

        $this->assertNotNull($result);
        $this->assertInstanceOf(TokenCache::class, $result->provider);

        $inner = (new \ReflectionProperty(TokenCache::class, 'inner'))->getValue($result->provider);
        $this->assertInstanceOf(WorkloadIdentityCredentials::class, $inner);
        $this->assertSame(
            'wrkspc_x',
            (new \ReflectionProperty(WorkloadIdentityCredentials::class, 'workspaceId'))->getValue($inner),
        );

        // Federation profiles must NOT emit the anthropic-workspace-id header:
        // workspace_id is sent in the jwt-bearer exchange body and the minted
        // token is already workspace-scoped.
        $this->assertArrayNotHasKey('anthropic-workspace-id', $result->extraHeaders);
    }

    public function testNonFederationProfileEmitsWorkspaceIdHeader(): void
    {
        $this->writeProfile('test-profile', [
            'base_url' => 'https://api.anthropic.com',
            'workspace_id' => 'wrkspc_x',
            'authentication' => ['type' => 'user_oauth'],
        ]);
        $this->writeCredentials('test-profile', ['access_token' => 'tok']);

        $result = (new CredentialsFile(configDir: $this->configDir, profile: 'test-profile'))->resolve();

        $this->assertNotNull($result);
        $this->assertInstanceOf(TokenCache::class, $result->provider);

        $inner = (new \ReflectionProperty(TokenCache::class, 'inner'))->getValue($result->provider);
        $this->assertInstanceOf(ExternallyRotatedToken::class, $inner);

        // Non-federation profiles still send workspace_id as a request header.
        $this->assertArrayHasKey('anthropic-workspace-id', $result->extraHeaders);
        $this->assertSame('wrkspc_x', $result->extraHeaders['anthropic-workspace-id']);
    }

    public function testOidcFederationProfileWithoutWorkspaceId(): void
    {
        $this->writeProfile('test-profile', [
            'organization_id' => 'org_x',
            'authentication' => [
                'type' => 'oidc_federation',
                'federation_rule_id' => 'fdrl_x',
                'identity_token' => ['source' => 'literal', 'token' => 'jwt'],
            ],
        ]);

        $result = (new CredentialsFile(configDir: $this->configDir, profile: 'test-profile'))->resolve();

        $this->assertNotNull($result);

        $inner = (new \ReflectionProperty(TokenCache::class, 'inner'))->getValue($result->provider);
        $this->assertInstanceOf(WorkloadIdentityCredentials::class, $inner);
        $this->assertNull(
            (new \ReflectionProperty(WorkloadIdentityCredentials::class, 'workspaceId'))->getValue($inner),
        );
    }

    public function testProfileBaseUrlExposedOnResult(): void
    {
        $this->writeProfile('test-profile', [
            'base_url' => 'https://api.staging.example.com',
            'authentication' => ['type' => 'user_oauth'],
        ]);
        $this->writeCredentials('test-profile', ['access_token' => 'tok']);

        $result = (new CredentialsFile(configDir: $this->configDir, profile: 'test-profile'))->resolve();

        $this->assertNotNull($result);
        $this->assertSame('https://api.staging.example.com', $result->baseUrl);
    }

    /** @param array<string,mixed> $authentication */
    #[DataProvider('tokenEndpointProfileProvider')]
    public function testProfileBaseUrlPasswordLeftOutOfHttpsError(array $authentication): void
    {
        $this->writeProfile('test-profile', [
            'base_url' => 'http://user:pw-dummy@gw.invalid',
            'organization_id' => 'org_x',
            'authentication' => $authentication,
        ]);
        $this->writeCredentials('test-profile', ['refresh_token' => 'rt']);

        try {
            (new CredentialsFile(configDir: $this->configDir, profile: 'test-profile'))->resolve();
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame(
                'Token endpoint URL must use HTTPS (the URL is left out because it may hold a password). HTTP is only allowed for localhost.',
                $e->getMessage(),
            );
        }
    }

    /** @return iterable<string, array{array<string,mixed>}> */
    public static function tokenEndpointProfileProvider(): iterable
    {
        yield 'oidc_federation' => [[
            'type' => 'oidc_federation',
            'federation_rule_id' => 'fdrl_x',
            'identity_token' => ['source' => 'literal', 'token' => 'jwt'],
        ]];

        yield 'user_oauth' => [['type' => 'user_oauth', 'client_id' => 'client_x']];
    }

    public function testResultBaseUrlNullWhenProfileHasNone(): void
    {
        $this->writeProfile('test-profile', ['authentication' => ['type' => 'user_oauth']]);
        $this->writeCredentials('test-profile', ['access_token' => 'tok']);

        $result = (new CredentialsFile(configDir: $this->configDir, profile: 'test-profile'))->resolve();

        $this->assertNotNull($result);
        $this->assertNull($result->baseUrl);
    }

    public function testExternallyRotatedTokenIsRefusedOnceOthersCanReadIt(): void
    {
        $this->writeProfile('test-profile', ['authentication' => ['type' => 'user_oauth']]);
        $this->writeCredentials('test-profile', ['access_token' => 'tok']);
        $result = (new CredentialsFile(configDir: $this->configDir, profile: 'test-profile'))->resolve();
        chmod($this->configDir.'/credentials/test-profile.json', 0640);

        $this->assertNotNull($result);
        $this->expectException(AnthropicException::class);
        $this->expectExceptionMessage('chmod 600');

        $result->provider->fetchToken();
    }

    public function testWindowsDefaultConfigDirIsAppDataAnthropic(): void
    {
        $this->writeProfile('default', [
            'base_url' => 'https://windows.example.com',
            'organization_id' => 'org_x',
            'authentication' => [
                'type' => 'oidc_federation',
                'federation_rule_id' => 'fdrl_x',
                'identity_token' => ['source' => 'literal', 'token' => 'jwt'],
            ],
        ]);

        // CredentialsFile reads DIRECTORY_SEPARATOR unqualified, so defining it in that namespace takes the Windows branch on any OS.
        // That lasts for the whole process, hence the child.
        $script = <<<'PHP'
            require 'vendor/autoload.php';
            define('Anthropic\Lib\Credentials\DIRECTORY_SEPARATOR', '\\');
            echo (new Anthropic\Lib\Credentials\CredentialsFile)->resolve()?->baseUrl;
            PHP;

        $child = proc_open([PHP_BINARY, '-r', $script], [1 => ['pipe', 'w']], $pipes, dirname(__DIR__, 3), ['APPDATA' => dirname($this->configDir)]);
        $this->assertIsResource($child);
        $output = stream_get_contents($pipes[1]);
        proc_close($child);

        $this->assertSame('https://windows.example.com', $output);
    }

    /**
     * @param array<string,mixed> $config
     */
    private function writeProfile(string $name, array $config): void
    {
        $path = $this->configDir.DIRECTORY_SEPARATOR.'configs'.DIRECTORY_SEPARATOR.$name.'.json';
        file_put_contents($path, json_encode($config, JSON_THROW_ON_ERROR));
    }

    /**
     * @param array<string,mixed> $credentials
     */
    private function writeCredentials(string $name, array $credentials): void
    {
        $path = $this->configDir.DIRECTORY_SEPARATOR.'credentials'.DIRECTORY_SEPARATOR.$name.'.json';
        file_put_contents($path, json_encode($credentials, JSON_THROW_ON_ERROR));
    }
}
