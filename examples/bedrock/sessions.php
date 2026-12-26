<?php

require_once __DIR__.'/../../vendor/autoload.php';

use Anthropic\Bedrock;

// Discover and create a Bedrock client from the current environment (e.g. Environment variables, EC2 instance profile)
$client = Bedrock\Client::fromEnvironment();

// Amazon Bedrock refuses a create-agent request that names no role.
$agent = $client->beta->agents->create(
    model: 'global.anthropic.claude-sonnet-5-5',
    name: 'example-agent',
    executionIdentity: ['type' => 'aws_role', 'roleARN' => 'arn:aws:iam::111122223333:role/ExampleAgentRole'],
);

$session = $client->beta->sessions->create(
    agent: $agent->id,
    environmentID: 'arn:aws:bedrock-agentcore:us-east-1:111122223333:runtime/example-sandbox-a1b2c3d4e5',
    roleARN: 'arn:aws:iam::111122223333:role/ExampleRole',
);

$client->beta->sessions->events->send(
    $session->id,
    events: [
        [
            'type' => 'user.message',
            'content' => [['type' => 'text', 'text' => 'Hello, Claude!']],
        ],
    ],
);

// Stream events until the session goes idle
foreach ($client->beta->sessions->events->streamStream($session->id) as $event) {
    echo json_encode($event, JSON_PRETTY_PRINT)."\n";
    if ('session.status_idle' === $event->type) {
        break;
    }
}
