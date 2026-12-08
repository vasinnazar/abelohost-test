<?php

declare(strict_types=1);

namespace App\Actions\Category;

use App\Enums\ArticleSort;
use App\Repositories\Blog\CategoryRepositoryInterface;

final class ShowAction
{
    private const PAGE_SIZE = 6;

    public function __construct(private readonly CategoryRepositoryInterface $blog)
    {
    }

    public function execute(string $slug, ArticleSort $sort, int $page): ?array
    {
        $category = $this->blog->findCategory($slug);
        if ($category === null) {
            return null;
        }

        $total = $this->blog->countArticles($category['id']);
        $lastPage = max(1, (int) ceil($total / self::PAGE_SIZE));

        return [
            'title' => $category['name'],
            'category' => $category,
            'articles' => $page <= $lastPage ? $this->blog->categoryArticles(
                $category['id'],
                $sort,
                self::PAGE_SIZE,
                ($page - 1) * self::PAGE_SIZE,
            ) : [],
            'sort' => $sort->value,
            'page' => $page,
            'lastPage' => $lastPage,
        ];
    }
}
