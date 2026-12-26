<?php

declare(strict_types=1);

namespace Anthropic\Beta\Compliance\Review\Cases;

/**
 * A policy category that you can report as violated. `radnuc` is radiological or nuclear weapons, `cgw` is conventional weapons, `mgw` is military-grade weapons systems, `io` is influence operations, and `frontier_llm` is use of the model to accelerate frontier AI research and development in restricted ways.
 */
enum BetaComplianceReviewViolatedPolicyCategory: string
{
    case CYBER = 'cyber';

    case BIO = 'bio';

    case CHEM = 'chem';

    case RADNUC = 'radnuc';

    case CGW = 'cgw';

    case MGW = 'mgw';

    case IO = 'io';

    case FRAUD = 'fraud';

    case VIOLENT_EXTREMISM = 'violent_extremism';

    case SURVEILLANCE = 'surveillance';

    case HUMAN_EXPLOITATION = 'human_exploitation';

    case SELF_HARM = 'self_harm';

    case ADULT_CONTENT = 'adult_content';

    case REASONING_EXTRACTION = 'reasoning_extraction';

    case FRONTIER_LLM = 'frontier_llm';

    case COMPROMISED_KEY = 'compromised_key';

    case OTHER = 'other';
}
