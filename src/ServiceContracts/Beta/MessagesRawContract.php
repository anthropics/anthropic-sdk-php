<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta;

use Anthropic\Beta\BetaMCPServerNameInvalidException;
use Anthropic\Beta\BetaOrganizationMCPServersDisabledException;
use Anthropic\Beta\Messages\BetaMessage;
use Anthropic\Beta\Messages\BetaMessageTokensCount;
use Anthropic\Beta\Messages\BetaRawContentBlockDeltaEvent;
use Anthropic\Beta\Messages\BetaRawContentBlockStartEvent;
use Anthropic\Beta\Messages\BetaRawContentBlockStopEvent;
use Anthropic\Beta\Messages\BetaRawMessageDeltaEvent;
use Anthropic\Beta\Messages\BetaRawMessageStartEvent;
use Anthropic\Beta\Messages\BetaRawMessageStopEvent;
use Anthropic\Beta\Messages\BetaResumptionRequestChangedException;
use Anthropic\Beta\Messages\BetaResumptionTokenCheckUnavailableException;
use Anthropic\Beta\Messages\BetaResumptionTokenInvalidException;
use Anthropic\Beta\Messages\BetaResumptionTokenRequiredException;
use Anthropic\Beta\Messages\BetaResumptionTokenUnusableException;
use Anthropic\Beta\Messages\MessageCountTokensParams;
use Anthropic\Beta\Messages\MessageCreateParams;
use Anthropic\ClaudeCodeKeyCreatorNotMemberException;
use Anthropic\ClaudeCodeVersionTooOldException;
use Anthropic\CMEKKeyDisabledException;
use Anthropic\CMEKKeyNetworkBlockedException;
use Anthropic\CMEKKeyUnreachableException;
use Anthropic\CMEKNotApprovedException;
use Anthropic\ContractSpendLimitReachedException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Contracts\BaseStream;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\EnforcedSpendLimitReachedException;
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
use Anthropic\OrganizationMediaURLsDisabledException;
use Anthropic\OrganizationOnHoldException;
use Anthropic\OrganizationURLFetchDisabledException;
use Anthropic\RampLimitExceededException;
use Anthropic\RequestBodyEncodingInvalidException;
use Anthropic\RequestBodyEncodingUnsupportedException;
use Anthropic\RequestBodyTooLargeAfterDecodingException;
use Anthropic\RequestJSONValuesLimitExceededException;
use Anthropic\RequestOptions;
use Anthropic\Skills\SkillReadBlockedUndecryptableException;
use Anthropic\StorageNotReadyException;
use Anthropic\UserProfiles\UserProfileBillingNotAuthorizedException;
use Anthropic\UserProfiles\UserProfileNotBillableException;
use Anthropic\UserProfiles\UserProfileRequiredException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface MessagesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|MessageCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaMessage>
     *
     * @throws AvailableToolsLimitExceededException
     * @throws ClaudeCodeKeyCreatorNotMemberException
     * @throws ClaudeCodeVersionTooOldException
     * @throws CMEKKeyDisabledException
     * @throws CMEKKeyNetworkBlockedException
     * @throws CMEKNotApprovedException
     * @throws CompactionBlockAmbiguousException
     * @throws CompactionBlockMisplacedException
     * @throws CompactionContentMismatchException
     * @throws CompactionIncompleteTurnException
     * @throws CompactionNothingToSummarizeException
     * @throws CompactionSignatureInvalidException
     * @throws CompactionTooManyToolReferencesException
     * @throws CompactionToolChangesMismatchException
     * @throws ImageDimensionsTooLargeException
     * @throws InferenceGeoRequiredException
     * @throws BetaMCPServerNameInvalidException
     * @throws MediaDownloadFailedException
     * @throws MediaProcessingFailedException
     * @throws OrganizationOnHoldException
     * @throws OrganizationURLFetchDisabledException
     * @throws RequestBodyEncodingInvalidException
     * @throws RequestBodyEncodingUnsupportedException
     * @throws RequestJSONValuesLimitExceededException
     * @throws BetaResumptionRequestChangedException
     * @throws BetaResumptionTokenInvalidException
     * @throws BetaResumptionTokenRequiredException
     * @throws BetaResumptionTokenUnusableException
     * @throws ThreadAlreadyContinuedException
     * @throws ThreadContinueInFlightException
     * @throws ThreadFingerprintMismatchException
     * @throws ThreadUnsupportedRequestException
     * @throws ToolNameConflictException
     * @throws ToolReferenceUnresolvedException
     * @throws UserProfileRequiredException
     * @throws LinkedOrganizationBillingUnavailableException
     * @throws LinkedOrganizationSpendLimitReachedException
     * @throws LinkedBillingRequiredException
     * @throws BetaOrganizationMCPServersDisabledException
     * @throws OrganizationMediaURLsDisabledException
     * @throws UserProfileBillingNotAuthorizedException
     * @throws UserProfileNotBillableException
     * @throws ThreadNotFoundException
     * @throws SkillReadBlockedUndecryptableException
     * @throws RequestBodyTooLargeAfterDecodingException
     * @throws ContractSpendLimitReachedException
     * @throws EnforcedSpendLimitReachedException
     * @throws RampLimitExceededException
     * @throws SchemaCompilationRateLimitExceededException
     * @throws CMEKKeyUnreachableException
     * @throws StorageNotReadyException
     * @throws CompactionUnavailableException
     * @throws BetaResumptionTokenCheckUnavailableException
     * @throws APIException
     */
    public function create(
        array|MessageCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|MessageCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BaseStream<BetaRawMessageStartEvent|BetaRawMessageDeltaEvent|BetaRawMessageStopEvent|BetaRawContentBlockStartEvent|BetaRawContentBlockDeltaEvent|BetaRawContentBlockStopEvent>>
     *
     * @throws AvailableToolsLimitExceededException
     * @throws ClaudeCodeKeyCreatorNotMemberException
     * @throws ClaudeCodeVersionTooOldException
     * @throws CMEKKeyDisabledException
     * @throws CMEKKeyNetworkBlockedException
     * @throws CMEKNotApprovedException
     * @throws CompactionBlockAmbiguousException
     * @throws CompactionBlockMisplacedException
     * @throws CompactionContentMismatchException
     * @throws CompactionIncompleteTurnException
     * @throws CompactionNothingToSummarizeException
     * @throws CompactionSignatureInvalidException
     * @throws CompactionTooManyToolReferencesException
     * @throws CompactionToolChangesMismatchException
     * @throws ImageDimensionsTooLargeException
     * @throws InferenceGeoRequiredException
     * @throws BetaMCPServerNameInvalidException
     * @throws MediaDownloadFailedException
     * @throws MediaProcessingFailedException
     * @throws OrganizationOnHoldException
     * @throws OrganizationURLFetchDisabledException
     * @throws RequestBodyEncodingInvalidException
     * @throws RequestBodyEncodingUnsupportedException
     * @throws RequestJSONValuesLimitExceededException
     * @throws BetaResumptionRequestChangedException
     * @throws BetaResumptionTokenInvalidException
     * @throws BetaResumptionTokenRequiredException
     * @throws BetaResumptionTokenUnusableException
     * @throws ThreadAlreadyContinuedException
     * @throws ThreadContinueInFlightException
     * @throws ThreadFingerprintMismatchException
     * @throws ThreadUnsupportedRequestException
     * @throws ToolNameConflictException
     * @throws ToolReferenceUnresolvedException
     * @throws UserProfileRequiredException
     * @throws LinkedOrganizationBillingUnavailableException
     * @throws LinkedOrganizationSpendLimitReachedException
     * @throws LinkedBillingRequiredException
     * @throws BetaOrganizationMCPServersDisabledException
     * @throws OrganizationMediaURLsDisabledException
     * @throws UserProfileBillingNotAuthorizedException
     * @throws UserProfileNotBillableException
     * @throws ThreadNotFoundException
     * @throws SkillReadBlockedUndecryptableException
     * @throws RequestBodyTooLargeAfterDecodingException
     * @throws ContractSpendLimitReachedException
     * @throws EnforcedSpendLimitReachedException
     * @throws RampLimitExceededException
     * @throws SchemaCompilationRateLimitExceededException
     * @throws CMEKKeyUnreachableException
     * @throws StorageNotReadyException
     * @throws CompactionUnavailableException
     * @throws BetaResumptionTokenCheckUnavailableException
     * @throws APIException
     */
    public function createStream(
        array|MessageCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|MessageCountTokensParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaMessageTokensCount>
     *
     * @throws AvailableToolsLimitExceededException
     * @throws ClaudeCodeKeyCreatorNotMemberException
     * @throws CompactionBlockAmbiguousException
     * @throws CompactionBlockMisplacedException
     * @throws CompactionContentMismatchException
     * @throws CompactionNothingToSummarizeException
     * @throws CompactionSignatureInvalidException
     * @throws CompactionToolChangesMismatchException
     * @throws DocumentTextLimitExceededException
     * @throws BetaMCPServerNameInvalidException
     * @throws MediaProcessingFailedException
     * @throws OrganizationOnHoldException
     * @throws OrganizationURLFetchDisabledException
     * @throws RequestBodyEncodingInvalidException
     * @throws RequestBodyEncodingUnsupportedException
     * @throws RequestJSONValuesLimitExceededException
     * @throws BetaResumptionRequestChangedException
     * @throws BetaResumptionTokenInvalidException
     * @throws BetaResumptionTokenRequiredException
     * @throws BetaResumptionTokenUnusableException
     * @throws ToolNameConflictException
     * @throws ToolReferenceUnresolvedException
     * @throws BetaOrganizationMCPServersDisabledException
     * @throws OrganizationMediaURLsDisabledException
     * @throws RequestBodyTooLargeAfterDecodingException
     * @throws EnforcedSpendLimitReachedException
     * @throws CompactionUnavailableException
     * @throws BetaResumptionTokenCheckUnavailableException
     * @throws APIException
     */
    public function countTokens(
        array|MessageCountTokensParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
