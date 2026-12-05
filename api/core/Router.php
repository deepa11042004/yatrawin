<?php
declare(strict_types=1);

final class Router {
    private array $routes = [];
    public function add(string $method, string $pattern, callable $handler, array $middleware = []): void {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [$method, $regex, $handler, $middleware];
    }
    public function get(string $p, callable $h, array $m = []): void { $this->add('GET', $p, $h, $m); }
    public function post(string $p, callable $h, array $m = []): void { $this->add('POST', $p, $h, $m); }
    public function put(string $p, callable $h, array $m = []): void { $this->add('PUT', $p, $h, $m); }
    public function delete(string $p, callable $h, array $m = []): void { $this->add('DELETE', $p, $h, $m); }

    public function dispatch(Request $req): void {
        $methodMismatch = false;
        foreach ($this->routes as [$method, $regex, $handler, $middleware]) {
            if (!preg_match($regex, $req->path, $m)) continue;
            if ($method !== $req->method) { $methodMismatch = true; continue; }
            $req->params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            foreach ($middleware as $mw) $mw($req);
            $handler($req);
            return;
        }
        $methodMismatch ? Response::error('Method not allowed', 405) : Response::error('Endpoint not found', 404);
    }
}
