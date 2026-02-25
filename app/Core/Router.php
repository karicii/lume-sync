<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $namedRoutes = [];

    public function get(string $path, array|string $handler, string $name = ''): self
    {
        return $this->addRoute('GET', $path, $handler, $name);
    }

    public function post(string $path, array|string $handler, string $name = ''): self
    {
        return $this->addRoute('POST', $path, $handler, $name);
    }

    public function put(string $path, array|string $handler, string $name = ''): self
    {
        return $this->addRoute('PUT', $path, $handler, $name);
    }

    public function patch(string $path, array|string $handler, string $name = ''): self
    {
        return $this->addRoute('PATCH', $path, $handler, $name);
    }

    public function delete(string $path, array|string $handler, string $name = ''): self
    {
        return $this->addRoute('DELETE', $path, $handler, $name);
    }

    private function addRoute(string $method, string $path, array|string $handler, string $name): self
    {
        $pattern = $this->pathToRegex($path);
        $this->routes[] = compact('method', 'path', 'pattern', 'handler');

        if ($name !== '') {
            $this->namedRoutes[$name] = $path;
        }

        return $this;
    }

    private function pathToRegex(string $path): string
    {
        $pattern = preg_replace('#:([a-zA-Z_][a-zA-Z0-9_]*)#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#u';
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = strtok($uri, '?') ?: '/';
        $uri = '/' . trim($uri, '/');
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->call($route['handler'], $params);
                return;
            }
        }

        http_response_code(404);
        $this->call([\App\Controllers\HomeController::class, 'notFound'], []);
    }

    private function call(array|string $handler, array $params): void
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            (new $class())->$method(...array_values($params));
        } elseif (is_callable($handler)) {
            $handler(...array_values($params));
        }
    }

    public function url(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            return '/';
        }

        $url = $this->namedRoutes[$name];
        foreach ($params as $key => $value) {
            $url = str_replace(':' . $key, (string)$value, $url);
        }

        return $url;
    }
}
