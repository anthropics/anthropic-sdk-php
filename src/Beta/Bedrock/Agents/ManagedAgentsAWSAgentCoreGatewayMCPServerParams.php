<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * MCP server connection through an Amazon Bedrock AgentCore gateway.
 *
 * @phpstan-type ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape = array{
 *   gatewayARN: string, name: string, type: 'aws_agentcore_gateway'
 * }
 */
final class ManagedAgentsAWSAgentCoreGatewayMCPServerParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape> */
    use SdkModel;

    /** @var 'aws_agentcore_gateway' $type */
    #[Required(type: new ConstantOf('aws_agentcore_gateway'))]
    public string $type = 'aws_agentcore_gateway';

    /**
     * ARN of the gateway. Each server of an agent names a different gateway.
     */
    #[Required('gateway_arn')]
    public string $gatewayARN;

    /**
     * Unique name for this server, referenced by mcp_toolset configurations. 1-255 characters.
     */
    #[Required]
    public string $name;

    /**
     * `new ManagedAgentsAWSAgentCoreGatewayMCPServerParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsAWSAgentCoreGatewayMCPServerParams::with(
     *   gatewayARN: ...,
     *   name: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsAWSAgentCoreGatewayMCPServerParams())
     *   ->withGatewayARN(...)
     *   ->withName(...)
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
    public static function with(string $gatewayARN, string $name): self
    {
        $self = new self;

        $self['gatewayARN'] = $gatewayARN;
        $self['name'] = $name;

        return $self;
    }

    /**
     * ARN of the gateway. Each server of an agent names a different gateway.
     */
    public function withGatewayARN(string $gatewayARN): self
    {
        $self = clone $this;
        $self['gatewayARN'] = $gatewayARN;

        return $self;
    }

    /**
     * Unique name for this server, referenced by mcp_toolset configurations. 1-255 characters.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param 'aws_agentcore_gateway' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
