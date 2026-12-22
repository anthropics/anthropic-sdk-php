<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\Batches\BatchCreateParams\Request;

use Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\ServiceTier;
use Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\Speed;
use Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\System;
use Anthropic\Beta\Messages\BetaBillingPolicy;
use Anthropic\Beta\Messages\BetaCacheControlEphemeral;
use Anthropic\Beta\Messages\BetaCompactionConfig;
use Anthropic\Beta\Messages\BetaContainerParams;
use Anthropic\Beta\Messages\BetaContextManagementConfig;
use Anthropic\Beta\Messages\BetaDiagnosticsParam;
use Anthropic\Beta\Messages\BetaFallbackCreditTokenParam;
use Anthropic\Beta\Messages\BetaFallbacksParam;
use Anthropic\Beta\Messages\BetaJSONOutputFormat;
use Anthropic\Beta\Messages\BetaMessageParam;
use Anthropic\Beta\Messages\BetaMessageThreadParam;
use Anthropic\Beta\Messages\BetaMetadata;
use Anthropic\Beta\Messages\BetaOutputConfig;
use Anthropic\Beta\Messages\BetaRequestMCPServerURLDefinition;
use Anthropic\Beta\Messages\BetaResumptionDisabled;
use Anthropic\Beta\Messages\BetaResumptionEnabled;
use Anthropic\Beta\Messages\BetaResumptionParam;
use Anthropic\Beta\Messages\BetaThinkingConfigAdaptive;
use Anthropic\Beta\Messages\BetaThinkingConfigBetweenTools;
use Anthropic\Beta\Messages\BetaThinkingConfigDisabled;
use Anthropic\Beta\Messages\BetaThinkingConfigEnabled;
use Anthropic\Beta\Messages\BetaThinkingConfigParam;
use Anthropic\Beta\Messages\BetaThreadContinueParams;
use Anthropic\Beta\Messages\BetaThreadCreateParams;
use Anthropic\Beta\Messages\BetaToolChoice;
use Anthropic\Beta\Messages\BetaToolChoiceAny;
use Anthropic\Beta\Messages\BetaToolChoiceAuto;
use Anthropic\Beta\Messages\BetaToolChoiceNone;
use Anthropic\Beta\Messages\BetaToolChoiceTool;
use Anthropic\Beta\Messages\BetaToolUnion;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Messages\Model;

/**
 * Messages API creation parameters for the individual request.
 *
 * See the [Messages API reference](https://platform.claude.com/docs/en/api/messages) for full documentation on available parameters.
 *
 * @phpstan-import-type BetaMessageParamShape from \Anthropic\Beta\Messages\BetaMessageParam
 * @phpstan-import-type BetaBillingPolicyShape from \Anthropic\Beta\Messages\BetaBillingPolicy
 * @phpstan-import-type BetaCacheControlEphemeralShape from \Anthropic\Beta\Messages\BetaCacheControlEphemeral
 * @phpstan-import-type BetaCompactionConfigShape from \Anthropic\Beta\Messages\BetaCompactionConfig
 * @phpstan-import-type ContainerShape from \Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\Container
 * @phpstan-import-type BetaContextManagementConfigShape from \Anthropic\Beta\Messages\BetaContextManagementConfig
 * @phpstan-import-type BetaDiagnosticsParamShape from \Anthropic\Beta\Messages\BetaDiagnosticsParam
 * @phpstan-import-type FallbackCreditTokenShape from \Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\FallbackCreditToken
 * @phpstan-import-type BetaFallbacksParamShape from \Anthropic\Beta\Messages\BetaFallbacksParam
 * @phpstan-import-type BetaRequestMCPServerURLDefinitionShape from \Anthropic\Beta\Messages\BetaRequestMCPServerURLDefinition
 * @phpstan-import-type BetaMetadataShape from \Anthropic\Beta\Messages\BetaMetadata
 * @phpstan-import-type BetaOutputConfigShape from \Anthropic\Beta\Messages\BetaOutputConfig
 * @phpstan-import-type BetaJSONOutputFormatShape from \Anthropic\Beta\Messages\BetaJSONOutputFormat
 * @phpstan-import-type BetaResumptionParamShape from \Anthropic\Beta\Messages\BetaResumptionParam
 * @phpstan-import-type SystemShape from \Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\System
 * @phpstan-import-type BetaThinkingConfigParamShape from \Anthropic\Beta\Messages\BetaThinkingConfigParam
 * @phpstan-import-type BetaMessageThreadParamShape from \Anthropic\Beta\Messages\BetaMessageThreadParam
 * @phpstan-import-type BetaToolChoiceShape from \Anthropic\Beta\Messages\BetaToolChoice
 * @phpstan-import-type BetaToolUnionShape from \Anthropic\Beta\Messages\BetaToolUnion
 * @phpstan-import-type BetaMessageParamVariants from \Anthropic\Beta\Messages\BetaMessageParam
 * @phpstan-import-type ContainerVariants from \Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\Container
 * @phpstan-import-type FallbackCreditTokenVariants from \Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\FallbackCreditToken
 * @phpstan-import-type BetaFallbacksParamVariants from \Anthropic\Beta\Messages\BetaFallbacksParam
 * @phpstan-import-type BetaResumptionParamVariants from \Anthropic\Beta\Messages\BetaResumptionParam
 * @phpstan-import-type SystemVariants from \Anthropic\Beta\Messages\Batches\BatchCreateParams\Request\Params\System
 * @phpstan-import-type BetaThinkingConfigParamVariants from \Anthropic\Beta\Messages\BetaThinkingConfigParam
 * @phpstan-import-type BetaMessageThreadParamVariants from \Anthropic\Beta\Messages\BetaMessageThreadParam
 * @phpstan-import-type BetaToolChoiceVariants from \Anthropic\Beta\Messages\BetaToolChoice
 * @phpstan-import-type BetaToolUnionVariants from \Anthropic\Beta\Messages\BetaToolUnion
 *
 * @phpstan-type ParamsShape = array{
 *   maxTokens: int,
 *   messages: list<BetaMessageParamShape>,
 *   model: string|Model|value-of<Model>,
 *   billingPolicy?: null|BetaBillingPolicy|BetaBillingPolicyShape,
 *   cacheControl?: null|BetaCacheControlEphemeral|BetaCacheControlEphemeralShape,
 *   compaction?: null|BetaCompactionConfig|BetaCompactionConfigShape,
 *   container?: ContainerShape|null,
 *   contextManagement?: null|BetaContextManagementConfig|BetaContextManagementConfigShape,
 *   diagnostics?: null|BetaDiagnosticsParam|BetaDiagnosticsParamShape,
 *   fallbackCreditToken?: FallbackCreditTokenShape|null,
 *   fallbacks?: BetaFallbacksParamShape|null,
 *   inferenceGeo?: string|null,
 *   mcpServers?: list<BetaRequestMCPServerURLDefinition|BetaRequestMCPServerURLDefinitionShape>|null,
 *   metadata?: null|BetaMetadata|BetaMetadataShape,
 *   outputConfig?: null|BetaOutputConfig|BetaOutputConfigShape,
 *   outputFormat?: null|BetaJSONOutputFormat|BetaJSONOutputFormatShape,
 *   resumption?: BetaResumptionParamShape|null,
 *   serverTimeoutMinutes?: int|null,
 *   serviceTier?: null|ServiceTier|value-of<ServiceTier>,
 *   speed?: null|Speed|value-of<Speed>,
 *   stopSequences?: list<string>|null,
 *   stream?: bool|null,
 *   system?: SystemShape|null,
 *   thinking?: BetaThinkingConfigParamShape|null,
 *   thread?: BetaMessageThreadParamShape|null,
 *   toolChoice?: BetaToolChoiceShape|null,
 *   tools?: list<BetaToolUnionShape>|null,
 * }
 */
final class Params implements BaseModel
{
    /** @use SdkModel<ParamsShape> */
    use SdkModel;

    /**
     * The maximum number of tokens to generate before stopping.
     *
     * Note that our models may stop _before_ reaching this maximum. The limit applies to each call to the requested model. A request that uses server tools can call the model more than once, so `usage.output_tokens` can exceed `max_tokens`.
     *
     * Set to `0` to populate the [prompt cache](https://platform.claude.com/docs/en/build-with-claude/prompt-caching#pre-warming-the-cache) without generating a response.
     *
     * Different models have different maximum values for this parameter.  See [models](https://platform.claude.com/docs/en/about-claude/models/overview) for details.
     */
    #[Required('max_tokens')]
    public int $maxTokens;

    /**
     * Input messages.
     *
     * Our models are trained to operate on alternating `user` and `assistant` conversational turns. When creating a new `Message`, you specify the prior conversational turns with the `messages` parameter, and the model then generates the next `Message` in the conversation. Consecutive `user` or `assistant` turns in your request will be combined into a single turn.
     *
     * Each input message must be an object with a `role` and `content`. You can specify a single `user`-role message, or you can include multiple `user` and `assistant` messages.
     *
     * If the final message uses the `assistant` role, the response content will continue immediately from the content in that message. This can be used to constrain part of the model's response. This is called prefill. On models that don't support prefill, creating a message that ends with a partial `assistant` response returns a 400 error. See [Prefill not supported](https://platform.claude.com/docs/en/api/errors#prefill-not-supported).
     *
     * Example with a single `user` message:
     *
     * ```json
     * [{"role": "user", "content": "Hello, Claude"}]
     * ```
     *
     * Example with multiple conversational turns:
     *
     * ```json
     * [
     *   {"role": "user", "content": "Hello there."},
     *   {"role": "assistant", "content": "Hi, I'm Claude. How can I help you?"},
     *   {"role": "user", "content": "Can you explain LLMs in plain English?"},
     * ]
     * ```
     *
     * Example with a partially-filled response from Claude, for models that support prefill:
     *
     * ```json
     * [
     *   {"role": "user", "content": "What's the Greek name for Sun? (A) Sol (B) Helios (C) Sun"},
     *   {"role": "assistant", "content": "The best answer is ("},
     * ]
     * ```
     *
     * Each input message `content` may be either a single `string` or an array of content blocks, where each block has a specific `type`. Using a `string` for `content` is shorthand for an array of one content block of type `"text"`. The following input messages are equivalent:
     *
     * ```json
     * {"role": "user", "content": "Hello, Claude"}
     * ```
     *
     * ```json
     * {"role": "user", "content": [{"type": "text", "text": "Hello, Claude"}]}
     * ```
     *
     * See [input examples](https://platform.claude.com/docs/en/build-with-claude/working-with-messages).
     *
     * Note that if you want to include a [system prompt](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices#give-claude-a-role), you can use the top-level `system` parameter.
     *
     * There is a limit of 100,000 messages in a single request.
     *
     * @var list<BetaMessageParamVariants> $messages
     */
    #[Required(list: BetaMessageParam::class)]
    public array $messages;

    /**
     * The model that will complete your prompt.
     *
     * See [models](https://docs.anthropic.com/en/docs/models-overview) for additional details and options.
     *
     * @var string|value-of<Model> $model
     */
    #[Required(enum: Model::class)]
    public string $model;

    /**
     * Declares which organization is billed for this request. `{"type": "billing_policy", "bill_to": "user_profile"}` bills the customer behind the user profile named in the `anthropic-user-profile-id` header, instead of your organization. If that customer has not linked an Anthropic organization to the profile, or has not allowed your organization to bill it, the request is rejected rather than billed to you. Omit the field, or send `"bill_to": "self"` (the default), to be billed as usual.
     *
     * Message Batches does not currently support billing the customer behind a user profile. In a batch, omit the field or send `"bill_to": "self"`. A request in a batch that sets `"bill_to": "user_profile"` gets an `errored` result with an `invalid_request_error`, nobody is billed for it, and the batch's other requests run as usual.
     */
    #[Optional('billing_policy', nullable: true)]
    public ?BetaBillingPolicy $billingPolicy;

    /**
     * Top-level cache control automatically applies a cache_control marker to the last cacheable block in the request.
     */
    #[Optional('cache_control', nullable: true)]
    public ?BetaCacheControlEphemeral $cacheControl;

    /**
     * Compaction configuration.
     *
     * When set on `POST /v1/messages`, the request is a compaction request: the conversation in `messages` is summarized and the response holds only the resulting `compaction` block (`stop_reason` `"compaction"`), which later requests send first in `messages` in place of the messages it summarizes. `POST /v1/messages/count_tokens` accepts this parameter and ignores it: the count it returns is for the conversation in `messages` as sent. Cannot be combined with `context_management`.
     */
    #[Optional(nullable: true)]
    public ?BetaCompactionConfig $compaction;

    /**
     * Container identifier for reuse across requests.
     *
     * @var ContainerVariants|null $container
     */
    #[Optional(nullable: true)]
    public string|BetaContainerParams|null $container;

    /**
     * Context management configuration.
     *
     * This allows you to control how Claude manages context across multiple requests, such as whether to clear function results or not.
     */
    #[Optional('context_management', nullable: true)]
    public ?BetaContextManagementConfig $contextManagement;

    /**
     * Request-level diagnostics. Supply `previous_message_id` to have the response include `diagnostics.cache_miss_reason` explaining any prompt-cache divergence from that prior request.
     */
    #[Optional(nullable: true)]
    public ?BetaDiagnosticsParam $diagnostics;

    /**
     * The `fallback_credit_token` from a prior refusal's `stop_details`.
     *
     * When a preceding request was refused and returned a `fallback_credit_token`,
     * pass that code here on the retry to have the retry's cache-creation tokens
     * for the prefix that was warm on the refused model billed at the cache-read
     * rate. Must be redeemed by the same organization and workspace, with the same
     * request body (optionally extended by one appended `assistant` message whose
     * content is the partial text — with any trailing whitespace stripped from
     * the final text block — and paired server-tool blocks streamed before the
     * refusal; the appended-assistant form is not available for requests with
     * `output_format` set or forced `tool_choice`), on an eligible fallback
     * model, on the same platform,
     * and within 5 minutes of the refusal; a mismatch is a 400. A token minted
     * mid-server-tool-loop whose partial content was continuable may only be
     * redeemed with the appended-assistant form — if an exact-body retry is
     * rejected with a 400 saying the token must be redeemed by continuing the
     * partial response, retry with the appended-assistant form instead.
     *
     * When the appended-assistant form is used on a model that otherwise disallows
     * assistant-turn prefill, this token also authorizes that one prefill.
     *
     * @var FallbackCreditTokenVariants|null $fallbackCreditToken
     */
    #[Optional('fallback_credit_token', nullable: true)]
    public string|BetaFallbackCreditTokenParam|null $fallbackCreditToken;

    /**
     * Opt-in server-side retry on one or more substitute models when the requested model declines for policy reasons. Tried in order: if the first entry also declines, the second is tried, and so on. Some models don't support fallbacks; on those models, a list of fallback models returns a 400 error. See [Server-side fallback](https://platform.claude.com/docs/en/build-with-claude/refusals-and-fallback#server-side-fallback). The string "default" requests the requested model's server-defined default fallback configuration. On a model that doesn't support fallbacks, the request runs on the requested model alone, so a declined request stays declined.
     *
     * @var BetaFallbacksParamVariants|null $fallbacks
     */
    #[Optional(union: BetaFallbacksParam::class, nullable: true)]
    public string|array|null $fallbacks;

    /**
     * Specifies the geographic region for inference processing. If not specified, the workspace's `default_inference_geo` is used.
     */
    #[Optional('inference_geo', nullable: true)]
    public ?string $inferenceGeo;

    /**
     * MCP servers to be utilized in this request
     *
     * @var list<BetaRequestMCPServerURLDefinition>|null $mcpServers
     */
    #[Optional('mcp_servers', list: BetaRequestMCPServerURLDefinition::class)]
    public ?array $mcpServers;

    /**
     * An object describing metadata about the request.
     */
    #[Optional]
    public ?BetaMetadata $metadata;

    /**
     * Configuration options for the model's output, such as the output format.
     */
    #[Optional('output_config')]
    public ?BetaOutputConfig $outputConfig;

    /**
     * @deprecated Use `output_config.format` instead. This parameter will be removed in a future release.
     *
     * A schema to specify Claude's output format in responses. `output_config.format` replaces this parameter. See [structured outputs](https://platform.claude.com/docs/en/build-with-claude/structured-outputs)
     */
    #[Optional('output_format', nullable: true)]
    public ?BetaJSONOutputFormat $outputFormat;

    /**
     * With `{"type": "enabled"}`, a response that stops at `max_tokens`, the server timeout, `pause_turn` or a refusal leaves any incomplete block out of `content`, and `stop_details.resumption` says whether a token continues the turn. After a refusal, the token is for another model. `{"type": "disabled"}`, the default, returns no token.
     *
     * @var BetaResumptionParamVariants|null $resumption
     */
    #[Optional(union: BetaResumptionParam::class, nullable: true)]
    public BetaResumptionEnabled|BetaResumptionDisabled|null $resumption;

    /**
     * How many minutes the server works on the request: an integer from 15 to 60. The default is 60. The value is an upper bound and is not precise. A request that is still running at the timeout ends in a `timeout_error`. With `resumption` enabled, it ends with `stop_reason: "server_timeout"` instead, unless it has no new output or the server cannot stop it cleanly. A client that enables `resumption` can set its own timeout to the same value.
     */
    #[Optional('server_timeout_minutes', nullable: true)]
    public ?int $serverTimeoutMinutes;

    /**
     * Determines whether to use priority capacity (if available) or standard capacity for this request.
     *
     * Anthropic offers different levels of service for your API requests. See [service-tiers](https://platform.claude.com/docs/en/api/service-tiers) for details.
     *
     * @var value-of<ServiceTier>|null $serviceTier
     */
    #[Optional('service_tier', enum: ServiceTier::class)]
    public ?string $serviceTier;

    /**
     * The inference speed mode for this request. `"fast"` enables high output-tokens-per-second inference.
     *
     * Some models require the `fast-mode-2026-02-01` beta header when `speed` is `"fast"`. See [fast mode](https://platform.claude.com/docs/en/build-with-claude/fast-mode) for which models.
     *
     * @var value-of<Speed>|null $speed
     */
    #[Optional(enum: Speed::class, nullable: true)]
    public ?string $speed;

    /**
     * Custom text sequences that will cause the model to stop generating.
     *
     * Our models will normally stop when they have naturally completed their turn, which will result in a response `stop_reason` of `"end_turn"`.
     *
     * If you want the model to stop generating when it encounters custom strings of text, you can use the `stop_sequences` parameter. If the model encounters one of the custom sequences, the response `stop_reason` value will be `"stop_sequence"` and the response `stop_sequence` value will contain the matched stop sequence.
     *
     * @var list<string>|null $stopSequences
     */
    #[Optional('stop_sequences', list: 'string')]
    public ?array $stopSequences;

    /**
     * Whether to incrementally stream the response using server-sent events. When `true`, SDKs return a raw event stream.
     *
     * In the TypeScript, Python and Ruby SDKs, the recommended way to stream is `messages.stream()`. It sets `stream` for you and accumulates the events into the final message. See [Streaming with SDKs](https://platform.claude.com/docs/en/build-with-claude/streaming#streaming-with-sdks) for an example in each language.
     */
    #[Optional]
    public ?bool $stream;

    /**
     * System prompt.
     *
     * A system prompt is a way of providing context and instructions to Claude, such as specifying a particular goal or role. See our [guide to system prompts](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices#give-claude-a-role).
     *
     * @var SystemVariants|null $system
     */
    #[Optional(union: System::class)]
    public string|array|null $system;

    /**
     * Configuration for Claude's thinking.
     *
     * With `{"type": "adaptive"}`, Claude decides when and how much to think. With `{"type": "enabled"}` (manual extended thinking), you set a `budget_tokens` of at least 1,024. Thinking tokens count toward your `max_tokens` limit.
     *
     * Which `type` values are accepted, and what happens when you omit `thinking`, depend on the model. See [thinking](https://platform.claude.com/docs/en/build-with-claude/thinking#configuring-thinking) for each model's behavior.
     *
     * @var BetaThinkingConfigParamVariants|null $thinking
     */
    #[Optional(union: BetaThinkingConfigParam::class)]
    public BetaThinkingConfigEnabled|BetaThinkingConfigDisabled|BetaThinkingConfigBetweenTools|BetaThinkingConfigAdaptive|null $thinking;

    /**
     * Server-held conversation state (a Thread). `{"type": "create"}` asks the server to hold this conversation's state under the response's `id`; `{"type": "continue", "previous_message_id": ...}` resumes from a previous response so only the new turn's messages are sent. The response shape is unchanged.
     *
     * @var BetaMessageThreadParamVariants|null $thread
     */
    #[Optional(union: BetaMessageThreadParam::class, nullable: true)]
    public BetaThreadCreateParams|BetaThreadContinueParams|null $thread;

    /**
     * How the model should use the provided tools. The model can use a specific tool, any available tool, decide by itself, or not use tools at all.
     *
     * @var BetaToolChoiceVariants|null $toolChoice
     */
    #[Optional('tool_choice', union: BetaToolChoice::class)]
    public BetaToolChoiceAuto|BetaToolChoiceAny|BetaToolChoiceTool|BetaToolChoiceNone|null $toolChoice;

    /**
     * Definitions of tools that the model may use.
     *
     * If you include `tools` in your API request, the model may return `tool_use` content blocks that represent the model's use of those tools. You can then run those tools using the tool input generated by the model and then optionally return results back to the model using `tool_result` content blocks.
     *
     * There are two types of tools: **client tools** and **server tools**. The behavior described below applies to client tools. For [server tools](https://platform.claude.com/docs/en/agents-and-tools/tool-use/server-tools), see their individual documentation as each has its own behavior (e.g., the [web search tool](https://platform.claude.com/docs/en/agents-and-tools/tool-use/web-search-tool)).
     *
     * Each tool definition includes:
     *
     * * `name`: Name of the tool.
     * * `description`: Optional, but strongly-recommended description of the tool.
     * * `input_schema`: [JSON schema](https://json-schema.org/draft/2020-12) for the tool `input` shape that the model will produce in `tool_use` output content blocks.
     *
     * For example, if you defined `tools` as:
     *
     * ```json
     * [
     *   {
     *     "name": "get_stock_price",
     *     "description": "Get the current stock price for a given ticker symbol.",
     *     "input_schema": {
     *       "type": "object",
     *       "properties": {
     *         "ticker": {
     *           "type": "string",
     *           "description": "The stock ticker symbol, e.g. AAPL for Apple Inc."
     *         }
     *       },
     *       "required": ["ticker"]
     *     }
     *   }
     * ]
     * ```
     *
     * And then asked the model "What's the S&P 500 at today?", the model might produce `tool_use` content blocks in the response like this:
     *
     * ```json
     * [
     *   {
     *     "type": "tool_use",
     *     "id": "toolu_01D7FLrfh4GYq7yT1ULFeyMV",
     *     "name": "get_stock_price",
     *     "input": { "ticker": "^GSPC" }
     *   }
     * ]
     * ```
     *
     * You might then run your `get_stock_price` tool with `{"ticker": "^GSPC"}` as an input, and return the following back to the model in a subsequent `user` message:
     *
     * ```json
     * [
     *   {
     *     "type": "tool_result",
     *     "tool_use_id": "toolu_01D7FLrfh4GYq7yT1ULFeyMV",
     *     "content": "259.75 USD"
     *   }
     * ]
     * ```
     *
     * Tools can be used for workflows that include running client-side tools and functions, or more generally whenever you want the model to produce a particular JSON structure of output.
     *
     * See our [guide](https://platform.claude.com/docs/en/agents-and-tools/tool-use/overview) for more details.
     *
     * @var list<BetaToolUnionVariants>|null $tools
     */
    #[Optional(list: BetaToolUnion::class)]
    public ?array $tools;

    /**
     * `new Params()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Params::with(maxTokens: ..., messages: ..., model: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Params())->withMaxTokens(...)->withMessages(...)->withModel(...)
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
     * @param list<BetaMessageParamShape> $messages
     * @param string|Model|value-of<Model> $model
     * @param BetaBillingPolicy|BetaBillingPolicyShape|null $billingPolicy
     * @param BetaCacheControlEphemeral|BetaCacheControlEphemeralShape|null $cacheControl
     * @param BetaCompactionConfig|BetaCompactionConfigShape|null $compaction
     * @param ContainerShape|null $container
     * @param BetaContextManagementConfig|BetaContextManagementConfigShape|null $contextManagement
     * @param BetaDiagnosticsParam|BetaDiagnosticsParamShape|null $diagnostics
     * @param FallbackCreditTokenShape|null $fallbackCreditToken
     * @param BetaFallbacksParamShape|null $fallbacks
     * @param list<BetaRequestMCPServerURLDefinition|BetaRequestMCPServerURLDefinitionShape>|null $mcpServers
     * @param BetaMetadata|BetaMetadataShape|null $metadata
     * @param BetaOutputConfig|BetaOutputConfigShape|null $outputConfig
     * @param BetaJSONOutputFormat|BetaJSONOutputFormatShape|null $outputFormat
     * @param BetaResumptionParamShape|null $resumption
     * @param ServiceTier|value-of<ServiceTier>|null $serviceTier
     * @param Speed|value-of<Speed>|null $speed
     * @param list<string>|null $stopSequences
     * @param SystemShape|null $system
     * @param BetaThinkingConfigParamShape|null $thinking
     * @param BetaMessageThreadParamShape|null $thread
     * @param BetaToolChoiceShape|null $toolChoice
     * @param list<BetaToolUnionShape>|null $tools
     */
    public static function with(
        int $maxTokens,
        array $messages,
        Model|string $model,
        BetaBillingPolicy|array|null $billingPolicy = null,
        BetaCacheControlEphemeral|array|null $cacheControl = null,
        BetaCompactionConfig|array|null $compaction = null,
        string|BetaContainerParams|array|null $container = null,
        BetaContextManagementConfig|array|null $contextManagement = null,
        BetaDiagnosticsParam|array|null $diagnostics = null,
        string|BetaFallbackCreditTokenParam|array|null $fallbackCreditToken = null,
        string|array|null $fallbacks = null,
        ?string $inferenceGeo = null,
        ?array $mcpServers = null,
        BetaMetadata|array|null $metadata = null,
        BetaOutputConfig|array|null $outputConfig = null,
        BetaJSONOutputFormat|array|null $outputFormat = null,
        BetaResumptionEnabled|array|BetaResumptionDisabled|null $resumption = null,
        ?int $serverTimeoutMinutes = null,
        ServiceTier|string|null $serviceTier = null,
        Speed|string|null $speed = null,
        ?array $stopSequences = null,
        ?bool $stream = null,
        string|array|null $system = null,
        BetaThinkingConfigEnabled|array|BetaThinkingConfigDisabled|BetaThinkingConfigBetweenTools|BetaThinkingConfigAdaptive|null $thinking = null,
        BetaThreadCreateParams|array|BetaThreadContinueParams|null $thread = null,
        BetaToolChoiceAuto|array|BetaToolChoiceAny|BetaToolChoiceTool|BetaToolChoiceNone|null $toolChoice = null,
        ?array $tools = null,
    ): self {
        $self = new self;

        $self['maxTokens'] = $maxTokens;
        $self['messages'] = $messages;
        $self['model'] = $model;

        null !== $billingPolicy && $self['billingPolicy'] = $billingPolicy;
        null !== $cacheControl && $self['cacheControl'] = $cacheControl;
        null !== $compaction && $self['compaction'] = $compaction;
        null !== $container && $self['container'] = $container;
        null !== $contextManagement && $self['contextManagement'] = $contextManagement;
        null !== $diagnostics && $self['diagnostics'] = $diagnostics;
        null !== $fallbackCreditToken && $self['fallbackCreditToken'] = $fallbackCreditToken;
        null !== $fallbacks && $self['fallbacks'] = $fallbacks;
        null !== $inferenceGeo && $self['inferenceGeo'] = $inferenceGeo;
        null !== $mcpServers && $self['mcpServers'] = $mcpServers;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $outputConfig && $self['outputConfig'] = $outputConfig;
        null !== $outputFormat && $self['outputFormat'] = $outputFormat;
        null !== $resumption && $self['resumption'] = $resumption;
        null !== $serverTimeoutMinutes && $self['serverTimeoutMinutes'] = $serverTimeoutMinutes;
        null !== $serviceTier && $self['serviceTier'] = $serviceTier;
        null !== $speed && $self['speed'] = $speed;
        null !== $stopSequences && $self['stopSequences'] = $stopSequences;
        null !== $stream && $self['stream'] = $stream;
        null !== $system && $self['system'] = $system;
        null !== $thinking && $self['thinking'] = $thinking;
        null !== $thread && $self['thread'] = $thread;
        null !== $toolChoice && $self['toolChoice'] = $toolChoice;
        null !== $tools && $self['tools'] = $tools;

        return $self;
    }

    /**
     * The maximum number of tokens to generate before stopping.
     *
     * Note that our models may stop _before_ reaching this maximum. The limit applies to each call to the requested model. A request that uses server tools can call the model more than once, so `usage.output_tokens` can exceed `max_tokens`.
     *
     * Set to `0` to populate the [prompt cache](https://platform.claude.com/docs/en/build-with-claude/prompt-caching#pre-warming-the-cache) without generating a response.
     *
     * Different models have different maximum values for this parameter.  See [models](https://platform.claude.com/docs/en/about-claude/models/overview) for details.
     */
    public function withMaxTokens(int $maxTokens): self
    {
        $self = clone $this;
        $self['maxTokens'] = $maxTokens;

        return $self;
    }

    /**
     * Input messages.
     *
     * Our models are trained to operate on alternating `user` and `assistant` conversational turns. When creating a new `Message`, you specify the prior conversational turns with the `messages` parameter, and the model then generates the next `Message` in the conversation. Consecutive `user` or `assistant` turns in your request will be combined into a single turn.
     *
     * Each input message must be an object with a `role` and `content`. You can specify a single `user`-role message, or you can include multiple `user` and `assistant` messages.
     *
     * If the final message uses the `assistant` role, the response content will continue immediately from the content in that message. This can be used to constrain part of the model's response. This is called prefill. On models that don't support prefill, creating a message that ends with a partial `assistant` response returns a 400 error. See [Prefill not supported](https://platform.claude.com/docs/en/api/errors#prefill-not-supported).
     *
     * Example with a single `user` message:
     *
     * ```json
     * [{"role": "user", "content": "Hello, Claude"}]
     * ```
     *
     * Example with multiple conversational turns:
     *
     * ```json
     * [
     *   {"role": "user", "content": "Hello there."},
     *   {"role": "assistant", "content": "Hi, I'm Claude. How can I help you?"},
     *   {"role": "user", "content": "Can you explain LLMs in plain English?"},
     * ]
     * ```
     *
     * Example with a partially-filled response from Claude, for models that support prefill:
     *
     * ```json
     * [
     *   {"role": "user", "content": "What's the Greek name for Sun? (A) Sol (B) Helios (C) Sun"},
     *   {"role": "assistant", "content": "The best answer is ("},
     * ]
     * ```
     *
     * Each input message `content` may be either a single `string` or an array of content blocks, where each block has a specific `type`. Using a `string` for `content` is shorthand for an array of one content block of type `"text"`. The following input messages are equivalent:
     *
     * ```json
     * {"role": "user", "content": "Hello, Claude"}
     * ```
     *
     * ```json
     * {"role": "user", "content": [{"type": "text", "text": "Hello, Claude"}]}
     * ```
     *
     * See [input examples](https://platform.claude.com/docs/en/build-with-claude/working-with-messages).
     *
     * Note that if you want to include a [system prompt](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices#give-claude-a-role), you can use the top-level `system` parameter.
     *
     * There is a limit of 100,000 messages in a single request.
     *
     * @param list<BetaMessageParamShape> $messages
     */
    public function withMessages(array $messages): self
    {
        $self = clone $this;
        $self['messages'] = $messages;

        return $self;
    }

    /**
     * The model that will complete your prompt.
     *
     * See [models](https://docs.anthropic.com/en/docs/models-overview) for additional details and options.
     *
     * @param string|Model|value-of<Model> $model
     */
    public function withModel(Model|string $model): self
    {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * Declares which organization is billed for this request. `{"type": "billing_policy", "bill_to": "user_profile"}` bills the customer behind the user profile named in the `anthropic-user-profile-id` header, instead of your organization. If that customer has not linked an Anthropic organization to the profile, or has not allowed your organization to bill it, the request is rejected rather than billed to you. Omit the field, or send `"bill_to": "self"` (the default), to be billed as usual.
     *
     * Message Batches does not currently support billing the customer behind a user profile. In a batch, omit the field or send `"bill_to": "self"`. A request in a batch that sets `"bill_to": "user_profile"` gets an `errored` result with an `invalid_request_error`, nobody is billed for it, and the batch's other requests run as usual.
     *
     * @param BetaBillingPolicy|BetaBillingPolicyShape|null $billingPolicy
     */
    public function withBillingPolicy(
        BetaBillingPolicy|array|null $billingPolicy
    ): self {
        $self = clone $this;
        $self['billingPolicy'] = $billingPolicy;

        return $self;
    }

    /**
     * Top-level cache control automatically applies a cache_control marker to the last cacheable block in the request.
     *
     * @param BetaCacheControlEphemeral|BetaCacheControlEphemeralShape|null $cacheControl
     */
    public function withCacheControl(
        BetaCacheControlEphemeral|array|null $cacheControl
    ): self {
        $self = clone $this;
        $self['cacheControl'] = $cacheControl;

        return $self;
    }

    /**
     * Compaction configuration.
     *
     * When set on `POST /v1/messages`, the request is a compaction request: the conversation in `messages` is summarized and the response holds only the resulting `compaction` block (`stop_reason` `"compaction"`), which later requests send first in `messages` in place of the messages it summarizes. `POST /v1/messages/count_tokens` accepts this parameter and ignores it: the count it returns is for the conversation in `messages` as sent. Cannot be combined with `context_management`.
     *
     * @param BetaCompactionConfig|BetaCompactionConfigShape|null $compaction
     */
    public function withCompaction(
        BetaCompactionConfig|array|null $compaction
    ): self {
        $self = clone $this;
        $self['compaction'] = $compaction;

        return $self;
    }

    /**
     * Container identifier for reuse across requests.
     *
     * @param ContainerShape|null $container
     */
    public function withContainer(
        string|BetaContainerParams|array|null $container
    ): self {
        $self = clone $this;
        $self['container'] = $container;

        return $self;
    }

    /**
     * Context management configuration.
     *
     * This allows you to control how Claude manages context across multiple requests, such as whether to clear function results or not.
     *
     * @param BetaContextManagementConfig|BetaContextManagementConfigShape|null $contextManagement
     */
    public function withContextManagement(
        BetaContextManagementConfig|array|null $contextManagement
    ): self {
        $self = clone $this;
        $self['contextManagement'] = $contextManagement;

        return $self;
    }

    /**
     * Request-level diagnostics. Supply `previous_message_id` to have the response include `diagnostics.cache_miss_reason` explaining any prompt-cache divergence from that prior request.
     *
     * @param BetaDiagnosticsParam|BetaDiagnosticsParamShape|null $diagnostics
     */
    public function withDiagnostics(
        BetaDiagnosticsParam|array|null $diagnostics
    ): self {
        $self = clone $this;
        $self['diagnostics'] = $diagnostics;

        return $self;
    }

    /**
     * The `fallback_credit_token` from a prior refusal's `stop_details`.
     *
     * When a preceding request was refused and returned a `fallback_credit_token`,
     * pass that code here on the retry to have the retry's cache-creation tokens
     * for the prefix that was warm on the refused model billed at the cache-read
     * rate. Must be redeemed by the same organization and workspace, with the same
     * request body (optionally extended by one appended `assistant` message whose
     * content is the partial text — with any trailing whitespace stripped from
     * the final text block — and paired server-tool blocks streamed before the
     * refusal; the appended-assistant form is not available for requests with
     * `output_format` set or forced `tool_choice`), on an eligible fallback
     * model, on the same platform,
     * and within 5 minutes of the refusal; a mismatch is a 400. A token minted
     * mid-server-tool-loop whose partial content was continuable may only be
     * redeemed with the appended-assistant form — if an exact-body retry is
     * rejected with a 400 saying the token must be redeemed by continuing the
     * partial response, retry with the appended-assistant form instead.
     *
     * When the appended-assistant form is used on a model that otherwise disallows
     * assistant-turn prefill, this token also authorizes that one prefill.
     *
     * @param FallbackCreditTokenShape|null $fallbackCreditToken
     */
    public function withFallbackCreditToken(
        string|BetaFallbackCreditTokenParam|array|null $fallbackCreditToken
    ): self {
        $self = clone $this;
        $self['fallbackCreditToken'] = $fallbackCreditToken;

        return $self;
    }

    /**
     * Opt-in server-side retry on one or more substitute models when the requested model declines for policy reasons. Tried in order: if the first entry also declines, the second is tried, and so on. Some models don't support fallbacks; on those models, a list of fallback models returns a 400 error. See [Server-side fallback](https://platform.claude.com/docs/en/build-with-claude/refusals-and-fallback#server-side-fallback). The string "default" requests the requested model's server-defined default fallback configuration. On a model that doesn't support fallbacks, the request runs on the requested model alone, so a declined request stays declined.
     *
     * @param BetaFallbacksParamShape|null $fallbacks
     */
    public function withFallbacks(string|array|null $fallbacks): self
    {
        $self = clone $this;
        $self['fallbacks'] = $fallbacks;

        return $self;
    }

    /**
     * Specifies the geographic region for inference processing. If not specified, the workspace's `default_inference_geo` is used.
     */
    public function withInferenceGeo(?string $inferenceGeo): self
    {
        $self = clone $this;
        $self['inferenceGeo'] = $inferenceGeo;

        return $self;
    }

    /**
     * MCP servers to be utilized in this request
     *
     * @param list<BetaRequestMCPServerURLDefinition|BetaRequestMCPServerURLDefinitionShape> $mcpServers
     */
    public function withMCPServers(array $mcpServers): self
    {
        $self = clone $this;
        $self['mcpServers'] = $mcpServers;

        return $self;
    }

    /**
     * An object describing metadata about the request.
     *
     * @param BetaMetadata|BetaMetadataShape $metadata
     */
    public function withMetadata(BetaMetadata|array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Configuration options for the model's output, such as the output format.
     *
     * @param BetaOutputConfig|BetaOutputConfigShape $outputConfig
     */
    public function withOutputConfig(BetaOutputConfig|array $outputConfig): self
    {
        $self = clone $this;
        $self['outputConfig'] = $outputConfig;

        return $self;
    }

    /**
     * A schema to specify Claude's output format in responses. `output_config.format` replaces this parameter. See [structured outputs](https://platform.claude.com/docs/en/build-with-claude/structured-outputs)
     *
     * @param BetaJSONOutputFormat|BetaJSONOutputFormatShape|null $outputFormat
     */
    public function withOutputFormat(
        BetaJSONOutputFormat|array|null $outputFormat
    ): self {
        $self = clone $this;
        $self['outputFormat'] = $outputFormat;

        return $self;
    }

    /**
     * With `{"type": "enabled"}`, a response that stops at `max_tokens`, the server timeout, `pause_turn` or a refusal leaves any incomplete block out of `content`, and `stop_details.resumption` says whether a token continues the turn. After a refusal, the token is for another model. `{"type": "disabled"}`, the default, returns no token.
     *
     * @param BetaResumptionParamShape|null $resumption
     */
    public function withResumption(
        BetaResumptionEnabled|array|BetaResumptionDisabled|null $resumption
    ): self {
        $self = clone $this;
        $self['resumption'] = $resumption;

        return $self;
    }

    /**
     * How many minutes the server works on the request: an integer from 15 to 60. The default is 60. The value is an upper bound and is not precise. A request that is still running at the timeout ends in a `timeout_error`. With `resumption` enabled, it ends with `stop_reason: "server_timeout"` instead, unless it has no new output or the server cannot stop it cleanly. A client that enables `resumption` can set its own timeout to the same value.
     */
    public function withServerTimeoutMinutes(?int $serverTimeoutMinutes): self
    {
        $self = clone $this;
        $self['serverTimeoutMinutes'] = $serverTimeoutMinutes;

        return $self;
    }

    /**
     * Determines whether to use priority capacity (if available) or standard capacity for this request.
     *
     * Anthropic offers different levels of service for your API requests. See [service-tiers](https://platform.claude.com/docs/en/api/service-tiers) for details.
     *
     * @param ServiceTier|value-of<ServiceTier> $serviceTier
     */
    public function withServiceTier(ServiceTier|string $serviceTier): self
    {
        $self = clone $this;
        $self['serviceTier'] = $serviceTier;

        return $self;
    }

    /**
     * The inference speed mode for this request. `"fast"` enables high output-tokens-per-second inference.
     *
     * Some models require the `fast-mode-2026-02-01` beta header when `speed` is `"fast"`. See [fast mode](https://platform.claude.com/docs/en/build-with-claude/fast-mode) for which models.
     *
     * @param Speed|value-of<Speed>|null $speed
     */
    public function withSpeed(Speed|string|null $speed): self
    {
        $self = clone $this;
        $self['speed'] = $speed;

        return $self;
    }

    /**
     * Custom text sequences that will cause the model to stop generating.
     *
     * Our models will normally stop when they have naturally completed their turn, which will result in a response `stop_reason` of `"end_turn"`.
     *
     * If you want the model to stop generating when it encounters custom strings of text, you can use the `stop_sequences` parameter. If the model encounters one of the custom sequences, the response `stop_reason` value will be `"stop_sequence"` and the response `stop_sequence` value will contain the matched stop sequence.
     *
     * @param list<string> $stopSequences
     */
    public function withStopSequences(array $stopSequences): self
    {
        $self = clone $this;
        $self['stopSequences'] = $stopSequences;

        return $self;
    }

    /**
     * Whether to incrementally stream the response using server-sent events. When `true`, SDKs return a raw event stream.
     *
     * In the TypeScript, Python and Ruby SDKs, the recommended way to stream is `messages.stream()`. It sets `stream` for you and accumulates the events into the final message. See [Streaming with SDKs](https://platform.claude.com/docs/en/build-with-claude/streaming#streaming-with-sdks) for an example in each language.
     */
    public function withStream(bool $stream): self
    {
        $self = clone $this;
        $self['stream'] = $stream;

        return $self;
    }

    /**
     * System prompt.
     *
     * A system prompt is a way of providing context and instructions to Claude, such as specifying a particular goal or role. See our [guide to system prompts](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices#give-claude-a-role).
     *
     * @param SystemShape $system
     */
    public function withSystem(string|array $system): self
    {
        $self = clone $this;
        $self['system'] = $system;

        return $self;
    }

    /**
     * Configuration for Claude's thinking.
     *
     * With `{"type": "adaptive"}`, Claude decides when and how much to think. With `{"type": "enabled"}` (manual extended thinking), you set a `budget_tokens` of at least 1,024. Thinking tokens count toward your `max_tokens` limit.
     *
     * Which `type` values are accepted, and what happens when you omit `thinking`, depend on the model. See [thinking](https://platform.claude.com/docs/en/build-with-claude/thinking#configuring-thinking) for each model's behavior.
     *
     * @param BetaThinkingConfigParamShape $thinking
     */
    public function withThinking(
        BetaThinkingConfigEnabled|array|BetaThinkingConfigDisabled|BetaThinkingConfigBetweenTools|BetaThinkingConfigAdaptive $thinking,
    ): self {
        $self = clone $this;
        $self['thinking'] = $thinking;

        return $self;
    }

    /**
     * Server-held conversation state (a Thread). `{"type": "create"}` asks the server to hold this conversation's state under the response's `id`; `{"type": "continue", "previous_message_id": ...}` resumes from a previous response so only the new turn's messages are sent. The response shape is unchanged.
     *
     * @param BetaMessageThreadParamShape|null $thread
     */
    public function withThread(
        BetaThreadCreateParams|array|BetaThreadContinueParams|null $thread
    ): self {
        $self = clone $this;
        $self['thread'] = $thread;

        return $self;
    }

    /**
     * How the model should use the provided tools. The model can use a specific tool, any available tool, decide by itself, or not use tools at all.
     *
     * @param BetaToolChoiceShape $toolChoice
     */
    public function withToolChoice(
        BetaToolChoiceAuto|array|BetaToolChoiceAny|BetaToolChoiceTool|BetaToolChoiceNone $toolChoice,
    ): self {
        $self = clone $this;
        $self['toolChoice'] = $toolChoice;

        return $self;
    }

    /**
     * Definitions of tools that the model may use.
     *
     * If you include `tools` in your API request, the model may return `tool_use` content blocks that represent the model's use of those tools. You can then run those tools using the tool input generated by the model and then optionally return results back to the model using `tool_result` content blocks.
     *
     * There are two types of tools: **client tools** and **server tools**. The behavior described below applies to client tools. For [server tools](https://platform.claude.com/docs/en/agents-and-tools/tool-use/server-tools), see their individual documentation as each has its own behavior (e.g., the [web search tool](https://platform.claude.com/docs/en/agents-and-tools/tool-use/web-search-tool)).
     *
     * Each tool definition includes:
     *
     * * `name`: Name of the tool.
     * * `description`: Optional, but strongly-recommended description of the tool.
     * * `input_schema`: [JSON schema](https://json-schema.org/draft/2020-12) for the tool `input` shape that the model will produce in `tool_use` output content blocks.
     *
     * For example, if you defined `tools` as:
     *
     * ```json
     * [
     *   {
     *     "name": "get_stock_price",
     *     "description": "Get the current stock price for a given ticker symbol.",
     *     "input_schema": {
     *       "type": "object",
     *       "properties": {
     *         "ticker": {
     *           "type": "string",
     *           "description": "The stock ticker symbol, e.g. AAPL for Apple Inc."
     *         }
     *       },
     *       "required": ["ticker"]
     *     }
     *   }
     * ]
     * ```
     *
     * And then asked the model "What's the S&P 500 at today?", the model might produce `tool_use` content blocks in the response like this:
     *
     * ```json
     * [
     *   {
     *     "type": "tool_use",
     *     "id": "toolu_01D7FLrfh4GYq7yT1ULFeyMV",
     *     "name": "get_stock_price",
     *     "input": { "ticker": "^GSPC" }
     *   }
     * ]
     * ```
     *
     * You might then run your `get_stock_price` tool with `{"ticker": "^GSPC"}` as an input, and return the following back to the model in a subsequent `user` message:
     *
     * ```json
     * [
     *   {
     *     "type": "tool_result",
     *     "tool_use_id": "toolu_01D7FLrfh4GYq7yT1ULFeyMV",
     *     "content": "259.75 USD"
     *   }
     * ]
     * ```
     *
     * Tools can be used for workflows that include running client-side tools and functions, or more generally whenever you want the model to produce a particular JSON structure of output.
     *
     * See our [guide](https://platform.claude.com/docs/en/agents-and-tools/tool-use/overview) for more details.
     *
     * @param list<BetaToolUnionShape> $tools
     */
    public function withTools(array $tools): self
    {
        $self = clone $this;
        $self['tools'] = $tools;

        return $self;
    }
}
