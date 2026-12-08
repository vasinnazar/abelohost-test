<?php

declare(strict_types=1);

namespace App\Http\Responses;

final class ViewResponse
{
    public function __construct(
        public readonly string $template,
        public readonly array $data,
        public readonly int $status = 200,
    ) {
    }

    public static function error(int $status, string $title): self
    {
        return new self('error.tpl', ['title' => $title], $status);
    }
}
