<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Home\IndexAction;
use App\Http\Responses\ViewResponse;
use Psr\Http\Message\ServerRequestInterface;

final class HomeController
{
    public function __construct(private readonly IndexAction $showHome)
    {
    }

    public function __invoke(ServerRequestInterface $request): ViewResponse
    {
        return new ViewResponse('home.tpl', [
            'title' => 'Журнал',
            'sections' => $this->showHome->execute(),
        ]);
    }
}
