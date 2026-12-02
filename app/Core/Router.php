<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];
    public function get(string $path, callable $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, callable $handler): void { $this->add('POST', $path, $handler); }
    public function put(string $path, callable $handler): void { $this->add('PUT', $path, $handler); }
    public function patch(string $path, callable $handler): void { $this->add('PATCH', $path, $handler); }
    public function delete(string $path, callable $handler): void { $this->add('DELETE', $path, $handler); }
    private function add(string $method, string $path, callable $handler): void
    {
        $regex = preg_replace_callback('/\{([A-Za-z_][A-Za-z0-9_]*)\}/', static fn(array $m): string => '(?P<' . $m[1] . '>[^/]+)', $path);
        $this->routes[] = [$method, '#^' . $regex . '/?$#', $handler];
    }
    public function dispatch(?Request $request = null): void
    {
        $request ??= new Request();
        foreach ($this->routes as [$method, $regex, $handler]) {
            if ($method !== $request->method() || !preg_match($regex, $request->path(), $matches)) continue;
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $handler(...array_values($params));
            return;
        }
        if (str_starts_with($request->path(), '/api/')) Response::error('Endpoint API tidak ditemukan.', 404);
        http_response_code(404);
        echo 'Halaman tidak ditemukan.';
    }
}
