<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Article\ShowAction;
use App\Http\Responses\ViewResponse;
use Psr\Http\Message\ServerRequestInterface;

final class ArticleController
{
    public function __construct(private readonly ShowAction $showArticle)
    {
    }

    public function __invoke(ServerRequestInterface $request): ViewResponse
    {
        $data = $this->showArticle->execute(
            $request->getAttribute('slug'),
            $request->getMethod() === 'GET',
        );

        return $data === null
            ? ViewResponse::error(404, 'Статья не найдена')
            : new ViewResponse('article.tpl', $data);
    }
}
