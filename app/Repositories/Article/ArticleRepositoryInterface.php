<?php

declare(strict_types=1);

namespace App\Repositories\Article;

interface ArticleRepositoryInterface
{
    /**
     * @return array{
     *     id: int,
     *     slug: string,
     *     title: string,
     *     description: string,
     *     body: string,
     *     image_path: string,
     *     published_at: string,
     *     views: int|numeric-string
     * }|null
     */
    public function findArticle(string $slug): ?array;

    /** @return list<array{slug: string, name: string}> */
    public function articleCategories(int $articleId): array;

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
    public function relatedArticles(int $articleId): array;

    /**
     * Increments the view count and returns the current value, or null if the article is missing.
     *
     * @return int|numeric-string|null
     */
    public function recordView(int $articleId): int|string|null;
}
