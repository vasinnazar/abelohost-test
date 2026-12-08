<?php

declare(strict_types=1);

namespace App\Actions\Home;

use App\Repositories\Blog\HomeRepositoryInterface;

final class IndexAction
{
    public function __construct(private readonly HomeRepositoryInterface $blog)
    {
    }

    public function execute(): array
    {
        return $this->blog->homeSections();
    }
}
