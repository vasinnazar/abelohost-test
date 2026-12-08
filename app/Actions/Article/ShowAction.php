<?php

declare(strict_types=1);

namespace App\Actions\Article;

use App\Repositories\Blog\ArticleRepositoryInterface;

final class ShowAction
{
    public function __construct(private readonly ArticleRepositoryInterface $blog)
    {
    }

    public function execute(string $slug, bool $countView): ?array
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
