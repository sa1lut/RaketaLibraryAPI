<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    private $authGuard;

    public function setAuthGuard(callable $guard): void
    {
        $this->authGuard = $guard;
    }

    public function get(string $path, array $handler, bool $auth = false): void
    {
        $this->addRoute('GET', $path, $handler, $auth);
    }

    public function post(string $path, array $handler, bool $auth = false): void
    {
        $this->addRoute('POST', $path, $handler, $auth);
    }

    public function put(string $path, array $handler, bool $auth = false): void
    {
        $this->addRoute('PUT', $path, $handler, $auth);
    }

    public function patch(string $path, array $handler, bool $auth = false): void
    {
        $this->addRoute('PATCH', $path, $handler, $auth);
    }

    public function delete(string $path, array $handler, bool $auth = false): void
    {
        $this->addRoute('DELETE', $path, $handler, $auth);
    }

    private function addRoute(string $method, string $path, array $handler, bool $auth): void
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler,
            'auth' => $auth,
        ];
    }

    public function dispatch(): void
    {
        $request = Request::fromGlobals();
        $method = $request->getMethod();
        $path = $request->getPath();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $path, $matches) !== 1) {
                continue;
            }

            if ($route['auth']) {
                if (!is_callable($this->authGuard)) {
                    throw new HttpException(500, 'Auth guard not configured');
                }

                $user = call_user_func($this->authGuard, $request);
                $request->setUser($user);
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            [$class, $method] = $route['handler'];
            $controller = new $class();
            $controller->$method($request, $params);
            return;
        }

        Response::json(['error' => 'Not found'], 404);
    }
}
