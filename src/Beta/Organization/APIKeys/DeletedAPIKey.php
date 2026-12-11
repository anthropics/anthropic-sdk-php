<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\APIKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A deleted Admin API key.
 *
 * @phpstan-type DeletedAPIKeyShape = array{
 *   apiKeyID: string, type: 'api_key_deleted'
 * }
 */
final class DeletedAPIKey implements BaseModel
{
    /** @use SdkModel<DeletedAPIKeyShape> */
    use SdkModel;

    /**
     * Deleted object type. Always `"api_key_deleted"`.
     *
     * @var 'api_key_deleted' $type
     */
    #[Required(type: new ConstantOf('api_key_deleted'))]
    public string $type = 'api_key_deleted';

    /**
     * ID of the deleted API key.
     */
    #[Required('api_key_id')]
    public string $apiKeyID;

    /**
     * `new DeletedAPIKey()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeletedAPIKey::with(apiKeyID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeletedAPIKey())->withAPIKeyID(...)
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
    public static function with(string $apiKeyID): self
    {
        $self = new self;

        $self['apiKeyID'] = $apiKeyID;

        return $self;
    }

    /**
     * ID of the deleted API key.
     */
    public function withAPIKeyID(string $apiKeyID): self
    {
        $self = clone $this;
        $self['apiKeyID'] = $apiKeyID;

        return $self;
    }

    /**
     * Deleted object type. Always `"api_key_deleted"`.
     *
     * @param 'api_key_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
