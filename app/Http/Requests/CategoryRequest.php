<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ArticleSort;
use App\Exceptions\NotFoundException;
use Psr\Http\Message\ServerRequestInterface;

final class CategoryRequest
{
    private function __construct(
        public readonly string $slug,
        public readonly ArticleSort $sort,
        public readonly int $page,
    ) {
    }

    public static function fromRequest(ServerRequestInterface $request): self
    {
        $slug = $request->getAttribute('slug');
        $query = $request->getQueryParams();
        $page = filter_var(
            $query['page'] ?? 1,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]],
        );

        if (!is_string($slug) || $page === false) {
            throw new NotFoundException('Page not found');
        }

        $sortValue = $query['sort'] ?? null;
        $sort = is_string($sortValue) ? ArticleSort::tryFrom($sortValue) : null;

        return new self($slug, $sort ?? ArticleSort::Latest, $page);
    }
}
