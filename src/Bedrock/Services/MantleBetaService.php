<?php

declare(strict_types=1);

namespace Anthropic\Bedrock\Services;

use Anthropic\Bedrock\MantleServiceClient;
use Anthropic\Services\Beta\MessagesService;

final class MantleBetaService
{
    /**
     * @api
     */
    public MessagesService $messages;

    /**
     * @internal
     */
    public function __construct(MantleServiceClient $serviceClient)
    {
        $this->messages = new MessagesService($serviceClient);
    }
}
