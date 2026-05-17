<?php

namespace PHPEX\Model\Http;

// ?url=user/show/15

class Router
{
    protected $controller = 'Home';
    protected $method = 'index';
    protected $params = [];
    protected $routes = [];
    protected $protectedRoutes = ['users', 'user/(.*)', 'account(.*)'];

    public function __construct()
    {
        $routesPath = __DIR__ . '/../../routes.php';
        if (file_exists($routesPath)) {
            $this->routes = require $routesPath;
        }
    }

    public function dispatch()
    {
        $urlPath = $this->getRequestPath();

        // Middleware: Check authentication for protected routes
        $this->checkProtectedRoutes($urlPath);

        // 0. Check explicit routes
        foreach ($this->routes as $route => $handler) {
            $pattern = "#^" . str_replace('/', '\/', $route) . "$#";
            if (preg_match($pattern, $urlPath, $matches)) {
                array_shift($matches); // remove full match
                $this->params = $matches;

                $parts = explode('@', $handler);
                $this->controller = 'PHPEX\\Controllers\\' . $parts[0];
                $this->method = isset($parts[1]) ? $parts[1] : 'index';

                if (class_exists($this->controller)) {
                    $this->controller = new $this->controller;
                    call_user_func_array([$this->controller, $this->method], $this->params);
                    return;
                }
            }
        }

        $url = $this->parseUrl();

        // 1. Check if controller exists
        $controllerName = 'Home';
        if (isset($url[0])) {
            $potentialController = ucfirst($url[0]);
            if (file_exists(__DIR__ . '/../../Controllers/' . $potentialController . '.php')) {
                $controllerName = $potentialController;
                unset($url[0]);
            }
        }

        $this->controller = 'PHPEX\\Controllers\\' . $controllerName;

        if (!class_exists($this->controller)) {
            echo "Controller " . $this->controller . " not found";
            return;
        }

        $this->controller = new $this->controller;

        // 2. Check if method exists
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // 3. Get params
        $this->params = $url ? array_values($url) : [];

        // 4. Call controller method with params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    protected function parseUrl()
    {
        $path = $this->getRequestPath();

        if ($path === '/') {
            return [];
        }

        return explode('/', filter_var($path, FILTER_SANITIZE_URL));
    }

    protected function getRequestPath()
    {
        if (isset($_GET['url'])) {
            $path = trim($_GET['url'], '/');
            return $path === '' ? '/' : $path;
        }

        if (!empty($_SERVER['REQUEST_URI'])) {
            $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $path = trim($uri, '/');
            return $path === '' ? '/' : $path;
        }

        return '/';
    }

    protected function checkProtectedRoutes($urlPath): void
    {
        foreach ($this->protectedRoutes as $protectedRoute) {
            $pattern = "#^" . str_replace('/', '\/', $protectedRoute) . "$#";
            if (preg_match($pattern, $urlPath)) {
                if (empty($_SESSION['user'])) {
                    header('Location: /signin');
                    exit;
                }
                break;
            }
        }
    }
}
