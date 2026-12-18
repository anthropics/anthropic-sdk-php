<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams;
use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams\Order;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams\Status;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEventParams;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockAgentWithOverridesParams;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSession;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionAgentUpdate;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItem;
use Anthropic\Beta\Sessions\BetaManagedAgentsAgentParams;
use Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit;
use Anthropic\Beta\Sessions\BetaManagedAgentsDeletedSession;
use Anthropic\BidirectionalPageCursor;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\BedrockSessionsContract;
use Anthropic\Services\Beta\Bedrock\Sessions\BedrockEventsService;
use Anthropic\Services\Beta\Bedrock\Sessions\BedrockThreadsService;

/**
 * @phpstan-import-type AgentShape from \Anthropic\Beta\Bedrock\Sessions\BedrockSessionCreateParams\Agent
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 * @phpstan-import-type BetaManagedAgentsAWSRoleExecutionIdentityParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams
 * @phpstan-import-type BetaManagedAgentsBedrockUserMessageEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEventParams
 * @phpstan-import-type ManagedAgentsBedrockSessionResourceParamsShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResourceParams
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type ManagedAgentsBedrockSessionAgentUpdateShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionAgentUpdate
 */
final class BedrockSessionsService implements BedrockSessionsContract
{
    /**
     * @api
     */
    public BedrockSessionsRawService $raw;

    /**
     * @api
     */
    public BedrockEventsService $events;

    /**
     * @api
     */
    public BedrockThreadsService $threads;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BedrockSessionsRawService($client);
        $this->events = new BedrockEventsService($client);
        $this->threads = new BedrockThreadsService($client);
    }

    /**
     * @api
     *
     * Creates a session. In a session that has an `s3_mount` or `s3_object` resource, a request with `initial_events` tries to start the sandbox and does not wait for it: if the sandbox does not start, the session is still created. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. Messages the session accepted in `initial_events` are kept if the sandbox does not start, so do not send them again. In a session with no S3 resource and no S3 skills folder, a request with `initial_events` can wait for the sandbox and fail if it does not start.
     *
     * @param AgentShape $agent Body param: Agent identifier. Accepts the `agent` ID string, which pins the latest version for the session, or an `agent` object with both id and version specified.
     * @param string $environmentID Body param: ARN of the sandbox where the session's built-in tools run. Up to 2048 printable ASCII characters, with no space and no `#`.
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape $budget Body param: Enforced spend ceiling for the session. Omit to create an uncapped session. Every model the session can run (the agent's model and the model of each agent in its `multiagent` roster) must have a list price, or the request fails with a 400 error. If the service does not support this field, the request fails with a 400 error that names `budget`, and the session is not created. A retry does not help. A session created without this field has no spend ceiling, so send the request again without it only if you accept that.
     * @param BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape $executionIdentity Body param: The IAM role that the session runs as, in your account, as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. It is not the execution role of the sandbox that `environment_id` names. `role_arn` is the older name for this field. New code uses this field. A request with both fails with a 400 error. If the agent has a list of allowed roles, which no response shows, the role must be in that list, also when the session takes the agent's role, or the request fails with a 400 error. If that happens, use a new agent, which has no list.
     *
     * If you sign in as an IAM role, name the role here. If you leave out this field and `role_arn`, Amazon Bedrock can add a role, the session can take the agent's `execution_identity`, or the request can fail with a 400 error. To be sure of the role, name it.
     *
     * If you signed in through an identity provider (`person_actor`), you cannot name a role: a request that holds this field or `role_arn` fails. Amazon Bedrock can also refuse every agent operation, such as create agent and list agents. Leave out this field and `role_arn`, and send in `agent` only the ID of an agent that has an `execution_identity`. Only a caller that signs in as an IAM role can create that agent and give you its ID. The session runs as the agent's role. A create-session request on an agent with no role fails with a 400 error.
     * @param list<BetaManagedAgentsBedrockUserMessageEventParams|BetaManagedAgentsBedrockUserMessageEventParamsShape>|null $initialEvents Body param: Initial events to send to the `session` at creation, processed in order. Supports only `user.message` events. Maximum 50 events. Null is treated as absent.
     * @param array<string,string> $metadata Body param: Arbitrary key-value metadata attached to the session. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
     * @param list<ManagedAgentsBedrockSessionResourceParamsShape>|null $resources Body param: Resources for the session's sandbox. Maximum 8 `memory_store` entries, and 20 of the other types together. Null is treated as absent.
     * @param string $roleARN Body param: IAM role the session runs as, in your account. Up to 2048 characters. This is the older name for `execution_identity`, and every rule in that field's text applies to it. A request with both fields fails with a 400 error. An empty string does not leave this field out: the request fails with a 400 error.
     * @param string|null $title Body param: Human-readable session title.
     * @param string|null $workingDirectory Body param: Absolute path in the sandbox where the session's built-in tools start. Up to 1024 printable ASCII characters, with no ".." segment. Defaults to `/mnt/workspace`, which null and an empty string also select.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string|BetaManagedAgentsAgentParams|array|ManagedAgentsBedrockAgentWithOverridesParams $agent,
        string $environmentID,
        BetaManagedAgentsBudgetLimit|array|null $budget = null,
        BetaManagedAgentsAWSRoleExecutionIdentityParams|array|null $executionIdentity = null,
        ?array $initialEvents = null,
        ?array $metadata = null,
        ?array $resources = null,
        ?string $roleARN = null,
        ?string $title = null,
        ?string $workingDirectory = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockSession {
        $params = Util::removeNulls(
            [
                'agent' => $agent,
                'environmentID' => $environmentID,
                'budget' => $budget,
                'executionIdentity' => $executionIdentity,
                'initialEvents' => $initialEvents,
                'metadata' => $metadata,
                'resources' => $resources,
                'roleARN' => $roleARN,
                'title' => $title,
                'workingDirectory' => $workingDirectory,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get Session
     *
     * @param string $sessionID Unique identifier of the session to retrieve.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $sessionID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockSession {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($sessionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update Session
     *
     * @param string $sessionID Path param: Unique identifier of the session to update.
     * @param ManagedAgentsBedrockSessionAgentUpdate|ManagedAgentsBedrockSessionAgentUpdateShape|null $agent Body param: Agent configuration update. Only `tools` and `mcp_servers` are updatable mid-session. The session must not be running. Null is treated as absent.
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget Body param: Enforced spend ceiling for the session. Set an object to replace the budget of a session that was created with one, or `null` to remove it; omit this field to keep the budget. A budget cannot be added to a session created without one, and a removed budget cannot be re-added. You can change the budget until the session is terminated. An object fails with a 400 error if its `max_list_cost` is at or below the session's consumed list cost, or if the session has used a model that has no list price. `null` skips those two checks, and changes nothing on a session that has no budget. A change restarts the work that the budget stopped, with no new event from the client. In a session that has an `s3_mount` or `s3_object` resource, restarting the work also starts the sandbox if none is running. If the sandbox does not start, the update still succeeds. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. If the service does not support this field, the request fails with a 400 error that names `budget`, even with `null`, and nothing is saved. A retry does not help. To make the other changes, send the request again without this field. The session's budget then stays as it was.
     * @param array<string,string|null>|null $metadata Body param: Changes to the metadata. Set a key to a string to add or replace it, or to null to delete it. Omit this field to keep the metadata as it is. Do not set the whole field to null. It does not clear the metadata: the service either ignores the null or fails the request with a 400 error and saves nothing. To clear the metadata, set each key to null.
     * @param string|null $title Body param: Human-readable session title. Null leaves the title unchanged.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $sessionID,
        ManagedAgentsBedrockSessionAgentUpdate|array|null $agent = null,
        BetaManagedAgentsBudgetLimit|array|null $budget = null,
        ?array $metadata = null,
        ?string $title = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockSession {
        $params = Util::removeNulls(
            [
                'agent' => $agent,
                'budget' => $budget,
                'metadata' => $metadata,
                'title' => $title,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($sessionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List Sessions
     *
     * @param string $agentID Query param: Filter sessions created with this agent ID.
     * @param int $agentVersion Query param: Filter by agent version. Only applies when `agent_id` is also set.
     * @param \DateTimeInterface $createdAtGt Query param: Return sessions created after this time (exclusive).
     * @param \DateTimeInterface $createdAtGte Query param: Return sessions created at or after this time (inclusive).
     * @param \DateTimeInterface $createdAtLt Query param: Return sessions created before this time (exclusive).
     * @param \DateTimeInterface $createdAtLte Query param: Return sessions created at or before this time (inclusive).
     * @param bool $createdByMe Query param: When true, returns only sessions that the caller created. Default: false.
     * @param bool $includeArchived Query param: When true, includes archived sessions. Default: false (exclude archived).
     * @param int $limit Query param: Maximum results per page. Default 100, maximum 100.
     * @param string $memoryStoreID Query param: Filter sessions whose resources contain a `memory_store` with this memory store ID.
     * @param Order|value-of<Order> $order Query param: Sort direction for results, ordered by `created_at`. Defaults to `desc` (newest first).
     * @param string $page Query param: Opaque pagination cursor from a previous response.
     * @param list<Status|value-of<Status>> $statuses Query param: Filter by session status. Repeat the parameter to match any of multiple statuses.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return BidirectionalPageCursor<ManagedAgentsBedrockSessionListItem>
     *
     * @throws APIException
     */
    public function list(
        ?string $agentID = null,
        ?int $agentVersion = null,
        ?\DateTimeInterface $createdAtGt = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLt = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?bool $createdByMe = null,
        ?bool $includeArchived = null,
        ?int $limit = null,
        ?string $memoryStoreID = null,
        Order|string|null $order = null,
        ?string $page = null,
        ?array $statuses = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BidirectionalPageCursor {
        $params = Util::removeNulls(
            [
                'agentID' => $agentID,
                'agentVersion' => $agentVersion,
                'createdAtGt' => $createdAtGt,
                'createdAtGte' => $createdAtGte,
                'createdAtLt' => $createdAtLt,
                'createdAtLte' => $createdAtLte,
                'createdByMe' => $createdByMe,
                'includeArchived' => $includeArchived,
                'limit' => $limit,
                'memoryStoreID' => $memoryStoreID,
                'order' => $order,
                'page' => $page,
                'statuses' => $statuses,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete Session
     *
     * @param string $sessionID Unique identifier of the session to delete.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $sessionID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaManagedAgentsDeletedSession {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($sessionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Archive Session
     *
     * @param string $sessionID Unique identifier of the session to archive.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $sessionID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockSession {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($sessionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
