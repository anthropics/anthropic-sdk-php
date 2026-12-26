<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3MountErrorObject;

use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusExhausted;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusRetrying;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusTerminal;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * What the client should do next. Always `exhausted`. Fix the cause, if there is one, before trying again. This error can end a running turn with the stop reason `retries_exhausted`. To retry, send a new message, which tries the mounts and copies again. Messages the session already accepted are kept, so do not send them again. If the session is already idle, it keeps its stop reason, and no `session.status_idle` event follows. If the sandbox stopped while a tool call was running and the retry fails too, create a new session.
 *
 * @phpstan-import-type ManagedAgentsRetryStatusRetryingShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusRetrying
 * @phpstan-import-type ManagedAgentsRetryStatusExhaustedShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusExhausted
 * @phpstan-import-type ManagedAgentsRetryStatusTerminalShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusTerminal
 *
 * @phpstan-type RetryStatusVariants = ManagedAgentsRetryStatusRetrying|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal
 * @phpstan-type RetryStatusShape = RetryStatusVariants|ManagedAgentsRetryStatusRetryingShape|ManagedAgentsRetryStatusExhaustedShape|ManagedAgentsRetryStatusTerminalShape
 */
final class RetryStatus implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'retrying' => ManagedAgentsRetryStatusRetrying::class,
            'exhausted' => ManagedAgentsRetryStatusExhausted::class,
            'terminal' => ManagedAgentsRetryStatusTerminal::class,
        ];
    }
}
