<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A folder or file that the session's sandbox already holds.
 *
 * @phpstan-type ManagedAgentsSandboxPathResourceShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   description: string|null,
 *   instructions: string|null,
 *   isOutput: bool,
 *   path: string,
 *   type: 'sandbox_path',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class ManagedAgentsSandboxPathResource implements BaseModel
{
    /** @use SdkModel<ManagedAgentsSandboxPathResourceShape> */
    use SdkModel;

    /** @var 'sandbox_path' $type */
    #[Required(type: new ConstantOf('sandbox_path'))]
    public string $type = 'sandbox_path';

    /**
     * Unique identifier of the resource.
     */
    #[Required]
    public string $id;

    /**
     * When the resource was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * What the path holds. Null if unset.
     */
    #[Required]
    public ?string $description;

    /**
     * How the agent should use the path. Null if unset.
     */
    #[Required]
    public ?string $instructions;

    /**
     * Whether the agent writes finished work here.
     */
    #[Required('is_output')]
    public bool $isOutput;

    /**
     * Absolute path of the folder or file.
     */
    #[Required]
    public string $path;

    /**
     * When the resource was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new ManagedAgentsSandboxPathResource()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsSandboxPathResource::with(
     *   id: ...,
     *   createdAt: ...,
     *   description: ...,
     *   instructions: ...,
     *   isOutput: ...,
     *   path: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsSandboxPathResource())
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withDescription(...)
     *   ->withInstructions(...)
     *   ->withIsOutput(...)
     *   ->withPath(...)
     *   ->withUpdatedAt(...)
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
        string $id,
        \DateTimeInterface $createdAt,
        ?string $description,
        ?string $instructions,
        bool $isOutput,
        string $path,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['description'] = $description;
        $self['instructions'] = $instructions;
        $self['isOutput'] = $isOutput;
        $self['path'] = $path;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Unique identifier of the resource.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the resource was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * What the path holds. Null if unset.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * How the agent should use the path. Null if unset.
     */
    public function withInstructions(?string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * Whether the agent writes finished work here.
     */
    public function withIsOutput(bool $isOutput): self
    {
        $self = clone $this;
        $self['isOutput'] = $isOutput;

        return $self;
    }

    /**
     * Absolute path of the folder or file.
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
     * When the resource was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
