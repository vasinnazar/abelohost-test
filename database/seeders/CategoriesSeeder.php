<?php

declare(strict_types=1);

return static function (PDO $pdo): array {
    $categories = [
        'php' => ['PHP', 'Web application development in PHP.'],
        'mysql' => ['MySQL', 'Queries, indexes, and database design.'],
        'docker' => ['Docker', 'A reproducible development environment.'],
        'empty' => ['Drafts', 'A category for future articles.'],
    ];

    $insert = $pdo->prepare(
        'INSERT INTO categories (slug, name, description) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
    );

    $ids = [];
    foreach ($categories as $slug => [$name, $description]) {
        $insert->execute([$slug, $name, $description]);
        $ids[$slug] = $pdo->lastInsertId();
    }

    return $ids;
};
