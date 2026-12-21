<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\BetaStopDetails;

enum Type: string
{
    case REFUSAL = 'refusal';

    case PAUSE_TURN = 'pause_turn';

    case MAX_TOKENS = 'max_tokens';

    case SERVER_TIMEOUT = 'server_timeout';

    case END_TURN = 'end_turn';

    case TOOL_USE = 'tool_use';

    case STOP_SEQUENCE = 'stop_sequence';

    case COMPACTION = 'compaction';

    case MODEL_CONTEXT_WINDOW_EXCEEDED = 'model_context_window_exceeded';

    case SCHEMA_ENFORCEMENT_FAILED = 'schema_enforcement_failed';
}
