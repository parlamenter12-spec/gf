<?php
declare(strict_types=1);

namespace App\Http;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(): void
    {
        $path = routePath();

        if (isset($this->routes[$path])) {
            $handler = $this->routes[$path];

            if (is_callable($handler)) {
                echo $handler();
                return;
            }

            if (is_array($handler) && count($handler) === 2) {
                [$class, $method] = $handler;
                if (class_exists($class) && method_exists($class, $method)) {
                    echo (new $class())->{$method}();
                    return;
                }
            }
        }

        http_response_code(404);
        echo view('errors/404');
    }
}
