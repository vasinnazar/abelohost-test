<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Home\IndexAction;
use App\Http\Responses\HtmlResponseFactory;
use Psr\Http\Message\ResponseInterface;

final class HomeController
{
    public function __construct(private readonly HtmlResponseFactory $responses)
    {
    }

    public function index(IndexAction $action): ResponseInterface
    {
        return $this->responses->create('home.tpl', [
            'title' => 'Journal',
            'sections' => $action->handle(),
        ]);
    }
}
