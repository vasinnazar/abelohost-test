<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Article\ShowAction;
use App\Http\Requests\ArticleRequest;
use App\Http\Responses\HtmlResponseFactory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class ArticleController
{
    public function __construct(private readonly HtmlResponseFactory $responses)
    {
    }

    public function show(ServerRequestInterface $request, ShowAction $action): ResponseInterface
    {
        $input = ArticleRequest::fromRequest($request);
        $data = $action->handle($input->slug, $input->countView);

        return $this->responses->create('article.tpl', $data);
    }
}
