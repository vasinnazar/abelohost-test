<?php

declare(strict_types=1);

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;

$read = ['GET', 'HEAD'];
$slug = '{slug:[a-z0-9-]{1,100}}';

return [
    [$read, '/', HomeController::class],
    [$read, '/categories/' . $slug, CategoryController::class],
    [$read, '/articles/' . $slug, ArticleController::class],
];
