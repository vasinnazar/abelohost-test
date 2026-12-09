<?php

declare(strict_types=1);

namespace App\Repositories\Category;

use App\Enums\ArticleSort;
use App\Repositories\PdoQuery;

final class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private readonly PdoQuery $queries)
    {
    }

    public function findCategory(string $slug): ?array
    {
        return $this->queries->execute('SELECT * FROM categories WHERE slug = ?', $slug)->fetch() ?: null;
    }

    public function countArticles(int $categoryId): int
    {
        return (int) $this->queries->execute(
            'SELECT COUNT(*) FROM article_categories WHERE category_id = ?',
            $categoryId,
        )->fetchColumn();
    }

    public function categoryArticles(int $categoryId, ArticleSort $sort, int $limit, int $offset): array
    {
        $order = match ($sort) {
            ArticleSort::Latest => 'a.published_at DESC, a.id DESC',
            ArticleSort::Popular => 'a.views DESC, a.published_at DESC, a.id DESC',
        };

        return $this->queries->execute(<<<SQL
            SELECT a.slug, a.title, a.description, a.image_path, a.published_at, a.views
            FROM articles a
            JOIN article_categories ac ON ac.article_id = a.id
            WHERE ac.category_id = ?
            ORDER BY {$order}
            LIMIT ? OFFSET ?
            SQL, $categoryId, $limit, $offset)->fetchAll();
    }
}
