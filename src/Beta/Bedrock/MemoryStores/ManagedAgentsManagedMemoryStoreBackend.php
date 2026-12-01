<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The service manages the memories. You supply no S3 bucket, and nothing is mounted in the sandbox.
 *
 * @phpstan-type ManagedAgentsManagedMemoryStoreBackendShape = array{
 *   type: 'managed'
 * }
 */
final class ManagedAgentsManagedMemoryStoreBackend implements BaseModel
{
    /** @use SdkModel<ManagedAgentsManagedMemoryStoreBackendShape> */
    use SdkModel;

    /** @var 'managed' $type */
    #[Required(type: new ConstantOf('managed'))]
    public string $type = 'managed';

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
     * @param 'managed' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
