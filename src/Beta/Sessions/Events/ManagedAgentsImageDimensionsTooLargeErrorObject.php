<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Beta\Sessions\Events\ManagedAgentsImageDimensionsTooLargeErrorObject\RetryStatus;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The agent went on without an image, because its width or height is over the limit. The limit is lower on a model request with many images.
 *
 * @phpstan-import-type RetryStatusShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsImageDimensionsTooLargeErrorObject\RetryStatus
 * @phpstan-import-type RetryStatusVariants from \Anthropic\Beta\Sessions\Events\ManagedAgentsImageDimensionsTooLargeErrorObject\RetryStatus
 *
 * @phpstan-type ManagedAgentsImageDimensionsTooLargeErrorObjectShape = array{
 *   contentIndex: int|null,
 *   eventID: string|null,
 *   message: string,
 *   retryStatus: RetryStatusShape,
 *   type: 'image_dimensions_too_large_error',
 * }
 */
final class ManagedAgentsImageDimensionsTooLargeErrorObject implements BaseModel
{
    /** @use SdkModel<ManagedAgentsImageDimensionsTooLargeErrorObjectShape> */
    use SdkModel;

    /** @var 'image_dimensions_too_large_error' $type */
    #[Required(type: new ConstantOf('image_dimensions_too_large_error'))]
    public string $type = 'image_dimensions_too_large_error';

    /**
     * The block's zero-based position in that event's `content`. Null when the position is not known.
     */
    #[Required('content_index')]
    public ?int $contentIndex;

    /**
     * The `id` of the event whose `content` holds the block. Null when the event is not known.
     */
    #[Required('event_id')]
    public ?string $eventID;

    /**
     * Human-readable error description.
     */
    #[Required]
    public string $message;

    /**
     * What the client should do next. Always `retrying`: the session keeps running without the content block.
     *
     * @var RetryStatusVariants $retryStatus
     */
    #[Required('retry_status', union: RetryStatus::class)]
    public ManagedAgentsRetryStatusRetrying|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal $retryStatus;

    /**
     * `new ManagedAgentsImageDimensionsTooLargeErrorObject()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsImageDimensionsTooLargeErrorObject::with(
     *   contentIndex: ...,
     *   eventID: ...,
     *   message: ...,
     *   retryStatus: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsImageDimensionsTooLargeErrorObject())
     *   ->withContentIndex(...)
     *   ->withEventID(...)
     *   ->withMessage(...)
     *   ->withRetryStatus(...)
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
     * @param RetryStatusShape $retryStatus
     */
    public static function with(
        ?int $contentIndex,
        ?string $eventID,
        string $message,
        ManagedAgentsRetryStatusRetrying|array|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal $retryStatus,
    ): self {
        $self = new self;

        $self['contentIndex'] = $contentIndex;
        $self['eventID'] = $eventID;
        $self['message'] = $message;
        $self['retryStatus'] = $retryStatus;

        return $self;
    }

    /**
     * The block's zero-based position in that event's `content`. Null when the position is not known.
     */
    public function withContentIndex(?int $contentIndex): self
    {
        $self = clone $this;
        $self['contentIndex'] = $contentIndex;

        return $self;
    }

    /**
     * The `id` of the event whose `content` holds the block. Null when the event is not known.
     */
    public function withEventID(?string $eventID): self
    {
        $self = clone $this;
        $self['eventID'] = $eventID;

        return $self;
    }

    /**
     * Human-readable error description.
     */
    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * What the client should do next. Always `retrying`: the session keeps running without the content block.
     *
     * @param RetryStatusShape $retryStatus
     */
    public function withRetryStatus(
        ManagedAgentsRetryStatusRetrying|array|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal $retryStatus,
    ): self {
        $self = clone $this;
        $self['retryStatus'] = $retryStatus;

        return $self;
    }

    /**
     * @param 'image_dimensions_too_large_error' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
