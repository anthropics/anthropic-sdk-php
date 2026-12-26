<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The update adds a Plugin that is not available to the organization.
 *
 * @phpstan-type PluginNotAvailableErrorDetailsShape = array{
 *   errorCode: 'plugin_not_available', pluginIDs: list<string>
 * }
 */
final class PluginNotAvailableErrorDetails implements BaseModel
{
    /** @use SdkModel<PluginNotAvailableErrorDetailsShape> */
    use SdkModel;

    /** @var 'plugin_not_available' $errorCode */
    #[Required('error_code', type: new ConstantOf('plugin_not_available'))]
    public string $errorCode = 'plugin_not_available';

    /**
     * Each identifier of the request that names no Plugin available to the organization, in the order sent.
     *
     * @var list<string> $pluginIDs
     */
    #[Required('plugin_ids', list: 'string')]
    public array $pluginIDs;

    /**
     * `new PluginNotAvailableErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PluginNotAvailableErrorDetails::with(pluginIDs: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PluginNotAvailableErrorDetails())->withPluginIDs(...)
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
     * @param list<string> $pluginIDs
     */
    public static function with(array $pluginIDs): self
    {
        $self = new self;

        $self['pluginIDs'] = $pluginIDs;

        return $self;
    }

    /**
     * @param 'plugin_not_available' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * Each identifier of the request that names no Plugin available to the organization, in the order sent.
     *
     * @param list<string> $pluginIDs
     */
    public function withPluginIDs(array $pluginIDs): self
    {
        $self = clone $this;
        $self['pluginIDs'] = $pluginIDs;

        return $self;
    }
}
