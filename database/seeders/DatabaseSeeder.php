<?php

declare(strict_types=1);

use App\Providers\DatabaseProvider;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$seedCategories = require __DIR__ . '/CategoriesSeeder.php';
$seedArticles = require __DIR__ . '/ArticlesSeeder.php';
$seedLinks = require __DIR__ . '/ArticleCategoriesSeeder.php';

$pdo = DatabaseProvider::connect();
$pdo->beginTransaction();

try {
    $categoryIds = $seedCategories($pdo);
    $articleIds = $seedArticles($pdo);
    $seedLinks($pdo, $categoryIds, $articleIds);

    $pdo->commit();
    echo "Sample data is ready.\n";
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}
