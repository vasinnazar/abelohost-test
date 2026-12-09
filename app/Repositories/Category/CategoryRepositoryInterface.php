<?php

declare(strict_types=1);

namespace App\Repositories\Category;

use App\Enums\ArticleSort;

interface CategoryRepositoryInterface
{
    /** @return array{id: int, slug: string, name: string, description: string}|null */
    public function findCategory(string $slug): ?array;

    public function countArticles(int $categoryId): int;

    /**
     * @return list<array{
     *     slug: string,
     *     title: string,
     *     description: string,
     *     image_path: string,
     *     published_at: string,
     *     views: int|numeric-string
     * }>
     */
    public function categoryArticles(int $categoryId, ArticleSort $sort, int $limit, int $offset): array;
}
