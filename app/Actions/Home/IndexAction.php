<?php

declare(strict_types=1);

namespace App\Actions\Home;

use App\Repositories\Home\HomeRepositoryInterface;

final class IndexAction
{
    public function __construct(private readonly HomeRepositoryInterface $homeRepository)
    {
    }

    public function handle(): array
    {
        return $this->homeRepository->homeSections();
    }
}
