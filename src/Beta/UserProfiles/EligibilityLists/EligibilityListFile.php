<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\EligibilityLists;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The length and hash of a version's file: of the file itself, not of a compressed transfer.
 *
 * @phpstan-type EligibilityListFileShape = array{sha256: string, sizeBytes: int}
 */
final class EligibilityListFile implements BaseModel
{
    /** @use SdkModel<EligibilityListFileShape> */
    use SdkModel;

    /**
     * The SHA-256 of the file's bytes, as 64 lowercase hexadecimal characters.
     */
    #[Required]
    public string $sha256;

    /**
     * The file's length in bytes.
     */
    #[Required('size_bytes')]
    public int $sizeBytes;

    /**
     * `new EligibilityListFile()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * EligibilityListFile::with(sha256: ..., sizeBytes: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new EligibilityListFile())->withSha256(...)->withSizeBytes(...)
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
    public static function with(string $sha256, int $sizeBytes): self
    {
        $self = new self;

        $self['sha256'] = $sha256;
        $self['sizeBytes'] = $sizeBytes;

        return $self;
    }

    /**
     * The SHA-256 of the file's bytes, as 64 lowercase hexadecimal characters.
     */
    public function withSha256(string $sha256): self
    {
        $self = clone $this;
        $self['sha256'] = $sha256;

        return $self;
    }

    /**
     * The file's length in bytes.
     */
    public function withSizeBytes(int $sizeBytes): self
    {
        $self = clone $this;
        $self['sizeBytes'] = $sizeBytes;

        return $self;
    }
}
