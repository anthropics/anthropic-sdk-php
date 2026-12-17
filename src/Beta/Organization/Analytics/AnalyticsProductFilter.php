<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Analytics;

/**
 * Publicly documented product surfaces. `claude-tag` is Claude Tag, the Claude product in Slack. `chat_cowork_unified` is Chat and Cowork unified, Cowork's features inside claude.ai chat: chat and Cowork usage by a member who has it turned on is reported under this value instead of `chat` or `cowork`. It is accepted as a filter only where Chat and Cowork unified is available. `claude_meetings` is work that Claude Meetings runs for the organization rather than for a user account. Some of that work is reported under `claude_code` instead, including work from before the organization's reports began to show `claude_meetings`. Other Claude Meetings usage, such as Claude using a member's connectors in a meeting, is reported as a member's own usage and not under `claude_meetings`. `science` is Claude Science. Use of the Claude Science plugin in chat and Cowork can be reported under `chat`, `cowork`, or `chat_cowork_unified` instead.
 */
enum AnalyticsProductFilter: string
{
    case CHAT = 'chat';

    case CHAT_COWORK_UNIFIED = 'chat_cowork_unified';

    case CLAUDE_TAG = 'claude-tag';

    case CLAUDE_CODE = 'claude_code';

    case CLAUDE_DESIGN = 'claude_design';

    case CLAUDE_IN_CHROME = 'claude_in_chrome';

    case CLAUDE_MEETINGS = 'claude_meetings';

    case COWORK = 'cowork';

    case OFFICE_AGENT = 'office_agent';

    case SCIENCE = 'science';
}
