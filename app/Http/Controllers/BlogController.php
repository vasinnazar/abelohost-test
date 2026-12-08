<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ArticleSort;
use App\Http\ViewResponse;
use App\Services\BlogService;

final class BlogController
{
    public function __construct(private readonly BlogService $blog)
    {
    }

    public function home(): ViewResponse
    {
        return new ViewResponse('home.tpl', [
            'title' => 'Журнал',
            'sections' => $this->blog->homeSections(),
        ]);
    }

    public function category(string $slug, array $query): ViewResponse
    {
        $page = filter_var(
            $query['page'] ?? 1,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]],
        );

        if ($page === false) {
            return ViewResponse::error(404, 'Страница не найдена');
        }

        $sortValue = $query['sort'] ?? null;
        $sort = is_string($sortValue) ? ArticleSort::tryFrom($sortValue) : null;
        $data = $this->blog->category($slug, $sort ?? ArticleSort::Latest, $page);

        if ($data === null) {
            return ViewResponse::error(404, 'Категория не найдена');
        }

        if ($page > $data['lastPage']) {
            return ViewResponse::error(404, 'Страница не найдена');
        }

        return new ViewResponse('category.tpl', $data);
    }

    public function article(string $slug, bool $countView): ViewResponse
    {
        $data = $this->blog->article($slug, $countView);

        return $data === null
            ? ViewResponse::error(404, 'Статья не найдена')
            : new ViewResponse('article.tpl', $data);
    }
}
