<?php

class App {
    protected $controller = 'Auth';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // 1. Controller
        if (isset($url[0]) && preg_match('/^[A-Za-z0-9_]+$/', $url[0])) {
            $controllerName = ucfirst($url[0]);
            $controllerFile = APP_ROOT . '/app/controllers/' . $controllerName . '.php';
            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        require_once APP_ROOT . '/app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Method (hanya izinkan public method non-magic)
        if (isset($url[1]) && preg_match('/^[A-Za-z0-9_]+$/', $url[1]) && strpos($url[1], '__') !== 0) {
            if (method_exists($this->controller, $url[1])) {
                $ref = new ReflectionMethod($this->controller, $url[1]);
                if ($ref->isPublic() && !$ref->isStatic()) {
                    $this->method = $url[1];
                    unset($url[1]);
                }
            }
        }

        // 3. Params
        if (!empty($url)) {
            $this->params = array_values($url);
        }

        // Call callback with array of params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}
