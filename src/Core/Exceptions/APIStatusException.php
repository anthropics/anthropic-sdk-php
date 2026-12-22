<?php

namespace Anthropic\Core\Exceptions;

use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaCredentialAlreadyExistsException;
use Anthropic\Beta\BetaCredentialAuthRequiredException;
use Anthropic\Beta\BetaCredentialHostInUseException;
use Anthropic\Beta\BetaCredentialHostNotAllowedException;
use Anthropic\Beta\BetaCredentialHostRestrictedException;
use Anthropic\Beta\BetaCredentialLimitExceededException;
use Anthropic\Beta\BetaCredentialReadOnlyException;
use Anthropic\Beta\BetaExternalKeyNotFoundException;
use Anthropic\Beta\BetaExternalKeyProviderMismatchException;
use Anthropic\Beta\BetaGCPProjectControlledByAnotherOrganizationException;
use Anthropic\Beta\BetaGCPProjectNotVerifiedException;
use Anthropic\Beta\BetaIPNotInAllowedRangeException;
use Anthropic\Beta\BetaMCPServerNameInvalidException;
use Anthropic\Beta\BetaOrganizationMCPServersDisabledException;
use Anthropic\Beta\BetaOrganizationNotEnrolledInBetaException;
use Anthropic\Beta\BetaRegionNotSupportedException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\BetaRequestBodyTimeoutException;
use Anthropic\Beta\BetaStorageInUseException;
use Anthropic\Beta\BetaStorageNotApprovedException;
use Anthropic\Beta\Environments\BetaEnvironmentArchivedException;
use Anthropic\Beta\Environments\BetaEnvironmentCreateDisabledException;
use Anthropic\Beta\Environments\BetaEnvironmentNotFoundException;
use Anthropic\Beta\Environments\BetaEnvironmentUpdateDisabledException;
use Anthropic\Beta\Environments\BetaInvalidConfigTypeChangeException;
use Anthropic\Beta\Environments\BetaInvalidMetadataException;
use Anthropic\Beta\Environments\Work\HeartbeatPreconditionFailedException;
use Anthropic\Beta\Messages\BetaResumptionRequestChangedException;
use Anthropic\Beta\Messages\BetaResumptionTokenCheckUnavailableException;
use Anthropic\Beta\Messages\BetaResumptionTokenInvalidException;
use Anthropic\Beta\Messages\BetaResumptionTokenRequiredException;
use Anthropic\Beta\Messages\BetaResumptionTokenUnusableException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyNotListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueNotOnListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyListedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyUnlistedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaUnknownTagKeyException;
use Anthropic\Beta\Organization\BetaApprovalRequiredException;
use Anthropic\Beta\Organization\BetaAuthorizationCheckUnavailableException;
use Anthropic\Beta\Organization\BetaHumanReviewNotAvailableException;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Beta\Organization\BetaLegalAttestationRequiredException;
use Anthropic\Beta\Organization\BetaOrganizationNotEligibleException;
use Anthropic\Beta\Organization\BetaReportPageTooLargeException;
use Anthropic\Beta\Organization\BetaTooManyReportGroupsException;
use Anthropic\Beta\Organization\ClaudeCode\ManagedSettings\BetaCMEKFeatureUnsupportedException;
use Anthropic\Beta\Organization\ClaudeCode\ManagedSettings\BetaRBACGroupManagedSettingsNotFoundException;
use Anthropic\Beta\Organization\ClaudeCode\ManagedSettings\BetaRBACGroupOrderLimitExceededException;
use Anthropic\Beta\Organization\ClaudeCode\ManagedSettings\BetaSettingsDocumentLimitExceededException;
use Anthropic\Beta\Organization\ClaudeCode\ManagedSettings\BetaSettingsHistoryLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagCredentialsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\DomainAlreadyExistsException;
use Anthropic\Beta\Organization\ClaudeTag\DomainLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\DomainReadOnlyException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\PluginLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\PluginNotAvailableException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryNotAvailableException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryReadOnlyException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryRenamedException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryWritableException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpEnvironmentNotFoundException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsRefusedException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRecordedException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRemovedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestApprovedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestDeniedException;
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Beta\Organization\Connectors\ConnectorPreviouslyRemovedException;
use Anthropic\Beta\Organization\Connectors\ConnectorRequiresSetupException;
use Anthropic\Beta\Organization\Connectors\ConnectorUnavailableException;
use Anthropic\Beta\Organization\Connectors\TooManyConnectorsException;
use Anthropic\Beta\Organization\ExternalStorage\ExternalStorageInUseException;
use Anthropic\Beta\Organization\ExternalStorage\ExternalStorageInWorkspacePolicyException;
use Anthropic\Beta\Organization\ExternalStorage\ExternalStorageNotAvailableException;
use Anthropic\Beta\Organization\ExternalStorage\GrantRequiredException;
use Anthropic\Beta\Organization\ExternalStorage\InvalidStorageARNException;
use Anthropic\Beta\Organization\ExternalStorage\ProviderNotAllowedException;
use Anthropic\Beta\Organization\ExternalStorage\StorageAlreadyRegisteredException;
use Anthropic\Beta\Organization\ExternalStorage\StorageAttachLimitReachedException;
use Anthropic\Beta\Organization\ExternalStorage\StorageCapacityReachedException;
use Anthropic\Beta\Organization\ExternalStorage\StorageChangedConcurrentlyException;
use Anthropic\Beta\Organization\ExternalStorage\StorageNotAttachableException;
use Anthropic\Beta\Organization\ExternalStorage\StorageProfileStillRequiredException;
use Anthropic\Beta\Organization\ExternalStorage\StorageVerificationFailedException;
use Anthropic\Beta\Organization\ExternalStorage\UnsupportedRegionException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistBusyException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistCannotRemoveLastRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistChangesDisabledException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistDuplicateRangeException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistRangeTooBroadException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistTooManyChangesException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistTooManyRangesException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistVersionMismatchException;
use Anthropic\Beta\Organization\IPAllowlist\IPAllowlistWouldLockOutException;
use Anthropic\Beta\Organization\RBACGroups\RBACGroupNotFoundException;
use Anthropic\Beta\Organization\SpendLimits\SpendLimitsAdminAPIWritesNotEnabledException;
use Anthropic\Beta\Organization\Users\CannotSignOutManagedMemberException;
use Anthropic\Beta\Organization\Users\CannotSignOutMembershipAdminException;
use Anthropic\Beta\Organization\Users\CannotSignOutOwnerException;
use Anthropic\Beta\Organization\Users\CannotSignOutPrimaryOwnerException;
use Anthropic\Beta\Organization\Users\CannotSignOutPrivilegedMemberException;
use Anthropic\Beta\Organization\Users\CannotSignOutSelfException;
use Anthropic\Beta\Organization\Workspaces\HumanReviewOnWithExternalStorageException;
use Anthropic\Beta\Organization\Workspaces\TranscriptsStorageRequiredException;
use Anthropic\Beta\Organization\Workspaces\WorkspaceChangedConcurrentlyException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListFileRetiredException;
use Anthropic\Beta\UserProfiles\EligibilityLists\EligibilityListNotFoundException;
use Anthropic\ClaudeCodeKeyCreatorNotMemberException;
use Anthropic\ClaudeCodeVersionTooOldException;
use Anthropic\CMEKContextUnavailableException;
use Anthropic\CMEKKeyDisabledException;
use Anthropic\CMEKKeyNetworkBlockedException;
use Anthropic\CMEKKeyUnreachableException;
use Anthropic\CMEKNotApprovedException;
use Anthropic\ContractSpendLimitReachedException;
use Anthropic\Core\Conversion;
use Anthropic\Core\Util;
use Anthropic\EnforcedSpendLimitReachedException;
use Anthropic\ErrorDetails;
use Anthropic\ErrorType;
use Anthropic\Files\FileExpiredException;
use Anthropic\Files\FileNotDownloadableException;
use Anthropic\Files\StorageQuotaExceededException;
use Anthropic\InferenceGeoRequiredException;
use Anthropic\LinkedBillingRequiredException;
use Anthropic\LinkedOrganizationBillingUnavailableException;
use Anthropic\LinkedOrganizationSpendLimitReachedException;
use Anthropic\Messages\AvailableToolsLimitExceededException;
use Anthropic\Messages\CompactionBlockAmbiguousException;
use Anthropic\Messages\CompactionBlockMisplacedException;
use Anthropic\Messages\CompactionContentMismatchException;
use Anthropic\Messages\CompactionIncompleteTurnException;
use Anthropic\Messages\CompactionNothingToSummarizeException;
use Anthropic\Messages\CompactionSignatureInvalidException;
use Anthropic\Messages\CompactionToolChangesMismatchException;
use Anthropic\Messages\CompactionTooManyToolReferencesException;
use Anthropic\Messages\CompactionUnavailableException;
use Anthropic\Messages\DocumentTextLimitExceededException;
use Anthropic\Messages\ImageDimensionsTooLargeException;
use Anthropic\Messages\MediaDownloadFailedException;
use Anthropic\Messages\MediaProcessingFailedException;
use Anthropic\Messages\SchemaCompilationRateLimitExceededException;
use Anthropic\Messages\ThreadAlreadyContinuedException;
use Anthropic\Messages\ThreadContinueInFlightException;
use Anthropic\Messages\ThreadFingerprintMismatchException;
use Anthropic\Messages\ThreadNotFoundException;
use Anthropic\Messages\ThreadUnsupportedRequestException;
use Anthropic\Messages\ToolNameConflictException;
use Anthropic\Messages\ToolReferenceUnresolvedException;
use Anthropic\Organization\APIKeyRequesterUnconfirmedException;
use Anthropic\Organization\APIKeys\OrgAPIKeyLimitExceededException;
use Anthropic\Organization\APIKeys\WorkspaceAPIKeyLimitExceededException;
use Anthropic\Organization\ChangeOutcomeUnknownException;
use Anthropic\Organization\ComplianceSettings\ComplianceAPIInUseException;
use Anthropic\Organization\ConcurrentMembershipChangeException;
use Anthropic\Organization\ExternalKeys\ExternalKeyChangedException;
use Anthropic\Organization\ExternalKeys\ExternalKeyInWorkspacePolicyException;
use Anthropic\Organization\ExternalKeys\ExternalKeyValidationFailedException;
use Anthropic\Organization\ExternalKeys\ExternalKeyValidationTimedOutException;
use Anthropic\Organization\Invites\AlreadyMemberException;
use Anthropic\Organization\Invites\CannotInviteEmailsWithUnverifiedDomainsException;
use Anthropic\Organization\Invites\EmailDomainNotAllowedException;
use Anthropic\Organization\Invites\InviteAlreadyExistsException;
use Anthropic\Organization\OrgMemberLimitExceededException;
use Anthropic\Organization\Plugins\PluginNameTakenException;
use Anthropic\Organization\Plugins\RegistrationPendingException;
use Anthropic\Organization\Plugins\ScanFailedException;
use Anthropic\Organization\Plugins\ScanPendingException;
use Anthropic\Organization\RBACGroups\RBACGroupGrantsOwnerAccessException;
use Anthropic\Organization\RBACGroups\RBACGroupOwnerAccessUnconfirmedException;
use Anthropic\Organization\RBACRoleNotFoundException;
use Anthropic\Organization\Users\CannotRemoveLastMemberException;
use Anthropic\Organization\Workspaces\BAAConfirmationRequiredException;
use Anthropic\Organization\Workspaces\KeyProfileMismatchException;
use Anthropic\Organization\Workspaces\StorageAttachedDuringArchiveException;
use Anthropic\Organization\Workspaces\StorageProfileMismatchException;
use Anthropic\Organization\Workspaces\UserProfileClearedException;
use Anthropic\Organization\Workspaces\WorkspaceCreatedIncompleteException;
use Anthropic\Organization\Workspaces\WorkspaceMemberLimitExceededException;
use Anthropic\Organization\Workspaces\WorkspacePolicyViolationException;
use Anthropic\OrganizationMediaURLsDisabledException;
use Anthropic\OrganizationOnHoldException;
use Anthropic\OrganizationTypeNotSupportedException;
use Anthropic\OrganizationURLFetchDisabledException;
use Anthropic\ParentOrganizationRequiredException;
use Anthropic\RampLimitExceededException;
use Anthropic\RequestBodyEncodingInvalidException;
use Anthropic\RequestBodyEncodingUnsupportedException;
use Anthropic\RequestBodyTooLargeAfterDecodingException;
use Anthropic\RequestJSONValuesLimitExceededException;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\SkillNameTakenException;
use Anthropic\Skills\SkillReadBlockedUndecryptableException;
use Anthropic\StorageNotReadyException;
use Anthropic\UnsupportedCharsetException;
use Anthropic\UserProfiles\UserProfileBillingNotAuthorizedException;
use Anthropic\UserProfiles\UserProfileNotBillableException;
use Anthropic\UserProfiles\UserProfileNotFoundException;
use Anthropic\UserProfiles\UserProfileRequiredException;
use Anthropic\WorkspaceHumanReviewDisabledException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @phpstan-import-type ErrorDetailsVariants from \Anthropic\ErrorDetails
 */
class APIStatusException extends APIException
{
    /** @var string */
    protected const DESC = 'Anthropic API Status Error';

    private const ERROR_CLASSES = [
        400 => BadRequestException::class,
        401 => AuthenticationException::class,
        402 => PaymentRequiredException::class,
        403 => PermissionDeniedException::class,
        404 => NotFoundException::class,
        408 => RequestTimeoutException::class,
        409 => ConflictException::class,
        412 => PreconditionFailedException::class,
        413 => ContentTooLargeException::class,
        422 => UnprocessableEntityException::class,
        429 => RateLimitException::class,
        431 => RequestHeaderFieldsTooLargeException::class,
        499 => ClientClosedRequestException::class,
        501 => NotImplementedException::class,
        503 => ServiceUnavailableException::class,
        504 => GatewayTimeoutException::class,
        529 => OverloadedException::class,
        '400 already_member' => AlreadyMemberException::class,
        '400 approval_required' => BetaApprovalRequiredException::class,
        '400 available_tools_limit_exceeded' => AvailableToolsLimitExceededException::class,
        '400 baa_confirmation_required' => BAAConfirmationRequiredException::class,
        '400 bundle_attachment_not_supported' => BundleAttachmentNotSupportedException::class,
        '400 bundle_limit_exceeded' => BundleLimitExceededException::class,
        '400 bundle_on_call' => BundleOnCallException::class,
        '400 cannot_invite_emails_with_unverified_domains' => CannotInviteEmailsWithUnverifiedDomainsException::class,
        '400 cannot_remove_last_member' => CannotRemoveLastMemberException::class,
        '400 cannot_sign_out_primary_owner' => CannotSignOutPrimaryOwnerException::class,
        '400 cannot_sign_out_self' => CannotSignOutSelfException::class,
        '400 claude_code_key_creator_not_member' => ClaudeCodeKeyCreatorNotMemberException::class,
        '400 claude_code_version_too_old' => ClaudeCodeVersionTooOldException::class,
        '400 cmek_feature_unsupported' => BetaCMEKFeatureUnsupportedException::class,
        '400 cmek_key_disabled' => CMEKKeyDisabledException::class,
        '400 cmek_key_network_blocked' => CMEKKeyNetworkBlockedException::class,
        '400 cmek_not_approved' => CMEKNotApprovedException::class,
        '400 cmek_not_ruled_out' => BetaCMEKNotRuledOutException::class,
        '400 cmek_operation_unsupported' => BetaCMEKOperationUnsupportedException::class,
        '400 compaction_block_ambiguous' => CompactionBlockAmbiguousException::class,
        '400 compaction_block_misplaced' => CompactionBlockMisplacedException::class,
        '400 compaction_content_mismatch' => CompactionContentMismatchException::class,
        '400 compaction_incomplete_turn' => CompactionIncompleteTurnException::class,
        '400 compaction_nothing_to_summarize' => CompactionNothingToSummarizeException::class,
        '400 compaction_signature_invalid' => CompactionSignatureInvalidException::class,
        '400 compaction_too_many_tool_references' => CompactionTooManyToolReferencesException::class,
        '400 compaction_tool_changes_mismatch' => CompactionToolChangesMismatchException::class,
        '400 compliance_api_in_use' => ComplianceAPIInUseException::class,
        '400 connector_previously_removed' => ConnectorPreviouslyRemovedException::class,
        '400 connector_request_approved' => ConnectorRequestApprovedException::class,
        '400 connector_request_denied' => ConnectorRequestDeniedException::class,
        '400 connector_requires_setup' => ConnectorRequiresSetupException::class,
        '400 connector_unavailable' => ConnectorUnavailableException::class,
        '400 credential_auth_required' => BetaCredentialAuthRequiredException::class,
        '400 credential_host_not_allowed' => BetaCredentialHostNotAllowedException::class,
        '400 credential_host_restricted' => BetaCredentialHostRestrictedException::class,
        '400 credential_limit_exceeded' => BetaCredentialLimitExceededException::class,
        '400 credential_read_only' => BetaCredentialReadOnlyException::class,
        '400 document_text_limit_exceeded' => DocumentTextLimitExceededException::class,
        '400 domain_limit_exceeded' => DomainLimitExceededException::class,
        '400 domain_read_only' => DomainReadOnlyException::class,
        '400 email_domain_not_allowed' => EmailDomainNotAllowedException::class,
        '400 environment_archived' => BetaEnvironmentArchivedException::class,
        '400 external_key_in_workspace_policy' => ExternalKeyInWorkspacePolicyException::class,
        '400 external_key_not_found' => BetaExternalKeyNotFoundException::class,
        '400 external_key_provider_mismatch' => BetaExternalKeyProviderMismatchException::class,
        '400 external_key_validation_failed' => ExternalKeyValidationFailedException::class,
        '400 external_key_validation_timed_out' => ExternalKeyValidationTimedOutException::class,
        '400 external_storage_in_use' => ExternalStorageInUseException::class,
        '400 external_storage_in_workspace_policy' => ExternalStorageInWorkspacePolicyException::class,
        '400 external_storage_not_available' => ExternalStorageNotAvailableException::class,
        '400 file_not_downloadable' => FileNotDownloadableException::class,
        '400 gcp_project_not_verified' => BetaGCPProjectNotVerifiedException::class,
        '400 grant_required' => GrantRequiredException::class,
        '400 human_review_not_available' => BetaHumanReviewNotAvailableException::class,
        '400 human_review_on_with_external_storage' => HumanReviewOnWithExternalStorageException::class,
        '400 image_dimensions_too_large' => ImageDimensionsTooLargeException::class,
        '400 inference_geo_required' => InferenceGeoRequiredException::class,
        '400 invalid_config_type_change' => BetaInvalidConfigTypeChangeException::class,
        '400 invalid_metadata' => BetaInvalidMetadataException::class,
        '400 invalid_storage_arn' => InvalidStorageARNException::class,
        '400 invalid_tag_value' => BetaInvalidTagValueException::class,
        '400 invite_already_exists' => InviteAlreadyExistsException::class,
        '400 ip_allowlist_cannot_remove_last_range' => IPAllowlistCannotRemoveLastRangeException::class,
        '400 ip_allowlist_duplicate_range' => IPAllowlistDuplicateRangeException::class,
        '400 ip_allowlist_range_too_broad' => IPAllowlistRangeTooBroadException::class,
        '400 ip_allowlist_too_many_changes' => IPAllowlistTooManyChangesException::class,
        '400 ip_allowlist_too_many_ranges' => IPAllowlistTooManyRangesException::class,
        '400 ip_allowlist_would_lock_out' => IPAllowlistWouldLockOutException::class,
        '400 key_profile_mismatch' => KeyProfileMismatchException::class,
        '400 legal_attestation_required' => BetaLegalAttestationRequiredException::class,
        '400 mcp_server_name_invalid' => BetaMCPServerNameInvalidException::class,
        '400 media_download_failed' => MediaDownloadFailedException::class,
        '400 media_processing_failed' => MediaProcessingFailedException::class,
        '400 org_api_key_limit_exceeded' => OrgAPIKeyLimitExceededException::class,
        '400 org_member_limit_exceeded' => OrgMemberLimitExceededException::class,
        '400 organization_not_eligible' => BetaOrganizationNotEligibleException::class,
        '400 organization_not_enrolled_in_beta' => BetaOrganizationNotEnrolledInBetaException::class,
        '400 organization_on_hold' => OrganizationOnHoldException::class,
        '400 organization_type_not_supported' => OrganizationTypeNotSupportedException::class,
        '400 organization_url_fetch_disabled' => OrganizationURLFetchDisabledException::class,
        '400 parent_organization_required' => ParentOrganizationRequiredException::class,
        '400 plugin_limit_exceeded' => PluginLimitExceededException::class,
        '400 plugin_not_available' => PluginNotAvailableException::class,
        '400 provider_not_allowed' => ProviderNotAllowedException::class,
        '400 rbac_group_grants_owner_access' => RBACGroupGrantsOwnerAccessException::class,
        '400 rbac_group_order_limit_exceeded' => BetaRBACGroupOrderLimitExceededException::class,
        '400 rbac_group_owner_access_unconfirmed' => RBACGroupOwnerAccessUnconfirmedException::class,
        '400 region_not_supported' => BetaRegionNotSupportedException::class,
        '400 report_page_too_large' => BetaReportPageTooLargeException::class,
        '400 repository_limit_exceeded' => RepositoryLimitExceededException::class,
        '400 repository_not_available' => RepositoryNotAvailableException::class,
        '400 repository_read_only' => RepositoryReadOnlyException::class,
        '400 repository_renamed' => RepositoryRenamedException::class,
        '400 repository_writable' => RepositoryWritableException::class,
        '400 request_body_encoding_invalid' => RequestBodyEncodingInvalidException::class,
        '400 request_body_encoding_unsupported' => RequestBodyEncodingUnsupportedException::class,
        '400 request_body_timeout' => BetaRequestBodyTimeoutException::class,
        '400 request_json_values_limit_exceeded' => RequestJSONValuesLimitExceededException::class,
        '400 resumption_request_changed' => BetaResumptionRequestChangedException::class,
        '400 resumption_token_invalid' => BetaResumptionTokenInvalidException::class,
        '400 resumption_token_required' => BetaResumptionTokenRequiredException::class,
        '400 resumption_token_unusable' => BetaResumptionTokenUnusableException::class,
        '400 scan_failed' => ScanFailedException::class,
        '400 settings_document_limit_exceeded' => BetaSettingsDocumentLimitExceededException::class,
        '400 settings_history_limit_exceeded' => BetaSettingsHistoryLimitExceededException::class,
        '400 slack_channel_set_up_settings_refused' => SlackChannelSetUpSettingsRefusedException::class,
        '400 storage_attach_limit_reached' => StorageAttachLimitReachedException::class,
        '400 storage_capacity_reached' => StorageCapacityReachedException::class,
        '400 storage_not_approved' => BetaStorageNotApprovedException::class,
        '400 storage_not_attachable' => StorageNotAttachableException::class,
        '400 storage_profile_mismatch' => StorageProfileMismatchException::class,
        '400 storage_profile_still_required' => StorageProfileStillRequiredException::class,
        '400 storage_quota_exceeded' => StorageQuotaExceededException::class,
        '400 storage_verification_failed' => StorageVerificationFailedException::class,
        '400 tag_key_archived' => BetaTagKeyArchivedException::class,
        '400 tag_key_not_list' => BetaTagKeyNotListException::class,
        '400 tag_value_archived' => BetaTagValueArchivedException::class,
        '400 tag_value_not_on_list' => BetaTagValueNotOnListException::class,
        '400 thread_already_continued' => ThreadAlreadyContinuedException::class,
        '400 thread_continue_in_flight' => ThreadContinueInFlightException::class,
        '400 thread_fingerprint_mismatch' => ThreadFingerprintMismatchException::class,
        '400 thread_unsupported_request' => ThreadUnsupportedRequestException::class,
        '400 too_many_connector_requests' => TooManyConnectorRequestsException::class,
        '400 too_many_connectors' => TooManyConnectorsException::class,
        '400 too_many_listed_tag_values' => BetaTooManyListedTagValuesException::class,
        '400 too_many_report_groups' => BetaTooManyReportGroupsException::class,
        '400 too_many_unlisted_tag_values' => BetaTooManyUnlistedTagValuesException::class,
        '400 tool_name_conflict' => ToolNameConflictException::class,
        '400 tool_reference_unresolved' => ToolReferenceUnresolvedException::class,
        '400 transcripts_storage_required' => TranscriptsStorageRequiredException::class,
        '400 unknown_tag_key' => BetaUnknownTagKeyException::class,
        '400 unsupported_charset' => UnsupportedCharsetException::class,
        '400 unsupported_region' => UnsupportedRegionException::class,
        '400 user_profile_cleared' => UserProfileClearedException::class,
        '400 user_profile_not_found' => UserProfileNotFoundException::class,
        '400 user_profile_required' => UserProfileRequiredException::class,
        '400 workspace_api_key_limit_exceeded' => WorkspaceAPIKeyLimitExceededException::class,
        '400 workspace_human_review_disabled' => WorkspaceHumanReviewDisabledException::class,
        '400 workspace_member_limit_exceeded' => WorkspaceMemberLimitExceededException::class,
        '400 workspace_policy_violation' => WorkspacePolicyViolationException::class,
        '402 linked_organization_billing_unavailable' => LinkedOrganizationBillingUnavailableException::class,
        '402 linked_organization_spend_limit_reached' => LinkedOrganizationSpendLimitReachedException::class,
        '403 api_key_requester_unconfirmed' => APIKeyRequesterUnconfirmedException::class,
        '403 api_key_scope_missing' => APIKeyScopeMissingException::class,
        '403 cannot_sign_out_managed_member' => CannotSignOutManagedMemberException::class,
        '403 cannot_sign_out_membership_admin' => CannotSignOutMembershipAdminException::class,
        '403 cannot_sign_out_owner' => CannotSignOutOwnerException::class,
        '403 cannot_sign_out_privileged_member' => CannotSignOutPrivilegedMemberException::class,
        '403 claude_tag_credentials_not_enabled' => ClaudeTagCredentialsNotEnabledException::class,
        '403 claude_tag_writes_not_enabled' => ClaudeTagWritesNotEnabledException::class,
        '403 compliance_configuration_restricted' => ComplianceConfigurationRestrictedException::class,
        '403 environment_create_disabled' => BetaEnvironmentCreateDisabledException::class,
        '403 environment_update_disabled' => BetaEnvironmentUpdateDisabledException::class,
        '403 ip_allowlist_changes_disabled' => IPAllowlistChangesDisabledException::class,
        '403 ip_not_in_allowed_range' => BetaIPNotInAllowedRangeException::class,
        '403 linked_billing_required' => LinkedBillingRequiredException::class,
        '403 organization_level_scoped_api_key_required' => OrganizationLevelScopedAPIKeyRequiredException::class,
        '403 organization_mcp_servers_disabled' => BetaOrganizationMCPServersDisabledException::class,
        '403 organization_media_urls_disabled' => OrganizationMediaURLsDisabledException::class,
        '403 remote_sessions_not_enabled' => BetaRemoteSessionsNotEnabledException::class,
        '403 sandbox_egress_restricted' => SandboxEgressRestrictedException::class,
        '403 spend_limits_admin_api_writes_not_enabled' => SpendLimitsAdminAPIWritesNotEnabledException::class,
        '403 user_profile_billing_not_authorized' => UserProfileBillingNotAuthorizedException::class,
        '403 user_profile_not_billable' => UserProfileNotBillableException::class,
        '404 eligibility_list_file_retired' => EligibilityListFileRetiredException::class,
        '404 eligibility_list_not_found' => EligibilityListNotFoundException::class,
        '404 environment_not_found' => BetaEnvironmentNotFoundException::class,
        '404 file_expired' => FileExpiredException::class,
        '404 rbac_group_managed_settings_not_found' => BetaRBACGroupManagedSettingsNotFoundException::class,
        '404 rbac_group_not_found' => RBACGroupNotFoundException::class,
        '404 rbac_role_not_found' => RBACRoleNotFoundException::class,
        '404 slack_channel_set_up_environment_not_found' => SlackChannelSetUpEnvironmentNotFoundException::class,
        '404 thread_not_found' => ThreadNotFoundException::class,
        '409 concurrent_membership_change' => ConcurrentMembershipChangeException::class,
        '409 credential_already_exists' => BetaCredentialAlreadyExistsException::class,
        '409 credential_host_in_use' => BetaCredentialHostInUseException::class,
        '409 domain_already_exists' => DomainAlreadyExistsException::class,
        '409 external_key_changed' => ExternalKeyChangedException::class,
        '409 gcp_project_controlled_by_another_organization' => BetaGCPProjectControlledByAnotherOrganizationException::class,
        '409 ip_allowlist_busy' => IPAllowlistBusyException::class,
        '409 ip_allowlist_version_mismatch' => IPAllowlistVersionMismatchException::class,
        '409 plugin_name_taken' => PluginNameTakenException::class,
        '409 scan_pending' => ScanPendingException::class,
        '409 skill_name_taken' => SkillNameTakenException::class,
        '409 skill_read_blocked_undecryptable' => SkillReadBlockedUndecryptableException::class,
        '409 slack_channel_set_up_settings_conflict' => SlackChannelSetUpSettingsConflictException::class,
        '409 storage_already_registered' => StorageAlreadyRegisteredException::class,
        '409 storage_attached_during_archive' => StorageAttachedDuringArchiveException::class,
        '409 storage_changed_concurrently' => StorageChangedConcurrentlyException::class,
        '409 storage_in_use' => BetaStorageInUseException::class,
        '409 workspace_changed_concurrently' => WorkspaceChangedConcurrentlyException::class,
        '412 heartbeat_precondition_failed' => HeartbeatPreconditionFailedException::class,
        '413 request_body_too_large_after_decoding' => RequestBodyTooLargeAfterDecodingException::class,
        '429 contract_spend_limit_reached' => ContractSpendLimitReachedException::class,
        '429 enforced_spend_limit_reached' => EnforcedSpendLimitReachedException::class,
        '429 ramp_limit_exceeded' => RampLimitExceededException::class,
        '429 schema_compilation_rate_limit_exceeded' => SchemaCompilationRateLimitExceededException::class,
        '503 authorization_check_unavailable' => BetaAuthorizationCheckUnavailableException::class,
        '503 block_not_recorded' => BlockNotRecordedException::class,
        '503 block_not_removed' => BlockNotRemovedException::class,
        '503 change_outcome_unknown' => ChangeOutcomeUnknownException::class,
        '503 cmek_context_unavailable' => CMEKContextUnavailableException::class,
        '503 cmek_key_unreachable' => CMEKKeyUnreachableException::class,
        '503 registration_pending' => RegistrationPendingException::class,
        '503 storage_not_ready' => StorageNotReadyException::class,
        '503 workspace_created_incomplete' => WorkspaceCreatedIncompleteException::class,
        '529 compaction_unavailable' => CompactionUnavailableException::class,
        '529 resumption_token_check_unavailable' => BetaResumptionTokenCheckUnavailableException::class,
    ];

    public ?int $status;

    /** @deprecated use `getType()` instead */
    public readonly ?ErrorType $type;

    public function __construct(
        public RequestInterface $request,
        ResponseInterface $response,
        ?\Throwable $previous = null,
        string $message = '',
        ?ErrorType $type = null,
        mixed $body = null,
    ) {
        $this->response = $response;
        $this->status = $response->getStatusCode();
        $this->body = $body ?? self::decodeBody($response);
        $this->type = $type ?? ErrorType::tryFrom($this->getType() ?? '');

        $text = self::firstNonEmptyString($message, Util::dig(Util::dig($this->body, 'error'), 'message'), $this->body);
        $summary = ($this->status >= 400 ? "{$this->status} " : '')
            .($text ?? (is_null($this->body) ? 'status code (no body)' : json_encode($this->body, flags: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)));

        $items = [];
        foreach ([
            'error_code' => self::firstNonEmptyString(
                Util::dig(Util::dig(Util::dig($this->body, 'error'), 'details'), 'error_code'),
            ),
            'request_id' => self::firstNonEmptyString(
                $this->getRequestID(),
                Util::dig($this->body, 'request_id'),
            ),
            'path' => $request->getUri()->getPath(),
            'type' => self::firstNonEmptyString(
                Util::dig(Util::dig($this->body, 'error'), 'type')
            ),
        ] as $label => $value) {
            if (!is_null($value)) {
                $items[] = "{$label}: {$value}";
            }
        }

        $summary .= ' ('.implode(', ', $items).')';

        $details = Util::dig(Util::dig($this->body, 'error'), 'details');
        if (!is_null($text) && !is_null($details) && (!is_array($details) || [] !== array_diff_key($details, ['error_code' => true]))) {
            $summary .= "\n\n".Util::prettyEncodeJson($details);
        }

        parent::__construct(request: $request, message: $summary, previous: $previous);
    }

    public static function from(
        #[\SensitiveParameter]
        RequestInterface $request,
        ResponseInterface $response,
        string $message = '',
        ?ErrorType $type = null,
        mixed $body = null,
    ): self {
        $status = $response->getStatusCode();
        $body ??= self::decodeBody($response);
        $errorCode = Util::dig(Util::dig(Util::dig($body, 'error'), 'details'), 'error_code');

        $cls = self::ERROR_CLASSES[is_string($errorCode) ? "{$status} {$errorCode}" : $status]
            ?? self::ERROR_CLASSES[$status]
            ?? ($status >= 500 ? InternalServerException::class : APIStatusException::class);

        return new $cls(
            request: $request,
            response: $response,
            message: $message,
            type: $type,
            body: $body
        );
    }

    /**
     * A human-readable explanation of the error. Its wording can change, so don't match on it.
     *
     * `error.message` from the response body, if present.
     */
    public function getAPIMessage(): ?string
    {
        try {
            // @phpstan-ignore return.type
            return Conversion::coerce(
                'string',
                value: Util::dig(Util::dig($this->body, 'error'), 'message'),
            );
        } catch (\TypeError) {
            return null;
        }
    }

    /**
     * The broad category of the error.
     *
     * `error.type` from the response body, if present.
     *
     * @return value-of<ErrorType>|null
     */
    public function getType(): ?string
    {
        try {
            // @phpstan-ignore return.type
            return Conversion::coerce(
                ErrorType::class,
                value: Util::dig(Util::dig($this->body, 'error'), 'type'),
            );
        } catch (\TypeError) {
            return null;
        }
    }

    /**
     * A stable code that names the cause.
     *
     * `error.details.error_code` from the response body, if present and a string.
     */
    public function getErrorCode(): ?string
    {
        $errorCode = Util::dig(Util::dig(Util::dig($this->body, 'error'), 'details'), 'error_code');

        return is_string($errorCode) ? $errorCode : null;
    }

    /**
     * Machine-readable detail about the cause of the error. `error_code` names the cause; branch on it rather than on `message`. Absent when the error has no code. Treat an unrecognized `error_code` as the bare `type`.
     *
     * `error.details` from the response body, if present.
     *
     * @return ErrorDetailsVariants|null
     */
    public function getDetails(): mixed
    {
        // @phpstan-ignore return.type
        return Conversion::coerce(
            ErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );
    }

    private static function decodeBody(ResponseInterface $response): mixed
    {
        try {
            $body = (string) $response->getBody();
        } catch (\RuntimeException) {
            // The body was cut off, but the status arrived.
            $body = '';
        }

        try {
            return json_decode($body, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return '' == $body ? null : $body;
        }
    }

    private static function firstNonEmptyString(mixed ...$values): ?string
    {
        foreach ($values as $value) {
            if (is_string($value) && '' !== $value) {
                return $value;
            }
        }

        return null;
    }
}
