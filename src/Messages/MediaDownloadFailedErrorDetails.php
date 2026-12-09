<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One or more images or documents in the request could not be downloaded from their URLs, and trying again is not expected to help. Fix the URL of each block in `paths`, send its content another way, or remove it, then retry.
 *
 * @phpstan-type MediaDownloadFailedErrorDetailsShape = array{
 *   errorCode: 'media_download_failed', paths: list<string>
 * }
 */
final class MediaDownloadFailedErrorDetails implements BaseModel
{
    /** @use SdkModel<MediaDownloadFailedErrorDetailsShape> */
    use SdkModel;

    /** @var 'media_download_failed' $errorCode */
    #[Required('error_code', type: new ConstantOf('media_download_failed'))]
    public string $errorCode = 'media_download_failed';

    /**
     * The position of every image or document block you sent that failed with this code, in the order you sent them, nested blocks included, such as `messages.0.content.1`, or `messages.0.content.1.content.0` for a block in a `tool_result` block.
     *
     * @var list<string> $paths
     */
    #[Required(list: 'string')]
    public array $paths;

    /**
     * `new MediaDownloadFailedErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MediaDownloadFailedErrorDetails::with(paths: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MediaDownloadFailedErrorDetails())->withPaths(...)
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
     * @param list<string> $paths
     */
    public static function with(array $paths): self
    {
        $self = new self;

        $self['paths'] = $paths;

        return $self;
    }

    /**
     * @param 'media_download_failed' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * The position of every image or document block you sent that failed with this code, in the order you sent them, nested blocks included, such as `messages.0.content.1`, or `messages.0.content.1.content.0` for a block in a `tool_result` block.
     *
     * @param list<string> $paths
     */
    public function withPaths(array $paths): self
    {
        $self = clone $this;
        $self['paths'] = $paths;

        return $self;
    }
}
