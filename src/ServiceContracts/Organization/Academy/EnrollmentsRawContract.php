<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization\Academy;

use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\Academy\Enrollments\AcademyEnrollment;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface EnrollmentsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|EnrollmentListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<AcademyEnrollment>>
     *
     * @throws APIException
     */
    public function list(
        array|EnrollmentListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
