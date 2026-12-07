<?php
declare(strict_types=1);
namespace App\Http;

final class Request
{
    public function __construct(
        private readonly string $method,
        private readonly string $uri,
        private readonly array $queryParams = [],
private readonly array $bodyParams = []
) {
}

public static function fromGlobals(): self
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    $uri = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/',
        PHP_URL_PATH
    );

    return new self(
        strtoupper($method),
        $uri ?: '/',
        $_GET,
        $_POST
    );
}

public function getMethod(): string
{
    return $this->method;
}

public function getUri(): string
{
    return $this->uri;
}

public function getQueryParams(): array
{
    return $this->queryParams;
}

public function getBodyParams(): array
{
    return $this->bodyParams;
}
}