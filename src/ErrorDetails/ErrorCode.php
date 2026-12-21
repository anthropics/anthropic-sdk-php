<?php

declare(strict_types=1);

namespace Anthropic\ErrorDetails;

enum ErrorCode: string
{
    case AVAILABLE_TOOLS_LIMIT_EXCEEDED = 'available_tools_limit_exceeded';

    case CLAUDE_CODE_KEY_CREATOR_NOT_MEMBER = 'claude_code_key_creator_not_member';

    case CLAUDE_CODE_VERSION_TOO_OLD = 'claude_code_version_too_old';

    case CMEK_KEY_DISABLED = 'cmek_key_disabled';

    case CMEK_KEY_NETWORK_BLOCKED = 'cmek_key_network_blocked';

    case CMEK_NOT_APPROVED = 'cmek_not_approved';

    case COMPACTION_BLOCK_AMBIGUOUS = 'compaction_block_ambiguous';

    case COMPACTION_BLOCK_MISPLACED = 'compaction_block_misplaced';

    case COMPACTION_CONTENT_MISMATCH = 'compaction_content_mismatch';

    case COMPACTION_INCOMPLETE_TURN = 'compaction_incomplete_turn';

    case COMPACTION_NOTHING_TO_SUMMARIZE = 'compaction_nothing_to_summarize';

    case COMPACTION_SIGNATURE_INVALID = 'compaction_signature_invalid';

    case COMPACTION_TOO_MANY_TOOL_REFERENCES = 'compaction_too_many_tool_references';

    case COMPACTION_TOOL_CHANGES_MISMATCH = 'compaction_tool_changes_mismatch';

    case IMAGE_DIMENSIONS_TOO_LARGE = 'image_dimensions_too_large';

    case INFERENCE_GEO_REQUIRED = 'inference_geo_required';

    case MEDIA_DOWNLOAD_FAILED = 'media_download_failed';

    case MEDIA_PROCESSING_FAILED = 'media_processing_failed';

    case ORGANIZATION_ON_HOLD = 'organization_on_hold';

    case ORGANIZATION_URL_FETCH_DISABLED = 'organization_url_fetch_disabled';

    case REQUEST_BODY_ENCODING_INVALID = 'request_body_encoding_invalid';

    case REQUEST_BODY_ENCODING_UNSUPPORTED = 'request_body_encoding_unsupported';

    case REQUEST_JSON_VALUES_LIMIT_EXCEEDED = 'request_json_values_limit_exceeded';

    case THREAD_ALREADY_CONTINUED = 'thread_already_continued';

    case THREAD_CONTINUE_IN_FLIGHT = 'thread_continue_in_flight';

    case THREAD_FINGERPRINT_MISMATCH = 'thread_fingerprint_mismatch';

    case THREAD_UNSUPPORTED_REQUEST = 'thread_unsupported_request';

    case TOOL_NAME_CONFLICT = 'tool_name_conflict';

    case TOOL_REFERENCE_UNRESOLVED = 'tool_reference_unresolved';

    case USER_PROFILE_REQUIRED = 'user_profile_required';

    case LINKED_ORGANIZATION_BILLING_UNAVAILABLE = 'linked_organization_billing_unavailable';

    case LINKED_ORGANIZATION_SPEND_LIMIT_REACHED = 'linked_organization_spend_limit_reached';

    case LINKED_BILLING_REQUIRED = 'linked_billing_required';

    case ORGANIZATION_MEDIA_URLS_DISABLED = 'organization_media_urls_disabled';

    case USER_PROFILE_BILLING_NOT_AUTHORIZED = 'user_profile_billing_not_authorized';

    case USER_PROFILE_NOT_BILLABLE = 'user_profile_not_billable';

    case THREAD_NOT_FOUND = 'thread_not_found';

    case SKILL_READ_BLOCKED_UNDECRYPTABLE = 'skill_read_blocked_undecryptable';

    case REQUEST_BODY_TOO_LARGE_AFTER_DECODING = 'request_body_too_large_after_decoding';

    case CONTRACT_SPEND_LIMIT_REACHED = 'contract_spend_limit_reached';

    case ENFORCED_SPEND_LIMIT_REACHED = 'enforced_spend_limit_reached';

    case RAMP_LIMIT_EXCEEDED = 'ramp_limit_exceeded';

    case SCHEMA_COMPILATION_RATE_LIMIT_EXCEEDED = 'schema_compilation_rate_limit_exceeded';

    case CMEK_KEY_UNREACHABLE = 'cmek_key_unreachable';

    case STORAGE_NOT_READY = 'storage_not_ready';

    case COMPACTION_UNAVAILABLE = 'compaction_unavailable';

    case DOCUMENT_TEXT_LIMIT_EXCEEDED = 'document_text_limit_exceeded';

    case WORKSPACE_HUMAN_REVIEW_DISABLED = 'workspace_human_review_disabled';

    case STORAGE_QUOTA_EXCEEDED = 'storage_quota_exceeded';

    case FILE_NOT_DOWNLOADABLE = 'file_not_downloadable';

    case FILE_EXPIRED = 'file_expired';

    case CMEK_CONTEXT_UNAVAILABLE = 'cmek_context_unavailable';

    case ORG_API_KEY_LIMIT_EXCEEDED = 'org_api_key_limit_exceeded';

    case WORKSPACE_API_KEY_LIMIT_EXCEEDED = 'workspace_api_key_limit_exceeded';

    case API_KEY_REQUESTER_UNCONFIRMED = 'api_key_requester_unconfirmed';

    case SANDBOX_EGRESS_RESTRICTED = 'sandbox_egress_restricted';

    case USER_PROFILE_NOT_FOUND = 'user_profile_not_found';

    case EXTERNAL_KEY_IN_WORKSPACE_POLICY = 'external_key_in_workspace_policy';

    case ALREADY_MEMBER = 'already_member';

    case CANNOT_INVITE_EMAILS_WITH_UNVERIFIED_DOMAINS = 'cannot_invite_emails_with_unverified_domains';

    case EMAIL_DOMAIN_NOT_ALLOWED = 'email_domain_not_allowed';

    case INVITE_ALREADY_EXISTS = 'invite_already_exists';

    case ORG_MEMBER_LIMIT_EXCEEDED = 'org_member_limit_exceeded';

    case RBAC_GROUP_GRANTS_OWNER_ACCESS = 'rbac_group_grants_owner_access';

    case RBAC_GROUP_OWNER_ACCESS_UNCONFIRMED = 'rbac_group_owner_access_unconfirmed';

    case CANNOT_REMOVE_LAST_MEMBER = 'cannot_remove_last_member';

    case CONCURRENT_MEMBERSHIP_CHANGE = 'concurrent_membership_change';

    case EXTERNAL_KEY_VALIDATION_FAILED = 'external_key_validation_failed';

    case EXTERNAL_KEY_VALIDATION_TIMED_OUT = 'external_key_validation_timed_out';

    case KEY_PROFILE_MISMATCH = 'key_profile_mismatch';

    case WORKSPACE_POLICY_VIOLATION = 'workspace_policy_violation';

    case EXTERNAL_KEY_CHANGED = 'external_key_changed';

    case WORKSPACE_CREATED_INCOMPLETE = 'workspace_created_incomplete';

    case BAA_CONFIRMATION_REQUIRED = 'baa_confirmation_required';

    case STORAGE_PROFILE_MISMATCH = 'storage_profile_mismatch';

    case USER_PROFILE_CLEARED = 'user_profile_cleared';

    case CHANGE_OUTCOME_UNKNOWN = 'change_outcome_unknown';

    case STORAGE_ATTACHED_DURING_ARCHIVE = 'storage_attached_during_archive';

    case WORKSPACE_MEMBER_LIMIT_EXCEEDED = 'workspace_member_limit_exceeded';

    case COMPLIANCE_API_IN_USE = 'compliance_api_in_use';

    case ORGANIZATION_TYPE_NOT_SUPPORTED = 'organization_type_not_supported';

    case PARENT_ORGANIZATION_REQUIRED = 'parent_organization_required';

    case RBAC_ROLE_NOT_FOUND = 'rbac_role_not_found';

    case UNSUPPORTED_CHARSET = 'unsupported_charset';

    case PLUGIN_NAME_TAKEN = 'plugin_name_taken';

    case SKILL_NAME_TAKEN = 'skill_name_taken';

    case REGISTRATION_PENDING = 'registration_pending';

    case SCAN_FAILED = 'scan_failed';

    case SCAN_PENDING = 'scan_pending';

    case MCP_SERVER_NAME_INVALID = 'mcp_server_name_invalid';

    case RESUMPTION_REQUEST_CHANGED = 'resumption_request_changed';

    case RESUMPTION_TOKEN_INVALID = 'resumption_token_invalid';

    case RESUMPTION_TOKEN_REQUIRED = 'resumption_token_required';

    case RESUMPTION_TOKEN_UNUSABLE = 'resumption_token_unusable';

    case ORGANIZATION_MCP_SERVERS_DISABLED = 'organization_mcp_servers_disabled';

    case RESUMPTION_TOKEN_CHECK_UNAVAILABLE = 'resumption_token_check_unavailable';

    case ENVIRONMENT_CREATE_DISABLED = 'environment_create_disabled';

    case ENVIRONMENT_ARCHIVED = 'environment_archived';

    case INVALID_CONFIG_TYPE_CHANGE = 'invalid_config_type_change';

    case ENVIRONMENT_UPDATE_DISABLED = 'environment_update_disabled';

    case HEARTBEAT_PRECONDITION_FAILED = 'heartbeat_precondition_failed';

    case INVALID_METADATA = 'invalid_metadata';

    case AUTHORIZATION_CHECK_UNAVAILABLE = 'authorization_check_unavailable';

    case ELIGIBILITY_LIST_NOT_FOUND = 'eligibility_list_not_found';

    case ELIGIBILITY_LIST_FILE_RETIRED = 'eligibility_list_file_retired';

    case GRANT_REQUIRED = 'grant_required';

    case ORGANIZATION_NOT_ELIGIBLE = 'organization_not_eligible';

    case PROVIDER_NOT_ALLOWED = 'provider_not_allowed';

    case UNSUPPORTED_REGION = 'unsupported_region';

    case STORAGE_ALREADY_REGISTERED = 'storage_already_registered';

    case INVALID_STORAGE_ARN = 'invalid_storage_arn';

    case EXTERNAL_STORAGE_IN_USE = 'external_storage_in_use';

    case EXTERNAL_STORAGE_IN_WORKSPACE_POLICY = 'external_storage_in_workspace_policy';

    case STORAGE_VERIFICATION_FAILED = 'storage_verification_failed';

    case EXTERNAL_KEY_NOT_FOUND = 'external_key_not_found';

    case EXTERNAL_KEY_PROVIDER_MISMATCH = 'external_key_provider_mismatch';

    case GCP_PROJECT_NOT_VERIFIED = 'gcp_project_not_verified';

    case REGION_NOT_SUPPORTED = 'region_not_supported';

    case STORAGE_NOT_APPROVED = 'storage_not_approved';

    case GCP_PROJECT_CONTROLLED_BY_ANOTHER_ORGANIZATION = 'gcp_project_controlled_by_another_organization';

    case STORAGE_IN_USE = 'storage_in_use';

    case CANNOT_SIGN_OUT_PRIMARY_OWNER = 'cannot_sign_out_primary_owner';

    case CANNOT_SIGN_OUT_SELF = 'cannot_sign_out_self';

    case ORGANIZATION_NOT_ENROLLED_IN_BETA = 'organization_not_enrolled_in_beta';

    case CANNOT_SIGN_OUT_MANAGED_MEMBER = 'cannot_sign_out_managed_member';

    case CANNOT_SIGN_OUT_MEMBERSHIP_ADMIN = 'cannot_sign_out_membership_admin';

    case CANNOT_SIGN_OUT_OWNER = 'cannot_sign_out_owner';

    case CANNOT_SIGN_OUT_PRIVILEGED_MEMBER = 'cannot_sign_out_privileged_member';

    case APPROVAL_REQUIRED = 'approval_required';

    case EXTERNAL_STORAGE_NOT_AVAILABLE = 'external_storage_not_available';

    case HUMAN_REVIEW_NOT_AVAILABLE = 'human_review_not_available';

    case HUMAN_REVIEW_ON_WITH_EXTERNAL_STORAGE = 'human_review_on_with_external_storage';

    case STORAGE_CAPACITY_REACHED = 'storage_capacity_reached';

    case STORAGE_NOT_ATTACHABLE = 'storage_not_attachable';

    case TRANSCRIPTS_STORAGE_REQUIRED = 'transcripts_storage_required';

    case STORAGE_ATTACH_LIMIT_REACHED = 'storage_attach_limit_reached';

    case STORAGE_PROFILE_STILL_REQUIRED = 'storage_profile_still_required';

    case STORAGE_CHANGED_CONCURRENTLY = 'storage_changed_concurrently';

    case WORKSPACE_CHANGED_CONCURRENTLY = 'workspace_changed_concurrently';

    case IP_NOT_IN_ALLOWED_RANGE = 'ip_not_in_allowed_range';

    case IP_ALLOWLIST_CANNOT_REMOVE_LAST_RANGE = 'ip_allowlist_cannot_remove_last_range';

    case IP_ALLOWLIST_DUPLICATE_RANGE = 'ip_allowlist_duplicate_range';

    case IP_ALLOWLIST_RANGE_TOO_BROAD = 'ip_allowlist_range_too_broad';

    case IP_ALLOWLIST_TOO_MANY_CHANGES = 'ip_allowlist_too_many_changes';

    case IP_ALLOWLIST_TOO_MANY_RANGES = 'ip_allowlist_too_many_ranges';

    case IP_ALLOWLIST_WOULD_LOCK_OUT = 'ip_allowlist_would_lock_out';

    case IP_ALLOWLIST_CHANGES_DISABLED = 'ip_allowlist_changes_disabled';

    case IP_ALLOWLIST_BUSY = 'ip_allowlist_busy';

    case IP_ALLOWLIST_VERSION_MISMATCH = 'ip_allowlist_version_mismatch';

    case REPORT_PAGE_TOO_LARGE = 'report_page_too_large';

    case TOO_MANY_REPORT_GROUPS = 'too_many_report_groups';

    case SPEND_LIMITS_ADMIN_API_WRITES_NOT_ENABLED = 'spend_limits_admin_api_writes_not_enabled';

    case TOO_MANY_CONNECTORS = 'too_many_connectors';

    case TOO_MANY_CONNECTOR_REQUESTS = 'too_many_connector_requests';

    case CONNECTOR_PREVIOUSLY_REMOVED = 'connector_previously_removed';

    case CONNECTOR_REQUEST_DENIED = 'connector_request_denied';

    case CONNECTOR_REQUIRES_SETUP = 'connector_requires_setup';

    case CONNECTOR_UNAVAILABLE = 'connector_unavailable';

    case LEGAL_ATTESTATION_REQUIRED = 'legal_attestation_required';

    case BLOCK_NOT_REMOVED = 'block_not_removed';

    case CONNECTOR_REQUEST_APPROVED = 'connector_request_approved';

    case BLOCK_NOT_RECORDED = 'block_not_recorded';

    case TAG_KEY_NOT_LIST = 'tag_key_not_list';

    case INVALID_TAG_VALUE = 'invalid_tag_value';

    case TAG_KEY_ARCHIVED = 'tag_key_archived';

    case TOO_MANY_LISTED_TAG_VALUES = 'too_many_listed_tag_values';

    case TAG_VALUE_ARCHIVED = 'tag_value_archived';

    case TAG_VALUE_NOT_ON_LIST = 'tag_value_not_on_list';

    case TOO_MANY_UNLISTED_TAG_VALUES = 'too_many_unlisted_tag_values';

    case UNKNOWN_TAG_KEY = 'unknown_tag_key';

    case REQUEST_BODY_TIMEOUT = 'request_body_timeout';

    case SETTINGS_DOCUMENT_LIMIT_EXCEEDED = 'settings_document_limit_exceeded';

    case SETTINGS_HISTORY_LIMIT_EXCEEDED = 'settings_history_limit_exceeded';

    case CMEK_FEATURE_UNSUPPORTED = 'cmek_feature_unsupported';

    case RBAC_GROUP_MANAGED_SETTINGS_NOT_FOUND = 'rbac_group_managed_settings_not_found';

    case RBAC_GROUP_ORDER_LIMIT_EXCEEDED = 'rbac_group_order_limit_exceeded';

    case RBAC_GROUP_NOT_FOUND = 'rbac_group_not_found';

    case SLACK_CHANNEL_SET_UP_SETTINGS_REFUSED = 'slack_channel_set_up_settings_refused';

    case API_KEY_SCOPE_MISSING = 'api_key_scope_missing';

    case CLAUDE_TAG_WRITES_NOT_ENABLED = 'claude_tag_writes_not_enabled';

    case COMPLIANCE_CONFIGURATION_RESTRICTED = 'compliance_configuration_restricted';

    case ORGANIZATION_LEVEL_SCOPED_API_KEY_REQUIRED = 'organization_level_scoped_api_key_required';

    case ENVIRONMENT_NOT_FOUND = 'environment_not_found';

    case SLACK_CHANNEL_SET_UP_ENVIRONMENT_NOT_FOUND = 'slack_channel_set_up_environment_not_found';

    case SLACK_CHANNEL_SET_UP_SETTINGS_CONFLICT = 'slack_channel_set_up_settings_conflict';

    case BUNDLE_LIMIT_EXCEEDED = 'bundle_limit_exceeded';

    case CMEK_NOT_RULED_OUT = 'cmek_not_ruled_out';

    case CMEK_OPERATION_UNSUPPORTED = 'cmek_operation_unsupported';

    case REMOTE_SESSIONS_NOT_ENABLED = 'remote_sessions_not_enabled';

    case BUNDLE_ATTACHMENT_NOT_SUPPORTED = 'bundle_attachment_not_supported';

    case BUNDLE_ON_CALL = 'bundle_on_call';

    case PLUGIN_LIMIT_EXCEEDED = 'plugin_limit_exceeded';

    case PLUGIN_NOT_AVAILABLE = 'plugin_not_available';

    case REPOSITORY_LIMIT_EXCEEDED = 'repository_limit_exceeded';

    case REPOSITORY_NOT_AVAILABLE = 'repository_not_available';

    case REPOSITORY_READ_ONLY = 'repository_read_only';

    case REPOSITORY_RENAMED = 'repository_renamed';

    case REPOSITORY_WRITABLE = 'repository_writable';

    case CREDENTIAL_AUTH_REQUIRED = 'credential_auth_required';

    case CREDENTIAL_HOST_NOT_ALLOWED = 'credential_host_not_allowed';

    case CREDENTIAL_HOST_RESTRICTED = 'credential_host_restricted';

    case CREDENTIAL_LIMIT_EXCEEDED = 'credential_limit_exceeded';

    case CREDENTIAL_ALREADY_EXISTS = 'credential_already_exists';

    case CREDENTIAL_HOST_IN_USE = 'credential_host_in_use';

    case CREDENTIAL_READ_ONLY = 'credential_read_only';

    case CLAUDE_TAG_CREDENTIALS_NOT_ENABLED = 'claude_tag_credentials_not_enabled';

    case DOMAIN_LIMIT_EXCEEDED = 'domain_limit_exceeded';

    case DOMAIN_ALREADY_EXISTS = 'domain_already_exists';

    case DOMAIN_READ_ONLY = 'domain_read_only';
}
