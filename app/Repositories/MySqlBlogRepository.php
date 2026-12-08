<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\ArticleSort;
use App\Repositories\Contracts\BlogRepository;

use PDO;
use PDOStatement;

final class MySqlBlogRepository implements BlogRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function homeSections(): array
    {
        $rows = $this->pdo->query(<<<'SQL'
            WITH ranked AS (
                SELECT ac.category_id, a.slug, a.title, a.description, a.image_path,
                       a.published_at, a.views,
                       ROW_NUMBER() OVER (
                           PARTITION BY ac.category_id ORDER BY a.published_at DESC, a.id DESC
                       ) AS position
                FROM article_categories ac
                JOIN articles a ON a.id = ac.article_id
            )
            SELECT c.id AS category_id, c.name AS category_name, c.slug AS category_slug, ranked.*
            FROM ranked
            JOIN categories c ON c.id = ranked.category_id
            WHERE ranked.position <= 3
            ORDER BY c.name, c.id, ranked.position
            SQL);

        $sections = [];
        foreach ($rows as $row) {
            $id = $row['category_id'];
            $sections[$id]['name'] = $row['category_name'];
            $sections[$id]['slug'] = $row['category_slug'];
            $sections[$id]['articles'][] = $row;
        }

        return array_values($sections);
    }

    public function findCategory(string $slug): ?array
    {
        return $this->query('SELECT * FROM categories WHERE slug = ?', $slug)->fetch() ?: null;
    }

    public function countArticles(int $categoryId): int
    {
        return (int) $this->query(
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

        return $this->query(<<<SQL
            SELECT a.slug, a.title, a.description, a.image_path, a.published_at, a.views
            FROM articles a
            JOIN article_categories ac ON ac.article_id = a.id
            WHERE ac.category_id = ?
            ORDER BY {$order}
            LIMIT ? OFFSET ?
            SQL, $categoryId, $limit, $offset)->fetchAll();
    }

    public function findArticle(string $slug): ?array
    {
        return $this->query('SELECT * FROM articles WHERE slug = ?', $slug)->fetch() ?: null;
    }

    public function articleCategories(int $articleId): array
    {
        return $this->query(<<<'SQL'
            SELECT c.slug, c.name
            FROM categories c
            JOIN article_categories ac ON ac.category_id = c.id
            WHERE ac.article_id = ?
            ORDER BY c.name, c.id
            SQL, $articleId)->fetchAll();
    }

    public function relatedArticles(int $articleId): array
    {
        return $this->query(<<<'SQL'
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

    public function recordView(int $articleId): void
    {
        $this->query('UPDATE articles SET views = views + 1 WHERE id = ?', $articleId);
    }

    private function query(string $sql, int|string ...$parameters): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        foreach ($parameters as $index => $value) {
            $statement->bindValue($index + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->execute();

        return $statement;
    }
}
