<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The update adds an entry, and the list would hold more distinct entries than the limit.
 *
 * @phpstan-type PluginLimitExceededErrorDetailsShape = array{
 *   errorCode: 'plugin_limit_exceeded'
 * }
 */
final class PluginLimitExceededErrorDetails implements BaseModel
{
    /** @use SdkModel<PluginLimitExceededErrorDetailsShape> */
    use SdkModel;

    /** @var 'plugin_limit_exceeded' $errorCode */
    #[Required('error_code', type: new ConstantOf('plugin_limit_exceeded'))]
    public string $errorCode = 'plugin_limit_exceeded';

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
     * @param 'plugin_limit_exceeded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
