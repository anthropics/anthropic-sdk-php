<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A link that the MCP server asks the person to open. The MCP server writes both the link and the message, and the service checks the form of the link and its host, not the page that it leads to. Every AWS account shares that host, so the host does not show who made the link or where it leads. Treat the link and the message as untrusted content from the MCP server. Show the person the whole link and which MCP server asks (`mcp_server_name` on the `agent.mcp_elicitation` event). Do not fetch or open the link until the person chooses to. Open it in a browser view that neither your application nor a model can read.
 *
 * @phpstan-type BetaManagedAgentsBedrockMCPElicitationURLRequestShape = array{
 *   message: string, type: 'url', url: string|null
 * }
 */
final class BetaManagedAgentsBedrockMCPElicitationURLRequest implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockMCPElicitationURLRequestShape> */
    use SdkModel;

    /** @var 'url' $type */
    #[Required(type: new ConstantOf('url'))]
    public string $type = 'url';

    /**
     * Plain text from the MCP server, at most 10,000 characters. Empty when the MCP server gave none. The service takes the link out of this text: a word that holds the link's host reads `[link removed]`, and the whole text reads `[link removed]` when another word holds a part of the link that can be secret. Show it as plain text. Do not turn any address in it into a clickable link.
     */
    #[Required]
    public string $message;

    /**
     * The link, an `https` address of at most 8,192 bytes on the host `bedrock-agentcore.{region}.amazonaws.com`, where `{region}` is the AWS Region in the gateway's `gateway_arn`, with no port, user name or password. Only the person who created the session can read it. Every other caller gets null: to get the link, your application must read this event while signed in as that person.
     */
    #[Required]
    public ?string $url;

    /**
     * `new BetaManagedAgentsBedrockMCPElicitationURLRequest()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockMCPElicitationURLRequest::with(message: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockMCPElicitationURLRequest())
     *   ->withMessage(...)
     *   ->withURL(...)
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
    public static function with(string $message, ?string $url): self
    {
        $self = new self;

        $self['message'] = $message;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Plain text from the MCP server, at most 10,000 characters. Empty when the MCP server gave none. The service takes the link out of this text: a word that holds the link's host reads `[link removed]`, and the whole text reads `[link removed]` when another word holds a part of the link that can be secret. Show it as plain text. Do not turn any address in it into a clickable link.
     */
    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * @param 'url' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The link, an `https` address of at most 8,192 bytes on the host `bedrock-agentcore.{region}.amazonaws.com`, where `{region}` is the AWS Region in the gateway's `gateway_arn`, with no port, user name or password. Only the person who created the session can read it. Every other caller gets null: to get the link, your application must read this event while signed in as that person.
     */
    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
