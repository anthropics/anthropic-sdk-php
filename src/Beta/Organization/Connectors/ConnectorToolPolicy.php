<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Beta\Organization\Connectors\ConnectorToolPolicy\MaxPermission;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The most that members may allow for one tool, set by an owner. The `*` entry
 * applies to tools without their own entry.
 *
 * @phpstan-type ConnectorToolPolicyShape = array{
 *   maxPermission: MaxPermission|value-of<MaxPermission>, toolName: string
 * }
 */
final class ConnectorToolPolicy implements BaseModel
{
    /** @use SdkModel<ConnectorToolPolicyShape> */
    use SdkModel;

    /**
     * The most a member may choose for the tool: `allow` (Claude calls it without asking), `ask` (the member approves each call) or `blocked` (the tool cannot be used).
     *
     * @var value-of<MaxPermission> $maxPermission
     */
    #[Required('max_permission', enum: MaxPermission::class)]
    public string $maxPermission;

    /**
     * The tool's name, or `*` for the connector-wide default.
     */
    #[Required('tool_name')]
    public string $toolName;

    /**
     * `new ConnectorToolPolicy()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConnectorToolPolicy::with(maxPermission: ..., toolName: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConnectorToolPolicy())->withMaxPermission(...)->withToolName(...)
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
     *
     * @param MaxPermission|value-of<MaxPermission> $maxPermission
     */
    public static function with(
        MaxPermission|string $maxPermission,
        string $toolName,
    ): self {
        $self = new self;

        $self['maxPermission'] = $maxPermission;
        $self['toolName'] = $toolName;

        return $self;
    }

    /**
     * The most a member may choose for the tool: `allow` (Claude calls it without asking), `ask` (the member approves each call) or `blocked` (the tool cannot be used).
     *
     * @param MaxPermission|value-of<MaxPermission> $maxPermission
     */
    public function withMaxPermission(MaxPermission|string $maxPermission): self
    {
        $self = clone $this;
        $self['maxPermission'] = $maxPermission;

        return $self;
    }

    /**
     * The tool's name, or `*` for the connector-wide default.
     */
    public function withToolName(string $toolName): self
    {
        $self = clone $this;
        $self['toolName'] = $toolName;

        return $self;
    }
}
