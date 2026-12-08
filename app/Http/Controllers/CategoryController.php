<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Category\ShowAction;
use App\Http\Requests\CategoryRequest;
use App\Http\Responses\ViewResponse;
use Psr\Http\Message\ServerRequestInterface;

final class CategoryController
{
    public function __construct(private readonly ShowAction $showCategory)
    {
    }

    public function __invoke(ServerRequestInterface $request): ViewResponse
    {
        $input = CategoryRequest::fromRequest($request);
        if ($input === null) {
            return ViewResponse::error(404, 'Страница не найдена');
        }

        $data = $this->showCategory->execute($input->slug, $input->sort, $input->page);

        return match (true) {
            $data === null => ViewResponse::error(404, 'Категория не найдена'),
            $input->page > $data['lastPage'] => ViewResponse::error(404, 'Страница не найдена'),
            default => new ViewResponse('category.tpl', $data),
        };
    }
}
