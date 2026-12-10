<?php

namespace Anthropic;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkPage;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Contracts\BasePage;
use Anthropic\Core\Conversion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;
use Anthropic\Core\Conversion\ListOf;
use Anthropic\Core\Util;
use Psr\Http\Message\ResponseInterface;

/**
 * @phpstan-import-type NormalizedRequest from \Anthropic\Core\BaseClient
 *
 * @phpstan-type TokenPageShape = array{
 *   data?: list<array<string,mixed>>|null,
 *   hasMore?: bool|null,
 *   nextPage?: string|null,
 * }
 *
 * @template TItem
 *
 * @implements BasePage<TItem>
 */
final class TokenPage implements BaseModel, BasePage
{
    /** @use SdkModel<TokenPageShape> */
    use SdkModel;

    /** @use SdkPage<TItem> */
    use SdkPage;

    /** @var list<TItem>|null $data */
    #[Optional(list: 'mixed')]
    public ?array $data;

    #[Optional('has_more')]
    public ?bool $hasMore;

    #[Optional('next_page', nullable: true)]
    public ?string $nextPage;

    /**
     * @internal
     *
     * @param NormalizedRequest $requestInfo
     */
    public function __construct(
        private string|Converter|ConverterSource $convert,
        private Client $client,
        private array $requestInfo,
        private RequestOptions $options,
        private ResponseInterface $response,
        private mixed $parsedBody,
    ) {
        $this->initialize();

        $page = Conversion::coerce(self::class, value: $this->parsedBody);
        if (!$page instanceof self) {
            return;
        }

        self::__unserialize($page->toProperties());

        // The page class is shared across list methods, so the item type arrives
        // at runtime and the items are converted separately.
        if (is_array($items = Util::dig($this->parsedBody, 'data'))) {
            /** @var list<TItem> $parsed */
            $parsed = Conversion::coerce(new ListOf($convert), value: $items);
            $this->data = $parsed;
        }
    }

    /** @return list<TItem> */
    public function getItems(): array
    {
        return $this->data ?? [];
    }

    /**
     * @internal
     *
     * @return array{NormalizedRequest, RequestOptions}|null
     */
    public function nextRequest(): ?array
    {
        if (!($this->hasMore ?? null) || !count($this->getItems())) {
            return null;
        }

        if (!($next = $this->nextPage ?? null)) {
            return null;
        }

        $nextRequest = $this->requestInfo;
        $nextRequest['query'] = array_replace(
            $nextRequest['query'],
            ['page_token' => $next],
        );

        return [$nextRequest, $this->options->withExtraQueryParams([])];
    }
}
