<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Apps;

use Anthropic\Client;
use Anthropic\ServiceContracts\Beta\Organization\Apps\ProjectsContract;
use Anthropic\Services\Beta\Organization\Apps\Projects\TagsService;

final class ProjectsService implements ProjectsContract
{
    /**
     * @api
     */
    public ProjectsRawService $raw;

    /**
     * @api
     */
    public TagsService $tags;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ProjectsRawService($client);
        $this->tags = new TagsService($client);
    }
}
