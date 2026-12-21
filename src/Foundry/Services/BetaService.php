<?php

declare(strict_types=1);

namespace Anthropic\Foundry\Services;

use Anthropic\Foundry\ServiceClient;
use Anthropic\Services\Beta\FilesService;
use Anthropic\Services\Beta\MessagesService;
use Anthropic\Services\Beta\SkillsService;
use Anthropic\Services\Beta\UserProfilesService;

final class BetaService
{
    /**
     * @api
     */
    public MessagesService $messages;

    /**
     * @api
     */
    public FilesService $files;

    /**
     * @api
     */
    public SkillsService $skills;

    /**
     * @api
     */
    public UserProfilesService $userProfiles;

    /**
     * @internal
     */
    public function __construct(ServiceClient $serviceClient)
    {
        $this->messages = new MessagesService($serviceClient);
        $this->files = new FilesService($serviceClient);
        $this->skills = new SkillsService($serviceClient);
        $this->userProfiles = new UserProfilesService($serviceClient);
    }
}
