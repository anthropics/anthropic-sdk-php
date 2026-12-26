#!/usr/bin/env php

<?php

require_once dirname(__DIR__, 2).'/vendor/autoload.php';

use Anthropic\Beta\Messages\BetaRawContentBlockDeltaEvent;
use Anthropic\Beta\Messages\BetaTextDelta;
use Anthropic\Client;
use Anthropic\Lib\Middleware\BetaAutoResumeContext;
use Anthropic\Lib\Middleware\BetaAutoResumeMiddleware;

$client = new Client(
    apiKey: getenv('ANTHROPIC_API_KEY') ?: 'my-anthropic-api-key',
    requestOptions: [
        'middleware' => [
            new BetaAutoResumeMiddleware(
                maxResumes: 3,
                shouldResume: static function (BetaAutoResumeContext $context): bool {
                    echo "\n--- resuming after {$context->message->stopReason} ---\n";

                    return true;
                },
            ),
        ],
    ],
);

$stream = $client->beta->messages->createStream(
    maxTokens: 64000,
    messages: [['role' => 'user', 'content' => 'Write a book on the history of bridge engineering.']],
    model: 'claude-opus-5-5',
);
foreach ($stream as $event) {
    if ($event instanceof BetaRawContentBlockDeltaEvent && $event->delta instanceof BetaTextDelta) {
        echo $event->delta->text;
    }
}
echo "\n";
