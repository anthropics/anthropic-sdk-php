<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A folder in the session's sandbox that contains skills, as returned in API responses.
 *
 * @phpstan-type ManagedAgentsSandboxPathSkillShape = array{
 *   path: string, type: 'sandbox_path'
 * }
 */
final class ManagedAgentsSandboxPathSkill implements BaseModel
{
    /** @use SdkModel<ManagedAgentsSandboxPathSkillShape> */
    use SdkModel;

    /** @var 'sandbox_path' $type */
    #[Required(type: new ConstantOf('sandbox_path'))]
    public string $type = 'sandbox_path';

    /**
     * Absolute path of the folder.
     */
    #[Required]
    public string $path;

    /**
     * `new ManagedAgentsSandboxPathSkill()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsSandboxPathSkill::with(path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsSandboxPathSkill())->withPath(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $path): self
    {
        $self = new self;

        $self['path'] = $path;

        return $self;
    }

    /**
     * Absolute path of the folder.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * @param 'sandbox_path' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
