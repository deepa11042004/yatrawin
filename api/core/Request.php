<?php
declare(strict_types=1);

final class Request {
    public string $method;
    public string $path;
    public array $query;
    public array $body = [];
    public array $params = [];

    public function __construct() {
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->query = $_GET;
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $pos = strpos($uri, '/api/v1');
        $this->path = '/' . trim($pos === false ? $uri : substr($uri, $pos + 7), '/');
        $ct = $_SERVER['CONTENT_TYPE'] ?? '';
        if (in_array($this->method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            if (str_contains($ct, 'application/json')) {
                $raw = file_get_contents('php://input');
                $data = $raw === '' ? [] : json_decode($raw, true);
                if (!is_array($data)) Response::error('Invalid JSON body', 400);
                $this->body = $data;
            } else {
                $this->body = $_POST;
            }
        }
    }
    public function input(string $key, $default = null) { return $this->body[$key] ?? $this->query[$key] ?? $default; }
    public function ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }
    public function header(string $name): ?string {
        $k = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $_SERVER[$k] ?? null;
    }
}
