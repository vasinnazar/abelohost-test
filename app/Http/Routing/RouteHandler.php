<?php

declare(strict_types=1);

namespace App\Http\Routing;

use App\Http\Responses\HtmlResponseFactory;
use App\Http\Responses\ViewResponse;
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
        private readonly Closure $resolveAction,
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $route = $this->dispatcher->dispatch(
            $request->getMethod(),
            rawurldecode($request->getUri()->getPath()),
        );

        return match ($route[0]) {
            Dispatcher::FOUND => $this->dispatchAction($route[1], $route[2], $request),
            Dispatcher::NOT_FOUND => $this->responses->create(
                ViewResponse::error(404, 'Страница не найдена'),
            ),
            Dispatcher::METHOD_NOT_ALLOWED => $this->responses->create(
                ViewResponse::error(405, 'Метод не поддерживается'),
            )->withHeader('Allow', implode(', ', $route[1])),
        };
    }

    private function dispatchAction(
        string $action,
        array $parameters,
        ServerRequestInterface $request,
    ): ResponseInterface {
        foreach ($parameters as $name => $value) {
            $request = $request->withAttribute($name, $value);
        }

        $handler = ($this->resolveAction)($action);

        return $this->responses->create($handler($request));
    }
}
