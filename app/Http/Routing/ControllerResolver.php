<?php

declare(strict_types=1);

namespace App\Http\Routing;

use App\Actions\Article\ShowAction as ArticleShowAction;
use App\Actions\Category\ShowAction as CategoryShowAction;
use App\Actions\Home\IndexAction;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Responses\HtmlResponseFactory;
use App\Providers\DatabaseProvider;
use App\Repositories\Article\ArticleRepository;
use App\Repositories\Category\CategoryRepository;
use App\Repositories\Home\HomeRepository;
use App\Repositories\PdoQuery;
use PDO;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class ControllerResolver
{
    public function __construct(private readonly HtmlResponseFactory $responses)
    {
    }

    public function resolve(string $controllerClass): callable
    {
        $pdo = DatabaseProvider::connect();

        return match ($controllerClass) {
            HomeController::class => $this->home($pdo),
            CategoryController::class => $this->category($pdo),
            ArticleController::class => $this->article($pdo),
        };
    }

    private function home(PDO $pdo): callable
    {
        $repository = new HomeRepository($pdo);
        $action = new IndexAction($repository);
        $controller = new HomeController($this->responses);

        return static fn (): ResponseInterface => $controller->index($action);
    }

    private function category(PDO $pdo): callable
    {
        $repository = new CategoryRepository(new PdoQuery($pdo));
        $action = new CategoryShowAction($repository);
        $controller = new CategoryController($this->responses);

        return static fn (ServerRequestInterface $request): ResponseInterface => $controller->show($request, $action);
    }

    private function article(PDO $pdo): callable
    {
        $repository = new ArticleRepository(new PdoQuery($pdo));
        $action = new ArticleShowAction($repository);
        $controller = new ArticleController($this->responses);

        return static fn (ServerRequestInterface $request): ResponseInterface => $controller->show($request, $action);
    }
}
