<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Router
{
    private $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => '/' . trim($path, '/'),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $base = rtrim((string) config('app.base_path', ''), '/');
        if ($base !== '' && strpos($path, $base) === 0) {
            $path = substr($path, strlen($base)) ?: '/';
        }
        $path = '/' . trim($path, '/');

        if ($method === 'POST' && !Csrf::verifyRequest()) {
            http_response_code(419);
            View::render('errors/419', [], 'layouts/main');
            return;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (!is_int($key)) {
                        $params[$key] = $value;
                    }
                }
                $this->invoke($route['handler'], $params);
                return;
            }
        }
        http_response_code(404);
        View::render('errors/404', [], 'layouts/main');
    }

    private function invoke(array $handler, array $params): void
    {
        if (count($handler) !== 2) {
            throw new RuntimeException('Invalid route handler');
        }
        [$class, $method] = $handler;
        if (!class_exists($class)) {
            throw new RuntimeException('Controller not found: ' . $class);
        }
        $controller = new $class();
        if (!method_exists($controller, $method)) {
            throw new RuntimeException('Action not found: ' . $class . '::' . $method);
        }
        call_user_func_array([$controller, $method], array_values($params));
    }
}
