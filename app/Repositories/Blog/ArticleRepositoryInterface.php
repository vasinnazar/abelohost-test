<?php

declare(strict_types=1);

namespace App\Repositories\Blog;

interface ArticleRepositoryInterface
{
    public function findArticle(string $slug): ?array;
    public function articleCategories(int $articleId): array;
    public function relatedArticles(int $articleId): array;
    public function recordView(int $articleId): void;
}
