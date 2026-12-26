<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Workspaces;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-import-type DataResidencyShape from \Anthropic\Beta\Organization\Workspaces\DataResidency
 * @phpstan-import-type InferenceDataPrivacyShape from \Anthropic\Beta\Organization\Workspaces\InferenceDataPrivacy
 *
 * @phpstan-type WorkspaceShape = array{
 *   id: string,
 *   archivedAt: \DateTimeInterface|null,
 *   compartmentID: string,
 *   createdAt: \DateTimeInterface,
 *   dataResidency: DataResidency|DataResidencyShape,
 *   displayColor: string,
 *   externalKeyID: string|null,
 *   name: string,
 *   tags: array<string,string>,
 *   type: 'workspace',
 *   userProfileID: string|null,
 *   inferenceDataPrivacy?: null|InferenceDataPrivacy|InferenceDataPrivacyShape,
 * }
 */
final class Workspace implements BaseModel
{
    /** @use SdkModel<WorkspaceShape> */
    use SdkModel;

    /**
     * Object type.
     *
     * For Workspaces, this is always `"workspace"`.
     *
     * @var 'workspace' $type
     */
    #[Required(type: new ConstantOf('workspace'))]
    public string $type = 'workspace';

    /**
     * ID of the Workspace.
     */
    #[Required]
    public string $id;

    /**
     * RFC 3339 datetime string indicating when the Workspace was archived, or `null` if the Workspace is not archived.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * Identifier for this Workspace's encryption compartment. When you configure an
     * AWS KMS customer-managed encryption key (CMEK) that isn't bound to a user
     * profile, reference this value in your KMS key-policy condition so the key is
     * scoped to this compartment. On GCP and Azure, Anthropic enforces the compartment
     * binding automatically; you do not need to reference this value in your key
     * configuration. See the CMEK integration guide for the required key
     * configuration; unless your organization is on Claude Platform on AWS, it
     * includes a separate value used during key validation. On Claude Platform on AWS
     * there is no separate validation value: your organization's own key is validated
     * against this Workspace's own value when it is attached, so if its key policy
     * uses the compartment condition, add this value to it before attaching the key.
     */
    #[Required('compartment_id')]
    public string $compartmentID;

    /**
     * RFC 3339 datetime string indicating when the Workspace was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Data residency configuration.
     */
    #[Required('data_residency')]
    public DataResidency $dataResidency;

    /**
     * Hex color code representing the Workspace in the Anthropic Console.
     */
    #[Required('display_color')]
    public string $displayColor;

    /**
     * ID of the customer-managed encryption key (CMEK) configuration to use for this
     * Workspace. Setting this field requires CMEK to be enabled for your
     * organization. When set, data stored for this Workspace is encrypted with the
     * referenced key. Create key configurations with the External Keys API. On
     * Claude Platform on AWS the value for an AWS KMS key is the key's ARN, and your
     * organization's own key must be a single-Region key in the same Region as the
     * Workspace. If that key is outside the Workspace's AWS account, it can be attached
     * only by updating an active Workspace. On that platform the key is validated
     * against this Workspace when it is attached, so a key-policy problem is reported
     * as an error on this request. This field is write-once: once a key is attached to
     * a Workspace it cannot be detached or replaced. To rotate key material, rotate
     * the underlying key on your cloud KMS; the `external_key_id` stays the same.
     */
    #[Required('external_key_id')]
    public ?string $externalKeyID;

    /**
     * Name of the Workspace.
     */
    #[Required]
    public string $name;

    /**
     * User-defined tags as string key-value pairs. Keys may not begin with `anthropic`.
     *
     * @var array<string,string> $tags
     */
    #[Required(map: 'string')]
    public array $tags;

    /**
     * ID of the user profile attached to the Workspace, or null if it has none. Every inference request through a Workspace that has a user profile must name that profile.
     */
    #[Required('user_profile_id')]
    public ?string $userProfileID;

    /**
     * Where the Workspace's retained inference data and transcript copies go, and whether Anthropic's human review applies. The API returns this object only if you send `efs-2026-10-01` in the `anthropic-beta` header. The object includes `safeguards_storage` even if your organization doesn't have External Storage enabled. Each of the object's other fields appears only if the corresponding feature is enabled.
     */
    #[Optional('inference_data_privacy')]
    public ?InferenceDataPrivacy $inferenceDataPrivacy;

    /**
     * `new Workspace()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Workspace::with(
     *   id: ...,
     *   archivedAt: ...,
     *   compartmentID: ...,
     *   createdAt: ...,
     *   dataResidency: ...,
     *   displayColor: ...,
     *   externalKeyID: ...,
     *   name: ...,
     *   tags: ...,
     *   userProfileID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Workspace())
     *   ->withID(...)
     *   ->withArchivedAt(...)
     *   ->withCompartmentID(...)
     *   ->withCreatedAt(...)
     *   ->withDataResidency(...)
     *   ->withDisplayColor(...)
     *   ->withExternalKeyID(...)
     *   ->withName(...)
     *   ->withTags(...)
     *   ->withUserProfileID(...)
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
     * @param DataResidency|DataResidencyShape $dataResidency
     * @param array<string,string> $tags
     * @param InferenceDataPrivacy|InferenceDataPrivacyShape|null $inferenceDataPrivacy
     */
    public static function with(
        string $id,
        ?\DateTimeInterface $archivedAt,
        string $compartmentID,
        \DateTimeInterface $createdAt,
        DataResidency|array $dataResidency,
        string $displayColor,
        ?string $externalKeyID,
        string $name,
        array $tags,
        ?string $userProfileID,
        InferenceDataPrivacy|array|null $inferenceDataPrivacy = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['archivedAt'] = $archivedAt;
        $self['compartmentID'] = $compartmentID;
        $self['createdAt'] = $createdAt;
        $self['dataResidency'] = $dataResidency;
        $self['displayColor'] = $displayColor;
        $self['externalKeyID'] = $externalKeyID;
        $self['name'] = $name;
        $self['tags'] = $tags;
        $self['userProfileID'] = $userProfileID;

        null !== $inferenceDataPrivacy && $self['inferenceDataPrivacy'] = $inferenceDataPrivacy;

        return $self;
    }

    /**
     * ID of the Workspace.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * RFC 3339 datetime string indicating when the Workspace was archived, or `null` if the Workspace is not archived.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * Identifier for this Workspace's encryption compartment. When you configure an
     * AWS KMS customer-managed encryption key (CMEK) that isn't bound to a user
     * profile, reference this value in your KMS key-policy condition so the key is
     * scoped to this compartment. On GCP and Azure, Anthropic enforces the compartment
     * binding automatically; you do not need to reference this value in your key
     * configuration. See the CMEK integration guide for the required key
     * configuration; unless your organization is on Claude Platform on AWS, it
     * includes a separate value used during key validation. On Claude Platform on AWS
     * there is no separate validation value: your organization's own key is validated
     * against this Workspace's own value when it is attached, so if its key policy
     * uses the compartment condition, add this value to it before attaching the key.
     */
    public function withCompartmentID(string $compartmentID): self
    {
        $self = clone $this;
        $self['compartmentID'] = $compartmentID;

        return $self;
    }

    /**
     * RFC 3339 datetime string indicating when the Workspace was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Data residency configuration.
     *
     * @param DataResidency|DataResidencyShape $dataResidency
     */
    public function withDataResidency(DataResidency|array $dataResidency): self
    {
        $self = clone $this;
        $self['dataResidency'] = $dataResidency;

        return $self;
    }

    /**
     * Hex color code representing the Workspace in the Anthropic Console.
     */
    public function withDisplayColor(string $displayColor): self
    {
        $self = clone $this;
        $self['displayColor'] = $displayColor;

        return $self;
    }

    /**
     * ID of the customer-managed encryption key (CMEK) configuration to use for this
     * Workspace. Setting this field requires CMEK to be enabled for your
     * organization. When set, data stored for this Workspace is encrypted with the
     * referenced key. Create key configurations with the External Keys API. On
     * Claude Platform on AWS the value for an AWS KMS key is the key's ARN, and your
     * organization's own key must be a single-Region key in the same Region as the
     * Workspace. If that key is outside the Workspace's AWS account, it can be attached
     * only by updating an active Workspace. On that platform the key is validated
     * against this Workspace when it is attached, so a key-policy problem is reported
     * as an error on this request. This field is write-once: once a key is attached to
     * a Workspace it cannot be detached or replaced. To rotate key material, rotate
     * the underlying key on your cloud KMS; the `external_key_id` stays the same.
     */
    public function withExternalKeyID(?string $externalKeyID): self
    {
        $self = clone $this;
        $self['externalKeyID'] = $externalKeyID;

        return $self;
    }

    /**
     * Name of the Workspace.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * User-defined tags as string key-value pairs. Keys may not begin with `anthropic`.
     *
     * @param array<string,string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * Object type.
     *
     * For Workspaces, this is always `"workspace"`.
     *
     * @param 'workspace' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * ID of the user profile attached to the Workspace, or null if it has none. Every inference request through a Workspace that has a user profile must name that profile.
     */
    public function withUserProfileID(?string $userProfileID): self
    {
        $self = clone $this;
        $self['userProfileID'] = $userProfileID;

        return $self;
    }

    /**
     * Where the Workspace's retained inference data and transcript copies go, and whether Anthropic's human review applies. The API returns this object only if you send `efs-2026-10-01` in the `anthropic-beta` header. The object includes `safeguards_storage` even if your organization doesn't have External Storage enabled. Each of the object's other fields appears only if the corresponding feature is enabled.
     *
     * @param InferenceDataPrivacy|InferenceDataPrivacyShape $inferenceDataPrivacy
     */
    public function withInferenceDataPrivacy(
        InferenceDataPrivacy|array $inferenceDataPrivacy
    ): self {
        $self = clone $this;
        $self['inferenceDataPrivacy'] = $inferenceDataPrivacy;

        return $self;
    }
}
