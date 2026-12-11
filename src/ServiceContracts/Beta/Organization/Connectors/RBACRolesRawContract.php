<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\Connectors;

use Anthropic\Beta\Organization\Connectors\RBACRoles\BetaConnectorRBACRole;
use Anthropic\Beta\Organization\Connectors\RBACRoles\RBACRoleListParams;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface RBACRolesRawContract
{
    /**
     * @api
     *
     * @param string $connectorID Path param: ID of the Connector (prefixed `mcpsrv_`).
     * @param array<string,mixed>|RBACRoleListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaConnectorRBACRole>>
     *
     * @throws APIException
     */
    public function list(
        string $connectorID,
        array|RBACRoleListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
