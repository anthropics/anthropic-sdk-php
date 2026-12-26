<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An added entry of `read_only_repositories` names a repository that the Bundle grants write access to, and the request leaves `repositories` out.
 *
 * @phpstan-type RepositoryWritableErrorDetailsShape = array{
 *   errorCode: 'repository_writable', repositories: list<string>
 * }
 */
final class RepositoryWritableErrorDetails implements BaseModel
{
    /** @use SdkModel<RepositoryWritableErrorDetailsShape> */
    use SdkModel;

    /** @var 'repository_writable' $errorCode */
    #[Required('error_code', type: new ConstantOf('repository_writable'))]
    public string $errorCode = 'repository_writable';

    /**
     * Each such entry as sent, in the order sent.
     *
     * @var list<string> $repositories
     */
    #[Required(list: 'string')]
    public array $repositories;

    /**
     * `new RepositoryWritableErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryWritableErrorDetails::with(repositories: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryWritableErrorDetails())->withRepositories(...)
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
     * @param 'repository_writable' $errorCode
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
