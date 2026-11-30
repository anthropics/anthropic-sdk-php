<?php

declare(strict_types=1);

namespace Anthropic\Beta\Compliance\Review\Cases;

/**
 * Anthropic's label for why messages were flagged. `radnuc` is radiological or nuclear weapons, `cgw` is conventional weapons, `mgw` is military-grade weapons systems, `io` is influence operations, and `frontier_llm` is use of the model to accelerate frontier AI research and development in restricted ways. `benign` means reviewed and found within acceptable use, and `undetermined` means that the reviewed records do not support a category judgment. New values can appear, so accept a value that you don't know.
 */
enum BetaComplianceReviewPolicyCategory: string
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

    case BENIGN = 'benign';

    case OTHER = 'other';

    case UNDETERMINED = 'undetermined';
}
