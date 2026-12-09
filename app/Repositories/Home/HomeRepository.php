<?php

declare(strict_types=1);

namespace App\Repositories\Home;

use PDO;

final class HomeRepository implements HomeRepositoryInterface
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
}
