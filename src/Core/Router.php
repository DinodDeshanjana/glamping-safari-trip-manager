<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Minimal route dispatcher with {param} patterns and middleware.
 */
final class Router
{
    /** @var array<string, array<int, array{pattern: string, regex: string, handler: array, middleware: array}>> */
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    private function add(string $method, string $pattern, array $handler, array $middleware): void
    {
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        $this->routes[$method][] = [
            'pattern' => $pattern,
            'regex' => $regex,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $base = base_path();
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . ltrim($uri, '/');
        $uri = explode('?', $uri)[0];

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['regex'], $uri, $matches) === 1) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                foreach ($params as $key => $value) {
                    if (is_numeric($value)) {
                        $params[$key] = (int) $value;
                    }
                }

                foreach ($route['middleware'] as $middleware) {
                    if (is_array($middleware)) {
                        $callable = [$middleware[0], $middleware[1]];
                        $args = array_slice($middleware, 2);
                        call_user_func_array($callable, $args);
                    } else {
                        call_user_func($middleware);
                    }
                }

                [$class, $action] = $route['handler'];
                $controller = new $class();
                $controller->{$action}(...array_values($params));

                return;
            }
        }

        http_response_code(404);
        view('errors/404', ['pageTitle' => 'Page Not Found']);
    }
}