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

    public function create(string $template, array $data = [], int $status = 200): ResponseInterface
    {
        $response = $this->responses->createResponse($status)
            ->withHeader('Content-Type', 'text/html; charset=UTF-8');
        $response->getBody()->write($this->view->render($template, $data));

        return $response;
    }

    public function error(int $status, string $title): ResponseInterface
    {
        return $this->create('error.tpl', ['title' => $title], $status);
    }
}
