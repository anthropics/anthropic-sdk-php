<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An added entry of `repositories` would raise read-only access that the Bundle grants, and the request leaves `read_only_repositories` out.
 *
 * @phpstan-type RepositoryReadOnlyErrorDetailsShape = array{
 *   errorCode: 'repository_read_only', repositories: list<string>
 * }
 */
final class RepositoryReadOnlyErrorDetails implements BaseModel
{
    /** @use SdkModel<RepositoryReadOnlyErrorDetailsShape> */
    use SdkModel;

    /** @var 'repository_read_only' $errorCode */
    #[Required('error_code', type: new ConstantOf('repository_read_only'))]
    public string $errorCode = 'repository_read_only';

    /**
     * Each such entry as sent, in the order sent.
     *
     * @var list<string> $repositories
     */
    #[Required(list: 'string')]
    public array $repositories;

    /**
     * `new RepositoryReadOnlyErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RepositoryReadOnlyErrorDetails::with(repositories: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RepositoryReadOnlyErrorDetails())->withRepositories(...)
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
     * @param 'repository_read_only' $errorCode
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
