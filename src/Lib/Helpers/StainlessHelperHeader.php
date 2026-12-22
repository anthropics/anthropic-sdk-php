<?php

declare(strict_types=1);

namespace Anthropic\Lib\Helpers;

use Psr\Http\Message\RequestInterface;

/**
 * Single source of truth for the `x-stainless-helper` telemetry header — the
 * key, the closed value vocabulary shared verbatim across SDKs, and the
 * comma-append merge.
 *
 * @internal
 */
final class StainlessHelperHeader
{
    /**
     * Telemetry header naming the SDK helper(s) a request came from. Always
     * this lowercase form; header lookups are case-insensitive but a single
     * canonical casing keeps every call site greppable.
     */
    public const HEADER = 'x-stainless-helper';

    // Closed value vocabulary. Existing values keep their original spellings —
    // telemetry consumers match on them, so renames lose history. New tags are
    // hyphenated lowercase.
    public const BETA_TOOL_RUNNER = 'BetaToolRunner';

    public const AUTO_RESUME_MIDDLEWARE = 'auto-resume-middleware';

    public const FALLBACK_REFUSAL_MIDDLEWARE = 'fallback-refusal-middleware';

    public const MESSAGE_THREAD = 'message-thread';

    /**
     * The {@see HEADER} value to set after appending `$value` to whatever is
     * already present in `$headers` — existing tags keep their position, the
     * new tag goes at the end, duplicates are dropped, joined as one
     * comma-separated string. The new tag is appended to the existing value
     * rather than replacing it, because a second header line or a clobbered
     * value loses data.
     *
     * @param array<string, string|int|list<string|int>|null> $headers
     */
    public static function mergedValue(array $headers, string $value): string
    {
        $tokens = [];
        foreach ($headers as $name => $existing) {
            if (0 !== strcasecmp((string) $name, self::HEADER)) {
                continue;
            }
            foreach (is_array($existing) ? $existing : [$existing] as $line) {
                foreach (explode(',', (string) $line) as $token) {
                    $token = trim($token);
                    if ('' !== $token && !in_array($token, $tokens, true)) {
                        $tokens[] = $token;
                    }
                }
            }
        }
        if (!in_array($value, $tokens, true)) {
            $tokens[] = $value;
        }

        return implode(', ', $tokens);
    }

    public static function append(RequestInterface $request, string $value): RequestInterface
    {
        return $request->withHeader(self::HEADER, self::mergedValue([self::HEADER => $request->getHeaderLine(self::HEADER)], $value));
    }

    public static function has(RequestInterface $request, string $value): bool
    {
        return in_array($value, array_map('trim', explode(',', $request->getHeaderLine(self::HEADER))), true);
    }
}
