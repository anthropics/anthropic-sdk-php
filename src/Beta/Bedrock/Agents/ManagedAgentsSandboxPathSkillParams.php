<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A folder in the session's sandbox that contains skills. The session's agent must have the `read` tool enabled.
 *
 * @phpstan-type ManagedAgentsSandboxPathSkillParamsShape = array{
 *   path: string, type: 'sandbox_path'
 * }
 */
final class ManagedAgentsSandboxPathSkillParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsSandboxPathSkillParamsShape> */
    use SdkModel;

    /** @var 'sandbox_path' $type */
    #[Required(type: new ConstantOf('sandbox_path'))]
    public string $type = 'sandbox_path';

    /**
     * Absolute path of the folder. Up to 1024 printable ASCII characters, with no ".." segment and no template variable. Not `/mnt/memory` or anything under it, because sessions write there.
     */
    #[Required]
    public string $path;

    /**
     * `new ManagedAgentsSandboxPathSkillParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsSandboxPathSkillParams::with(path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsSandboxPathSkillParams())->withPath(...)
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
     * Absolute path of the folder. Up to 1024 printable ASCII characters, with no ".." segment and no template variable. Not `/mnt/memory` or anything under it, because sessions write there.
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
