<?php

declare(strict_types=1);

use App\Http\ViewResponse;
use App\View\SmartyView;

$root = dirname(__DIR__);
$controller = require $root . '/bootstrap/app.php';
$dispatch = require $root . '/routes/web.php';

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

$method = $_SERVER['REQUEST_METHOD'];
$path = explode('?', $_SERVER['REQUEST_URI'], 2)[0];

try {
    if (in_array($method, ['GET', 'HEAD'], true)) {
        $response = $dispatch($path, $method, $_GET, $controller);
    } else {
        header('Allow: GET, HEAD');
        $response = ViewResponse::error(405, 'Метод не поддерживается');
    }

    $view = new SmartyView($root . '/resources/views', '/var/cache/smarty');
    $html = $view->render($response->template, $response->data);
    http_response_code($response->status);

    if ($method !== 'HEAD') {
        echo $html;
    }
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(500);
    if ($method !== 'HEAD') {
        echo 'Внутренняя ошибка сервера.';
    }
}
