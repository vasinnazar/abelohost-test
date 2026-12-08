<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ArticleSort;
use App\Repositories\Contracts\BlogRepository;

final class BlogService
{
    private const PAGE_SIZE = 6;

    public function __construct(private readonly BlogRepository $blog)
    {
    }

    public function homeSections(): array
    {
        return $this->blog->homeSections();
    }

    public function category(string $slug, ArticleSort $sort, int $page): ?array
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

    public function article(string $slug, bool $countView): ?array
    {
        $article = $this->blog->findArticle($slug);
        if ($article === null) {
            return null;
        }

        $id = $article['id'];
        $article['date'] = substr($article['published_at'], 0, 10);
        $data = [
            'title' => $article['title'],
            'article' => $article,
            'categories' => $this->blog->articleCategories($id),
            'related' => $this->blog->relatedArticles($id),
        ];

        if ($countView) {
            $this->blog->recordView($id);
            $data['article']['views'] = $this->blog->findArticle($slug)['views'] ?? $article['views'];
        }

        return $data;
    }
}
