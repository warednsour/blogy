<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private string $basePath = '';

    public function __construct(array $routes = [])
    {
        $this->routes = $routes;
        $this->basePath = $this->getBasePath();
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = $this->normalizeUri($uri);
        $routeKey = "$method $uri";

        // Try exact match first
        if (isset($this->routes[$routeKey])) {
            $this->callRoute($this->routes[$routeKey], []);
            return;
        }

        // Try pattern matching
        foreach ($this->routes as $pattern => $handler) {
            [$patternMethod, $patternUri] = explode(' ', $pattern, 2);
            
            if ($patternMethod !== $method) {
                continue;
            }

            $params = $this->matchRoute($patternUri, $uri);
            if ($params !== null) {
                $this->callRoute($handler, $params);
                return;
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "404 - Page not found";
    }

    private function matchRoute(string $pattern, string $uri): ?array
    {
        // Convert :param to regex pattern
        $pattern = preg_replace('/:([\w]+)/', '(?P<$1>[^/]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            // Remove numeric keys, keep only named groups
            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }
            return $params;
        }

        return null;
    }

    private function callRoute(string $handler, array $params): void
    {
        if (strpos($handler, '@') === false) {
            throw new \Exception("Invalid route handler format. Expected 'Controller@method'");
        }

        [$controllerName, $method] = explode('@', $handler);
        $controllerClass = "App\\Controllers\\{$controllerName}";

        if (!class_exists($controllerClass)) {
            throw new \Exception("Controller {$controllerClass} not found");
        }

        $controller = new $controllerClass();
        
        if (!method_exists($controller, $method)) {
            throw new \Exception("Method {$method} not found in {$controllerClass}");
        }

        // Convert associative params to positional array
        call_user_func_array([$controller, $method], array_values($params));
    }

    private function normalizeUri(string $uri): string
    {
        // Remove query string
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Remove base path if exists
        if ($this->basePath && strpos($uri, $this->basePath) === 0) {
            $uri = substr($uri, strlen($this->basePath));
        }
        
        // Ensure leading slash
        $uri = '/' . trim($uri, '/');
        
        return $uri === '/' ? '/' : rtrim($uri, '/');
    }

    private function getBasePath(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $basePath = str_replace('/index.php', '', $scriptName);
        return $basePath;
    }
}

