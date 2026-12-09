<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Exceptions\NotFoundException;
use Psr\Http\Message\ServerRequestInterface;

final class ArticleRequest
{
    private function __construct(
        public readonly string $slug,
        public readonly bool $countView,
    ) {
    }

    public static function fromRequest(ServerRequestInterface $request): self
    {
        $slug = $request->getAttribute('slug');

        if (!is_string($slug)) {
            throw new NotFoundException('Article not found');
        }

        return new self($slug, $request->getMethod() === 'GET');
    }
}
