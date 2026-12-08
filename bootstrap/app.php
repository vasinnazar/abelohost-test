<?php

declare(strict_types=1);

use App\Http\Controllers\BlogController;
use App\Providers\Database;
use App\Repositories\MySqlBlogRepository;
use App\Services\BlogService;

require dirname(__DIR__) . '/vendor/autoload.php';

return static function (): BlogController {
    $repository = new MySqlBlogRepository(Database::connect());

    return new BlogController(new BlogService($repository));
};
