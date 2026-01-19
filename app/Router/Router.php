<?php

namespace App\Router;

class Router
{
    private array $routes = [];

    public function get(string $path, string $controller, string $method): void
    {
        $this->addRoute('GET', $path, $controller, $method);
    }

    public function post(string $path, string $controller, string $method): void
    {
        $this->addRoute('POST', $path, $controller, $method);
    }

    private function addRoute(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
        ];
    }

    public function dispatch(string $requestUri, string $requestMethod): void
    {
        $url = parse_url($requestUri, PHP_URL_PATH);
        $url = rtrim($url, '/') ?: '/';

        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['path']);

            if ($route['method'] === $requestMethod && preg_match($pattern, $url, $matches)) {
                array_shift($matches);
                
                $controller = new $route['controller']();
                $action = $route['action'];
                
                if (method_exists($controller, $action)) {
                    call_user_func_array([$controller, $action], $matches);
                    return;
                }
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    private function convertToRegex(string $path): string
    {
        $pattern = preg_replace('/\{(\w+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
}

