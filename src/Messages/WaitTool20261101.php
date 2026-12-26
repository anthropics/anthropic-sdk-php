<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The tool that the model calls when it has nothing to do until a running
 * tool call has a result.
 *
 * Declare it from the first request of a conversation, so that `tools` does not
 * change midway. A request must declare it once `messages` holds a `tool_result`
 * whose `status` is `running`, or a later result for the same call.
 *
 * The API does not wait. After a `wait` call, send your next request when a
 * result is ready, or when any `timeout_seconds` in the `wait` call's input or
 * your `max_wait_seconds` has passed. In that request, answer the `wait` call
 * with a `tool_result` of its own, and send each ready result as a `tool_result`
 * with the `tool_use_id` of the call that it belongs to.
 *
 * @phpstan-import-type CacheControlEphemeralShape from \Anthropic\Messages\CacheControlEphemeral
 *
 * @phpstan-type WaitTool20261101Shape = array{
 *   name: 'wait',
 *   type: 'wait_20261101',
 *   cacheControl?: null|CacheControlEphemeral|CacheControlEphemeralShape,
 *   maxWaitSeconds?: int|null,
 * }
 */
final class WaitTool20261101 implements BaseModel
{
    /** @use SdkModel<WaitTool20261101Shape> */
    use SdkModel;

    /**
     * Name of the tool.
     *
     * This is how the tool will be called by the model and in `tool_use` blocks.
     *
     * @var 'wait' $name
     */
    #[Required(type: new ConstantOf('wait'))]
    public string $name = 'wait';

    /** @var 'wait_20261101' $type */
    #[Required(type: new ConstantOf('wait_20261101'))]
    public string $type = 'wait_20261101';

    /**
     * Create a cache control breakpoint at this content block.
     */
    #[Optional('cache_control', nullable: true)]
    public ?CacheControlEphemeral $cacheControl;

    /**
     * The longest that one wait may last, in seconds. The model is told this limit. The API does not enforce it, so your code must end the wait.
     */
    #[Optional('max_wait_seconds')]
    public ?int $maxWaitSeconds;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param CacheControlEphemeral|CacheControlEphemeralShape|null $cacheControl
     */
    public static function with(
        CacheControlEphemeral|array|null $cacheControl = null,
        ?int $maxWaitSeconds = null,
    ): self {
        $self = new self;

        null !== $cacheControl && $self['cacheControl'] = $cacheControl;
        null !== $maxWaitSeconds && $self['maxWaitSeconds'] = $maxWaitSeconds;

        return $self;
    }

    /**
     * Name of the tool.
     *
     * This is how the tool will be called by the model and in `tool_use` blocks.
     *
     * @param 'wait' $name
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param 'wait_20261101' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Create a cache control breakpoint at this content block.
     *
     * @param CacheControlEphemeral|CacheControlEphemeralShape|null $cacheControl
     */
    public function withCacheControl(
        CacheControlEphemeral|array|null $cacheControl
    ): self {
        $self = clone $this;
        $self['cacheControl'] = $cacheControl;

        return $self;
    }

    /**
     * The longest that one wait may last, in seconds. The model is told this limit. The API does not enforce it, so your code must end the wait.
     */
    public function withMaxWaitSeconds(int $maxWaitSeconds): self
    {
        $self = clone $this;
        $self['maxWaitSeconds'] = $maxWaitSeconds;

        return $self;
    }
}
