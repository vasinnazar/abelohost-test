<?php

declare(strict_types=1);

use App\Actions\Article\ShowAction as ArticleShowAction;
use App\Actions\Category\ShowAction as CategoryShowAction;
use App\Actions\Home\IndexAction;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\ErrorMiddleware;
use App\Http\Responses\HtmlResponseFactory;
use App\Http\Routing\RouteHandler;
use App\Providers\DatabaseProvider;
use App\Repositories\Blog\ArticleRepository;
use App\Repositories\Blog\CategoryRepository;
use App\Repositories\Blog\HomeRepository;
use App\Repositories\PdoQuery;
use App\View\SmartyView;
use FastRoute\ConfigureRoutes;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;

use function FastRoute\simpleDispatcher;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$resolveAction = static function (string $controller): callable {
    $pdo = DatabaseProvider::connect();

    return match ($controller) {
        HomeController::class => new HomeController(new IndexAction(new HomeRepository($pdo))),
        CategoryController::class => new CategoryController(
            new CategoryShowAction(new CategoryRepository(new PdoQuery($pdo))),
        ),
        ArticleController::class => new ArticleController(
            new ArticleShowAction(new ArticleRepository(new PdoQuery($pdo))),
        ),
    };
};

$webRoutes = require $root . '/routes/web.php';
$dispatcher = simpleDispatcher(
    static function (ConfigureRoutes $routes) use ($webRoutes): void {
        foreach ($webRoutes as [$methods, $path, $controller]) {
            $routes->addRoute($methods, $path, $controller);
        }
    },
);

$factory = new Psr17Factory();
$view = new SmartyView($root . '/resources/views', '/var/cache/smarty');

return [
    new ServerRequestCreator($factory, $factory, $factory, $factory),
    new RouteHandler(
        $dispatcher,
        new HtmlResponseFactory($factory, $view),
        $resolveAction,
    ),
    new ErrorMiddleware($factory),
];
