<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A folder or file that the session's sandbox already holds. Nothing is mounted, and the path is not checked to exist. The session's agent must have the `read` tool enabled.
 *
 * @phpstan-type ManagedAgentsSandboxPathResourceParamsShape = array{
 *   path: string,
 *   type: 'sandbox_path',
 *   description?: string|null,
 *   instructions?: string|null,
 *   isOutput?: bool|null,
 * }
 */
final class ManagedAgentsSandboxPathResourceParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsSandboxPathResourceParamsShape> */
    use SdkModel;

    /** @var 'sandbox_path' $type */
    #[Required(type: new ConstantOf('sandbox_path'))]
    public string $type = 'sandbox_path';

    /**
     * Absolute path of the folder or file. Up to 1024 printable ASCII characters, with no ".." segment and no template variable.
     */
    #[Required]
    public string $path;

    /**
     * What the path holds. Given to the model as context. Up to 1024 characters.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * How the agent should use the path. Given to the model as context. Up to 4096 characters.
     */
    #[Optional(nullable: true)]
    public ?string $instructions;

    /**
     * Whether the agent writes finished work here. If true, the model is told to put finished work there. Defaults to false, which null also selects.
     */
    #[Optional('is_output', nullable: true)]
    public ?bool $isOutput;

    /**
     * `new ManagedAgentsSandboxPathResourceParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsSandboxPathResourceParams::with(path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsSandboxPathResourceParams())->withPath(...)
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
    public static function with(
        string $path,
        ?string $description = null,
        ?string $instructions = null,
        ?bool $isOutput = null,
    ): self {
        $self = new self;

        $self['path'] = $path;

        null !== $description && $self['description'] = $description;
        null !== $instructions && $self['instructions'] = $instructions;
        null !== $isOutput && $self['isOutput'] = $isOutput;

        return $self;
    }

    /**
     * Absolute path of the folder or file. Up to 1024 printable ASCII characters, with no ".." segment and no template variable.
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

    /**
     * What the path holds. Given to the model as context. Up to 1024 characters.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * How the agent should use the path. Given to the model as context. Up to 4096 characters.
     */
    public function withInstructions(?string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * Whether the agent writes finished work here. If true, the model is told to put finished work there. Defaults to false, which null also selects.
     */
    public function withIsOutput(?bool $isOutput): self
    {
        $self = clone $this;
        $self['isOutput'] = $isOutput;

        return $self;
    }
}
