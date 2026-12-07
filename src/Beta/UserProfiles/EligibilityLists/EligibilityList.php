<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\EligibilityLists;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One version of an eligibility list: the organizations that Anthropic has determined meet the definition in one of its policies. Each version is complete, is one file, and never changes.
 *
 * @phpstan-import-type EligibilityListFileShape from \Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListFile
 *
 * @phpstan-type EligibilityListShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   file: EligibilityListFile|EligibilityListFileShape,
 *   policy: string,
 *   type: 'eligibility_list',
 * }
 */
final class EligibilityList implements BaseModel
{
    /** @use SdkModel<EligibilityListShape> */
    use SdkModel;

    /**
     * Object type. Always `eligibility_list`.
     *
     * @var 'eligibility_list' $type
     */
    #[Required(type: new ConstantOf('eligibility_list'))]
    public string $type = 'eligibility_list';

    /**
     * Unique identifier for this version, prefixed `elst_`. Each version of a list has a new one.
     */
    #[Required]
    public string $id;

    /**
     * When Anthropic published this version, in RFC 3339 format.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The length and hash of this version's file, for checking a downloaded copy.
     */
    #[Required]
    public EligibilityListFile $file;

    /**
     * The policy attestation key that names this version's list.
     */
    #[Required]
    public string $policy;

    /**
     * `new EligibilityList()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * EligibilityList::with(id: ..., createdAt: ..., file: ..., policy: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new EligibilityList())
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withFile(...)
     *   ->withPolicy(...)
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
     * @param EligibilityListFile|EligibilityListFileShape $file
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        EligibilityListFile|array $file,
        string $policy,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['file'] = $file;
        $self['policy'] = $policy;

        return $self;
    }

    /**
     * Unique identifier for this version, prefixed `elst_`. Each version of a list has a new one.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When Anthropic published this version, in RFC 3339 format.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The length and hash of this version's file, for checking a downloaded copy.
     *
     * @param EligibilityListFile|EligibilityListFileShape $file
     */
    public function withFile(EligibilityListFile|array $file): self
    {
        $self = clone $this;
        $self['file'] = $file;

        return $self;
    }

    /**
     * The policy attestation key that names this version's list.
     */
    public function withPolicy(string $policy): self
    {
        $self = clone $this;
        $self['policy'] = $policy;

        return $self;
    }

    /**
     * Object type. Always `eligibility_list`.
     *
     * @param 'eligibility_list' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
