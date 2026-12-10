<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Parameters for answering an `agent.mcp_elicitation` event. Your application must send it while signed in as the person who created the session. Signing in at the link does not complete a consent: after it, the browser returns to your application, and your application reports that return on a route that AWS defines, with the credentials of whoever is signed in to your application in that browser.
 *
 * Send `accept` after that step, or in the other cases that `accept` lists. Amazon Bedrock can also send `accept` after that step, as the person. A second answer has no effect, so your application can always send its own. Send `decline` if the person says no, and `cancel` if the person leaves without choosing. An answer, an interrupt, an archive or a delete does not disable the link or take back a consent.
 *
 * The service applies only the first answer. A 200 response does not show that the service applied your answer. On a session that accepts events, a repeated answer gets a 200 response, and so does an answer after the call has ended. To find the applied answer, look in the session's event list, not a child thread's, for an event with this `mcp_elicitation_id`. If there is none, the elicitation still waits only if its id is in `stop_reason.event_ids` of the latest status event of a thread that is not `terminated`.
 *
 * A send-events request that holds this event can also hold other `user.mcp_elicitation_response` events and `user.interrupt` events, and fails with a 400 error if it holds any other type. Events apply in the order sent, so an `accept` followed by a `user.interrupt` that reaches the thread makes no tool call. If the service does not support MCP elicitation, a request that holds this event fails with a 400 error.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationResponseShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationResponse
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationResponseVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationResponse
 *
 * @phpstan-type BetaManagedAgentsBedrockUserMCPElicitationResponseEventParamsShape = array{
 *   mcpElicitationID: string,
 *   response: BetaManagedAgentsBedrockMCPElicitationResponseShape,
 *   type: 'user.mcp_elicitation_response',
 * }
 */
final class BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams implements BaseModel
{
    /**
     * @use SdkModel<BetaManagedAgentsBedrockUserMCPElicitationResponseEventParamsShape>
     */
    use SdkModel;

    /** @var 'user.mcp_elicitation_response' $type */
    #[Required(type: new ConstantOf('user.mcp_elicitation_response'))]
    public string $type = 'user.mcp_elicitation_response';

    /**
     * The id of the `agent.mcp_elicitation` event to answer. 1-128 characters, starting with `sevt_`. An id that matches no such event in the session fails with a 400 error. When the error has details, `error.details.error_code` is `mcp_elicitation_not_found`.
     */
    #[Required('mcp_elicitation_id')]
    public string $mcpElicitationID;

    /**
     * The answer, as an object with `type` set to `accept`, `decline` or `cancel`, for example `{"type": "accept"}`.
     *
     * @var BetaManagedAgentsBedrockMCPElicitationResponseVariants $response
     */
    #[Required(union: BetaManagedAgentsBedrockMCPElicitationResponse::class)]
    public BetaManagedAgentsBedrockMCPElicitationAccept|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel $response;

    /**
     * `new BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams::with(
     *   mcpElicitationID: ...,
     *   response: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams())
     *   ->withMCPElicitationID(...)
     *   ->withResponse(...)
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
     * @param BetaManagedAgentsBedrockMCPElicitationResponseShape $response
     */
    public static function with(
        string $mcpElicitationID,
        BetaManagedAgentsBedrockMCPElicitationAccept|array|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel $response,
    ): self {
        $self = new self;

        $self['mcpElicitationID'] = $mcpElicitationID;
        $self['response'] = $response;

        return $self;
    }

    /**
     * The id of the `agent.mcp_elicitation` event to answer. 1-128 characters, starting with `sevt_`. An id that matches no such event in the session fails with a 400 error. When the error has details, `error.details.error_code` is `mcp_elicitation_not_found`.
     */
    public function withMCPElicitationID(string $mcpElicitationID): self
    {
        $self = clone $this;
        $self['mcpElicitationID'] = $mcpElicitationID;

        return $self;
    }

    /**
     * The answer, as an object with `type` set to `accept`, `decline` or `cancel`, for example `{"type": "accept"}`.
     *
     * @param BetaManagedAgentsBedrockMCPElicitationResponseShape $response
     */
    public function withResponse(
        BetaManagedAgentsBedrockMCPElicitationAccept|array|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel $response,
    ): self {
        $self = clone $this;
        $self['response'] = $response;

        return $self;
    }

    /**
     * @param 'user.mcp_elicitation_response' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
