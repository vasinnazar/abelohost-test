<?php

declare(strict_types=1);

namespace App\Http\Routing;

use App\Http\Responses\HtmlResponseFactory;
use Closure;
use FastRoute\Dispatcher;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class RouteHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly HtmlResponseFactory $responses,
        private readonly Closure $resolveController,
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $route = $this->dispatcher->dispatch(
            $request->getMethod(),
            rawurldecode($request->getUri()->getPath()),
        );

        return match ($route[0]) {
            Dispatcher::FOUND => $this->dispatchController($route[1], $route[2], $request),
            Dispatcher::NOT_FOUND => $this->responses->error(404, 'Page not found'),
            Dispatcher::METHOD_NOT_ALLOWED => $this->responses->error(405, 'Method not allowed')
                ->withHeader('Allow', implode(', ', $route[1])),
        };
    }

    private function dispatchController(
        string $controllerClass,
        array $parameters,
        ServerRequestInterface $request,
    ): ResponseInterface {
        foreach ($parameters as $name => $value) {
            $request = $request->withAttribute($name, $value);
        }

        $handler = ($this->resolveController)($controllerClass);

        return $handler($request);
    }
}
