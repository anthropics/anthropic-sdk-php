<?php

declare(strict_types=1);

namespace Anthropic\Lib\Middleware;

use Anthropic\Beta\Messages\BetaMessage;
use Psr\Http\Message\RequestInterface;

/**
 * Describes a turn that stopped early, for the `shouldResume` of {@see BetaAutoResumeMiddleware} to decide whether to resume it.
 */
final class BetaAutoResumeContext
{
    /**
     * @internal
     *
     * @param BetaMessage $message The turn so far, with its `stopReason` and `usage`.
     * @param RequestInterface $request The request that started the turn.
     * @param string|null $requestID The `request-id` of the last response.
     * @param array<string,int> $resumesTaken How many times the turn was resumed after each stop reason. The current stop reason always has a key.
     */
    public function __construct(
        public readonly BetaMessage $message,
        public readonly RequestInterface $request,
        public readonly ?string $requestID,
        public readonly array $resumesTaken,
    ) {}
}
