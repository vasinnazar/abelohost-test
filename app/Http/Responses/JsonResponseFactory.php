<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;

final class JsonResponseFactory
{
    public function __construct(private readonly ResponseFactoryInterface $responses)
    {
    }

    public function create(mixed $data, int $status = 200): ResponseInterface
    {
        $json = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $response = $this->responses->createResponse($status)
            ->withHeader('Content-Type', 'application/json');
        $response->getBody()->write($json);

        return $response;
    }
}
