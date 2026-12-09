<?php

declare(strict_types=1);

namespace App\Repositories\Home;

interface HomeRepositoryInterface
{
    /**
     * @return list<array{
     *     name: string,
     *     slug: string,
     *     articles: list<array{
     *         category_id: int,
     *         category_name: string,
     *         category_slug: string,
     *         slug: string,
     *         title: string,
     *         description: string,
     *         image_path: string,
     *         published_at: string,
     *         views: int|numeric-string,
     *         position: int|numeric-string
     *     }>
     * }>
     */
    public function homeSections(): array;
}
