<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\Batches;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type DeletedMessageBatchShape = array{
 *   id: string, messageBatchID: string, type: 'message_batch_deleted'
 * }
 */
final class DeletedMessageBatch implements BaseModel
{
    /** @use SdkModel<DeletedMessageBatchShape> */
    use SdkModel;

    /**
     * Deleted object type.
     *
     * For Message Batches, this is always `"message_batch_deleted"`.
     *
     * @var 'message_batch_deleted' $type
     */
    #[Required(type: new ConstantOf('message_batch_deleted'))]
    public string $type = 'message_batch_deleted';

    /**
     * @deprecated Use `message_batch_id` instead; `id` always has the same value.
     *
     * ID of the Message Batch.
     */
    #[Required]
    public string $id;

    /**
     * ID of the Message Batch.
     */
    #[Required('message_batch_id')]
    public string $messageBatchID;

    /**
     * `new DeletedMessageBatch()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeletedMessageBatch::with(id: ..., messageBatchID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeletedMessageBatch())->withID(...)->withMessageBatchID(...)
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
    public static function with(string $id, string $messageBatchID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['messageBatchID'] = $messageBatchID;

        return $self;
    }

    /**
     * ID of the Message Batch.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * ID of the Message Batch.
     */
    public function withMessageBatchID(string $messageBatchID): self
    {
        $self = clone $this;
        $self['messageBatchID'] = $messageBatchID;

        return $self;
    }

    /**
     * Deleted object type.
     *
     * For Message Batches, this is always `"message_batch_deleted"`.
     *
     * @param 'message_batch_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
