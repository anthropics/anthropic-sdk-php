<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An added entry names nothing available to the organization.
 *
 * @phpstan-type RepositoryNotAvailableErrorDetailsShape = array{
 *   errorCode: 'repository_not_available', repositories: list<string>
 * }
 */
final class RepositoryNotAvailableErrorDetails implements BaseModel
{
    /** @use SdkModel<RepositoryNotAvailableErrorDetailsShape> */
    use SdkModel;

    /** @var 'repository_not_available' $errorCode */
    #[Required('error_code', type: new ConstantOf('repository_not_available'))]
    public string $errorCode = 'repository_not_available';

    /**
     * Each such entry as sent, in the order sent.
     *
     * @var list<string> $repositories
     */
    #[Required(list: 'string')]
    public array $repositories;

    /**
     * `new RepositoryNotAvailableErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryNotAvailableErrorDetails::with(repositories: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryNotAvailableErrorDetails())->withRepositories(...)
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
     * @param list<string> $repositories
     */
    public static function with(array $repositories): self
    {
        $self = new self;

        $self['repositories'] = $repositories;

        return $self;
    }

    /**
     * @param 'repository_not_available' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * Each such entry as sent, in the order sent.
     *
     * @param list<string> $repositories
     */
    public function withRepositories(array $repositories): self
    {
        $self = clone $this;
        $self['repositories'] = $repositories;

        return $self;
    }
}
