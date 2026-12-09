<?php

declare(strict_types=1);

namespace App\Actions\Article;

use App\Exceptions\NotFoundException;
use App\Repositories\Article\ArticleRepositoryInterface;

final class ShowAction
{
    public function __construct(private readonly ArticleRepositoryInterface $articleRepository)
    {
    }

    public function handle(string $slug, bool $countView): array
    {
        $article = $this->articleRepository->findArticle($slug);
        if ($article === null) {
            throw new NotFoundException('Article not found');
        }

        $id = $article['id'];
        $article['date'] = substr($article['published_at'], 0, 10);
        $data = [
            'title' => $article['title'],
            'article' => $article,
            'categories' => $this->articleRepository->articleCategories($id),
            'related' => $this->articleRepository->relatedArticles($id),
        ];

        if ($countView) {
            $data['article']['views'] = $this->articleRepository->recordView($id) ?? $article['views'];
        }

        return $data;
    }
}
