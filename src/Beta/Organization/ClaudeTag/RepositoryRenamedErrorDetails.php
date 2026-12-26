<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An added entry is a former name of a repository that is available to the organization.
 *
 * @phpstan-type RepositoryRenamedErrorDetailsShape = array{
 *   currentNames: array<string,string>, errorCode: 'repository_renamed'
 * }
 */
final class RepositoryRenamedErrorDetails implements BaseModel
{
    /** @use SdkModel<RepositoryRenamedErrorDetailsShape> */
    use SdkModel;

    /** @var 'repository_renamed' $errorCode */
    #[Required('error_code', type: new ConstantOf('repository_renamed'))]
    public string $errorCode = 'repository_renamed';

    /**
     * Each such entry as sent, mapped to the repository's current entry.
     *
     * @var array<string,string> $currentNames
     */
    #[Required('current_names', map: 'string')]
    public array $currentNames;

    /**
     * `new RepositoryRenamedErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryRenamedErrorDetails::with(currentNames: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryRenamedErrorDetails())->withCurrentNames(...)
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
     * @param array<string,string> $currentNames
     */
    public static function with(array $currentNames): self
    {
        $self = new self;

        $self['currentNames'] = $currentNames;

        return $self;
    }

    /**
     * Each such entry as sent, mapped to the repository's current entry.
     *
     * @param array<string,string> $currentNames
     */
    public function withCurrentNames(array $currentNames): self
    {
        $self = clone $this;
        $self['currentNames'] = $currentNames;

        return $self;
    }

    /**
     * @param 'repository_renamed' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
