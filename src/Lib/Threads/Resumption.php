<?php

declare(strict_types=1);

namespace Anthropic\Lib\Threads;

use Anthropic\Beta\Messages\BetaMessage;
use Anthropic\Beta\Messages\BetaStopReason;
use Anthropic\Core\Contracts\BaseModel;

/**
 * @internal
 *
 * @phpstan-import-type Message from BetaMessageThread
 */
final class Resumption
{
    public static function token(BetaMessage $reply): ?string
    {
        $resumption = self::field($reply->stopDetails ?? null, 'resumption');
        $token = self::field($resumption, 'token');

        return 'available' === self::field($resumption, 'type') && is_string($token) ? $token : null;
    }

    public static function canContinue(BetaMessage $reply): bool
    {
        return BetaStopReason::PAUSE_TURN->value === $reply->stopReason || null !== self::token($reply);
    }

    /**
     * @param array<string, mixed> $fields
     */
    public static function sendsToken(array $fields): bool
    {
        return null !== self::field($fields['resumption'] ?? null, 'token');
    }

    /**
     * @param array<string, mixed> $fields
     *
     * @return array{type: string, token?: string}|null
     */
    public static function param(array $fields, ?BetaMessage $reply): ?array
    {
        $type = self::field($fields['resumption'] ?? null, 'type');
        if (null === $reply || isset($fields['compaction']) || self::sendsToken($fields) || !in_array($type, [null, 'enabled'], true)) {
            return null;
        }

        $token = self::token($reply);
        if (null !== $token) {
            return ['type' => 'enabled', 'token' => $token];
        }

        // With resumption enabled, the API only continues a paused turn from a token.
        $isEnabled = null !== $type || null !== ($reply->stopDetails ?? null);

        return BetaStopReason::PAUSE_TURN->value === $reply->stopReason && $isEnabled ? ['type' => 'disabled'] : null;
    }

    /**
     * @param array<string, mixed> $fields
     *
     * @return array<string, mixed>
     */
    public static function withoutToken(array $fields): array
    {
        return self::sendsToken($fields) ? ['resumption' => ['type' => 'enabled']] + $fields : $fields;
    }

    /**
     * @param list<Message> $messages
     *
     * @return list<Message>
     */
    public static function joinLastTurn(array $messages): array
    {
        $turn = [];
        while ([] !== $messages && 'assistant' === $messages[count($messages) - 1]['role']) {
            $content = array_pop($messages)['content'];
            if (is_string($content)) {
                $content = '' === $content ? [] : [['type' => 'text', 'text' => $content]];
            }
            assert(is_array($content));
            $turn = [...$content, ...$turn];
        }

        return [] === $turn ? $messages : [...$messages, ['role' => 'assistant', 'content' => $turn]];
    }

    public static function field(mixed $value, string $key): mixed
    {
        return is_array($value) || $value instanceof BaseModel ? $value[$key] ?? null : null;
    }
}
