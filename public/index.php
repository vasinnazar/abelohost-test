<?php

declare(strict_types=1);

[$requests, $handler, $errors] = require dirname(__DIR__) . '/bootstrap/app.php';

$request = $requests->fromGlobals();
$response = $errors->process($request, $handler)
    ->withHeader('X-Content-Type-Options', 'nosniff');

http_response_code($response->getStatusCode());

foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $index => $value) {
        header($name . ': ' . $value, $index === 0);
    }
}

if ($request->getMethod() !== 'HEAD') {
    echo $response->getBody();
}
