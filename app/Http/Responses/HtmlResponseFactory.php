<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\View\SmartyView;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;

final class HtmlResponseFactory
{
    public function __construct(
        private readonly ResponseFactoryInterface $responses,
        private readonly SmartyView $view,
    ) {
    }

    public function create(ViewResponse $result): ResponseInterface
    {
        $response = $this->responses->createResponse($result->status)
            ->withHeader('Content-Type', 'text/html; charset=UTF-8');
        $response->getBody()->write($this->view->render($result->template, $result->data));

        return $response;
    }
}
