<?php

declare(strict_types=1);

use App\Http\ViewResponse;

return static function (string $path, string $method, array $query, Closure $controller): ViewResponse {
    if ($path === '/') {
        return $controller()->home();
    }

    if (preg_match('~^/(categories|articles)/([a-z0-9-]{1,100})$~D', $path, $matches) !== 1) {
        return ViewResponse::error(404, 'Страница не найдена');
    }

    [, $section, $slug] = $matches;
    return match ($section) {
        'categories' => $controller()->category($slug, $query),
        'articles' => $controller()->article($slug, $method === 'GET'),
    };
};
