<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Category\ShowAction;
use App\Http\Requests\CategoryRequest;
use App\Http\Responses\HtmlResponseFactory;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class CategoryController
{
    public function __construct(private readonly HtmlResponseFactory $responses)
    {
    }

    public function show(ServerRequestInterface $request, ShowAction $action): ResponseInterface
    {
        $input = CategoryRequest::fromRequest($request);
        $data = $action->handle($input->slug, $input->sort, $input->page);

        return $this->responses->create('category.tpl', $data);
    }
}
