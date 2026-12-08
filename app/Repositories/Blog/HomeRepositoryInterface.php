<?php

declare(strict_types=1);

namespace App\Repositories\Blog;

interface HomeRepositoryInterface
{
    public function homeSections(): array;
}
