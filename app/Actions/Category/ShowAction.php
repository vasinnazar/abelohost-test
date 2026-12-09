<?php

declare(strict_types=1);

namespace App\Actions\Category;

use App\Enums\ArticleSort;
use App\Exceptions\NotFoundException;
use App\Repositories\Category\CategoryRepositoryInterface;

final class ShowAction
{
    private const PAGE_SIZE = 6;

    public function __construct(private readonly CategoryRepositoryInterface $categoryRepository)
    {
    }

    public function handle(string $slug, ArticleSort $sort, int $page): array
    {
        $category = $this->categoryRepository->findCategory($slug);
        if ($category === null) {
            throw new NotFoundException('Category not found');
        }

        $total = $this->categoryRepository->countArticles($category['id']);
        $lastPage = max(1, (int) ceil($total / self::PAGE_SIZE));

        if ($page > $lastPage) {
            throw new NotFoundException('Page not found');
        }

        return [
            'title' => $category['name'],
            'category' => $category,
            'articles' => $this->categoryRepository->categoryArticles(
                $category['id'],
                $sort,
                self::PAGE_SIZE,
                ($page - 1) * self::PAGE_SIZE,
            ),
            'sort' => $sort->value,
            'page' => $page,
            'lastPage' => $lastPage,
        ];
    }
}
