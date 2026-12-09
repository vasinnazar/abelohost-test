<?php

declare(strict_types=1);

use App\Http\Middleware\ErrorMiddleware;
use App\Http\Responses\HtmlResponseFactory;
use App\Http\Routing\ControllerResolver;
use App\Http\Routing\RouteHandler;
use App\View\SmartyView;
use FastRoute\ConfigureRoutes;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;

use function FastRoute\simpleDispatcher;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$factory = new Psr17Factory();
$view = new SmartyView($root . '/resources/views', '/var/cache/smarty');
$htmlResponses = new HtmlResponseFactory($factory, $view);

$controllers = new ControllerResolver($htmlResponses);

$webRoutes = require $root . '/routes/web.php';
$dispatcher = simpleDispatcher(
    static function (ConfigureRoutes $routes) use ($webRoutes): void {
        foreach ($webRoutes as [$methods, $path, $controller]) {
            $routes->addRoute($methods, $path, $controller);
        }
    },
);

return [
    new ServerRequestCreator($factory, $factory, $factory, $factory),
    new RouteHandler(
        $dispatcher,
        $htmlResponses,
        $controllers->resolve(...),
    ),
    new ErrorMiddleware($factory, $htmlResponses),
];
