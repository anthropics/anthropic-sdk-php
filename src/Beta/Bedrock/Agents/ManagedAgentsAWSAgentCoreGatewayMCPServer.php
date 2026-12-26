<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * MCP server connection through an Amazon Bedrock AgentCore gateway as returned in API responses.
 *
 * @phpstan-type ManagedAgentsAWSAgentCoreGatewayMCPServerShape = array{
 *   gatewayARN: string, name: string, type: 'aws_agentcore_gateway'
 * }
 */
final class ManagedAgentsAWSAgentCoreGatewayMCPServer implements BaseModel
{
    /** @use SdkModel<ManagedAgentsAWSAgentCoreGatewayMCPServerShape> */
    use SdkModel;

    /** @var 'aws_agentcore_gateway' $type */
    #[Required(type: new ConstantOf('aws_agentcore_gateway'))]
    public string $type = 'aws_agentcore_gateway';

    /**
     * ARN of the gateway.
     */
    #[Required('gateway_arn')]
    public string $gatewayARN;

    /**
     * Unique name of this server, referenced by mcp_toolset configurations.
     */
    #[Required]
    public string $name;

    /**
     * `new ManagedAgentsAWSAgentCoreGatewayMCPServer()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsAWSAgentCoreGatewayMCPServer::with(gatewayARN: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsAWSAgentCoreGatewayMCPServer())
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
     * ARN of the gateway.
     */
    public function withGatewayARN(string $gatewayARN): self
    {
        $self = clone $this;
        $self['gatewayARN'] = $gatewayARN;

        return $self;
    }

    /**
     * Unique name of this server, referenced by mcp_toolset configurations.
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
