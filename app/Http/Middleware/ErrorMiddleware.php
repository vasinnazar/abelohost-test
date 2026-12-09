<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Exceptions\NotFoundException;
use App\Http\Responses\HtmlResponseFactory;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Throwable;

final class ErrorMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly ResponseFactoryInterface $responses,
        private readonly HtmlResponseFactory $htmlResponses,
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        try {
            try {
                return $handler->handle($request);
            } catch (NotFoundException $exception) {
                return $this->htmlResponses->error(404, $exception->getMessage());
            }
        } catch (Throwable $exception) {
            error_log((string) $exception);
            $response = $this->responses->createResponse(500)
                ->withHeader('Content-Type', 'text/plain; charset=UTF-8');
            $response->getBody()->write('Internal server error.');

            return $response;
        }
    }
}
