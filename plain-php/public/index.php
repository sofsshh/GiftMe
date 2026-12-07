<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Http\Request;
use App\Http\Response;
use App\Controller\QuoteController;
use App\Service\QuoteCalculator;

$request = Request::fromGlobals();

$calculator = new QuoteCalculator();
$controller = new QuoteController($calculator);

$path = $request->getUri();
$method = $request->getMethod();

try {
    if ($method === 'GET' && $path === '/') {
        $response = new Response(
            'Welcome to GiftMe!',
            200,
            ['Content-Type' => 'text/plain; charset=utf-8']
        );

    } elseif ($method === 'GET' && $path === '/health') {
        $response = new Response(
            json_encode([
                'status' => 'ok',
                'php' => PHP_VERSION,
                'timestamp' => (new DateTimeImmutable())->format(DATE_ATOM),
            ], JSON_THROW_ON_ERROR),
            200,
            ['Content-Type' => 'application/json; charset=utf-8']
        );

    } elseif ($method === 'GET' && $path === '/about') {
        $response = new Response(
            'GiftMe is a gift calculation application.',
            200,
            ['Content-Type' => 'text/plain; charset=utf-8']
        );

    } elseif ($method === 'GET' && $path === '/quote') {
        $params = $request->getQueryParams();

        $price = (int) ($params['price'] ?? 0);
        $quantity = (int) ($params['qty'] ?? 1);
        $discount = (int) ($params['discount'] ?? 0);

        $result = $controller->calculate(
            $price,
            $quantity,
            $discount
        );

        ob_start();
        require __DIR__ . '/../src/View/quote.php';
        $html = ob_get_clean();

        $response = new Response(
            $html,
            200,
            ['Content-Type' => 'text/html; charset=utf-8']
        );

    } else {
        $response = new Response(
            '404 Not Found',
            404,
            ['Content-Type' => 'text/plain; charset=utf-8']
        );
    }

} catch (InvalidArgumentException $exception) {
    $response = new Response(
        '400 Bad Request: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8'),
        400,
        ['Content-Type' => 'text/plain; charset=utf-8']
    );

} catch (Throwable $exception) {
    $response = new Response(
        '500 Internal Server Error',
        500,
        ['Content-Type' => 'text/plain; charset=utf-8']
    );
}

$response->send();