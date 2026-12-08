<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Enums\ArticleSort;

interface BlogRepository
{
    public function homeSections(): array;
    public function findCategory(string $slug): ?array;
    public function countArticles(int $categoryId): int;
    public function categoryArticles(int $categoryId, ArticleSort $sort, int $limit, int $offset): array;
    public function findArticle(string $slug): ?array;
    public function articleCategories(int $articleId): array;
    public function relatedArticles(int $articleId): array;
    public function recordView(int $articleId): void;
}
