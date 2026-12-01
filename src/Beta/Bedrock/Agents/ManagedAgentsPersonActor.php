<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A person who signed in through an identity provider.
 *
 * @phpstan-type ManagedAgentsPersonActorShape = array{
 *   issuer: string, subject: string, type: 'person_actor'
 * }
 */
final class ManagedAgentsPersonActor implements BaseModel
{
    /** @use SdkModel<ManagedAgentsPersonActorShape> */
    use SdkModel;

    /** @var 'person_actor' $type */
    #[Required(type: new ConstantOf('person_actor'))]
    public string $type = 'person_actor';

    /**
     * The person's identity provider.
     */
    #[Required]
    public string $issuer;

    /**
     * The person's subject at that identity provider.
     */
    #[Required]
    public string $subject;

    /**
     * `new ManagedAgentsPersonActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsPersonActor::with(issuer: ..., subject: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsPersonActor())->withIssuer(...)->withSubject(...)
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
    public static function with(string $issuer, string $subject): self
    {
        $self = new self;

        $self['issuer'] = $issuer;
        $self['subject'] = $subject;

        return $self;
    }

    /**
     * The person's identity provider.
     */
    public function withIssuer(string $issuer): self
    {
        $self = clone $this;
        $self['issuer'] = $issuer;

        return $self;
    }

    /**
     * The person's subject at that identity provider.
     */
    public function withSubject(string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

        return $self;
    }

    /**
     * @param 'person_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
