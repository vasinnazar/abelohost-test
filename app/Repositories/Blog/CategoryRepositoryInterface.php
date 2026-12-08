<?php

declare(strict_types=1);

namespace App\Repositories\Blog;

use App\Enums\ArticleSort;

interface CategoryRepositoryInterface
{
    public function findCategory(string $slug): ?array;
    public function countArticles(int $categoryId): int;
    public function categoryArticles(int $categoryId, ArticleSort $sort, int $limit, int $offset): array;
}
