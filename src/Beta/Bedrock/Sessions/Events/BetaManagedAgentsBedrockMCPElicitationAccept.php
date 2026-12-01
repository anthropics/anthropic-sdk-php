<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Send this in any of three cases: your application has completed the consent (see the parameters of `user.mcp_elicitation_response`), the person has already given the same consent at a different link, or the person needs a new link. The service then makes the tool call again with the same input, and writes no second `agent.mcp_tool_use` event. If the tool is by then removed or disabled, or the `mcp_servers` entry of that name has changed, the service does not make the call, and the tool call ends with an error result. If the first call already changed something, that change can happen twice. `accept` does not show that the consent succeeded: only the MCP server knows that, and it can ask again with a new `agent.mcp_elicitation`.
 *
 * @phpstan-type BetaManagedAgentsBedrockMCPElicitationAcceptShape = array{
 *   type: 'accept'
 * }
 */
final class BetaManagedAgentsBedrockMCPElicitationAccept implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockMCPElicitationAcceptShape> */
    use SdkModel;

    /** @var 'accept' $type */
    #[Required(type: new ConstantOf('accept'))]
    public string $type = 'accept';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'accept' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
