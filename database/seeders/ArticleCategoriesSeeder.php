<?php

declare(strict_types=1);

return static function (PDO $pdo, array $categoryIds, array $articleIds): void {
    $links = [
        'php-routing' => ['php'],
        'pdo' => ['php', 'mysql'],
        'smarty' => ['php'],
        'mysql-indexes' => ['mysql'],
        'docker-compose' => ['docker', 'mysql'],
        'php-errors' => ['php'],
        'pagination' => ['php', 'mysql'],
        'php-composer' => ['php', 'docker'],
        'php-mvc' => ['php'],
        'article-views' => ['php', 'mysql'],
        'docker-volumes' => ['docker'],
    ];

    $insert = $pdo->prepare(
        'INSERT INTO article_categories (category_id, article_id) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE article_id = article_categories.article_id',
    );

    foreach ($links as $article => $categories) {
        foreach ($categories as $category) {
            $insert->execute([$categoryIds[$category], $articleIds[$article]]);
        }
    }
};
