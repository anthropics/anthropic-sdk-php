<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization\Plugins;

use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\Plugins\Shares\PluginShare;
use Anthropic\Organization\Plugins\Shares\ShareListParams;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface SharesRawContract
{
    /**
     * @api
     *
     * @param string $pluginID ID of the Plugin (prefixed `plugin_`).
     * @param array<string,mixed>|ShareListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<PluginShare>>
     *
     * @throws APIException
     */
    public function list(
        string $pluginID,
        array|ShareListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
