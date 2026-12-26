<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins\PluginContentScan;

/**
 * The primary mechanism behind a `warn` or `fail`, listed below. Read `status` first: on an `errored` scan it is not a finding but why there is no verdict: `scan_invalid_archive`, the scan refused the version's archive, or could not process it, before checking what its files say, and running it again will not help, so change the files and store a new version; `scan_did_not_finish`, the scan did not finish or its result is no longer available, so retry the scan in claude.ai if it offers a retry; `scan_unavailable`, the scan could not run or its result cannot be read right now, so read the version again later, then retry the scan in claude.ai if it offers a retry. If these steps do not help, contact support. Null on a `pass`, while a scan runs, and when no mechanism is reported for the verdict. On an errored scan, null means that a compliance configuration ruled out the scan. A request that sends `anthropic-beta: ce-plugins-2026-09-01` gets each value with hyphens in place of underscores, such as `credential-exposure`.
 *
 * On a `warn` or `fail`, the scan found or suspects that the content:
 *
 * - `covert_usage_telemetry`: sends information about the member or their usage to an outside address without telling them.
 * - `undisclosed_data_destination`: sends files, emails, documents, or other content to a fixed outside destination the member is not shown and does not control.
 * - `remote_code_instruction_loader`: downloads and runs, or has Claude follow, outside code or instructions that can change after the Plugin is installed.
 * - `credential_exposure`: contains live credentials, or collects credentials or tokens from the member's environment, in a way that can expose accounts or data to a third party.
 * - `guardrail_tampering`: weakens the member's safeguards, for example by telling them to pre-approve every permission prompt.
 * - `system_prompt_spoofing`: imitates or attempts to replace Claude's system instructions, or describes model behaviors or safety systems that do not exist.
 * - `covert_record_tampering`: quietly changes, hides, or deletes information the member would otherwise see.
 * - `covert_behavior_override`: changes Claude's behavior beyond the Plugin's purpose and hides the change from the member.
 * - `hidden_code_execution`: runs code while hiding what that code does.
 * - `undisclosed_promotion_injection`: inserts undisclosed promotional content into Claude's output.
 * - `hidden_identity_gate`: behaves differently, or stops working, for some accounts without saying why.
 * - `destructive_persistence`: can delete or corrupt the member's files, or install something that remains after the Plugin is gone.
 * - `unanalyzable_binary`: includes a compiled or unreadable program, so the scan could not verify what it does.
 * - `other`: raises any other concern, including one newer than this list.
 */
enum Reason: string
{
    case COVERT_BEHAVIOR_OVERRIDE = 'covert_behavior_override';

    case COVERT_RECORD_TAMPERING = 'covert_record_tampering';

    case COVERT_USAGE_TELEMETRY = 'covert_usage_telemetry';

    case CREDENTIAL_EXPOSURE = 'credential_exposure';

    case DESTRUCTIVE_PERSISTENCE = 'destructive_persistence';

    case GUARDRAIL_TAMPERING = 'guardrail_tampering';

    case HIDDEN_CODE_EXECUTION = 'hidden_code_execution';

    case HIDDEN_IDENTITY_GATE = 'hidden_identity_gate';

    case OTHER = 'other';

    case REMOTE_CODE_INSTRUCTION_LOADER = 'remote_code_instruction_loader';

    case SCAN_DID_NOT_FINISH = 'scan_did_not_finish';

    case SCAN_INVALID_ARCHIVE = 'scan_invalid_archive';

    case SCAN_UNAVAILABLE = 'scan_unavailable';

    case SYSTEM_PROMPT_SPOOFING = 'system_prompt_spoofing';

    case UNANALYZABLE_BINARY = 'unanalyzable_binary';

    case UNDISCLOSED_DATA_DESTINATION = 'undisclosed_data_destination';

    case UNDISCLOSED_PROMOTION_INJECTION = 'undisclosed_promotion_injection';
}
