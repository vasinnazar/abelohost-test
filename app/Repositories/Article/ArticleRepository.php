<?php

declare(strict_types=1);

namespace App\Repositories\Article;

use App\Repositories\PdoQuery;

final class ArticleRepository implements ArticleRepositoryInterface
{
    public function __construct(private readonly PdoQuery $queries)
    {
    }

    public function findArticle(string $slug): ?array
    {
        return $this->queries->execute('SELECT * FROM articles WHERE slug = ?', $slug)->fetch() ?: null;
    }

    public function articleCategories(int $articleId): array
    {
        return $this->queries->execute(<<<'SQL'
            SELECT c.slug, c.name
            FROM categories c
            JOIN article_categories ac ON ac.category_id = c.id
            WHERE ac.article_id = ?
            ORDER BY c.name, c.id
            SQL, $articleId)->fetchAll();
    }

    public function relatedArticles(int $articleId): array
    {
        return $this->queries->execute(<<<'SQL'
            SELECT a.slug, a.title, a.description, a.image_path, a.published_at, a.views
            FROM article_categories source
            JOIN article_categories candidate ON candidate.category_id = source.category_id
            JOIN articles a ON a.id = candidate.article_id
            WHERE source.article_id = ? AND candidate.article_id <> ?
            GROUP BY a.id
            ORDER BY COUNT(*) DESC, a.published_at DESC, a.id DESC
            LIMIT 3
            SQL, $articleId, $articleId)->fetchAll();
    }

    public function recordView(int $articleId): int|string|null
    {
        $this->queries->execute('UPDATE articles SET views = views + 1 WHERE id = ?', $articleId);
        $views = $this->queries->execute('SELECT views FROM articles WHERE id = ?', $articleId)->fetchColumn();

        return $views === false ? null : $views;
    }
}
