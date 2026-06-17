<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * Core Library: Router & URL Dispatcher
 */

class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // 1. Resolve Controller
        if (isset($url[0])) {
            // Map dashes to CamelCase if they occur (e.g. dept-head -> DeptHead)
            $controllerName = str_replace('-', '', ucwords($url[0], '-')) . 'Controller';
            if (file_exists(__DIR__ . '/../controllers/' . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Resolve Action/Method
        if (isset($url[1])) {
            // Check if method exists in target controller
            // Map dashes to camelCase if they occur (e.g. get-divisions -> getDivisions)
            $methodName = str_replace('-', '', lcfirst(ucwords($url[1], '-')));
            if (method_exists($this->controller, $methodName)) {
                $this->method = $methodName;
                unset($url[1]);
            }
        }

        // 3. Resolve Parameters
        $this->params = $url ? array_values($url) : [];

        // 4. Dispatch Controller Method
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        $route = $_GET['route'] ?? '';
        
        // Remove trailing slashes and sanitize
        if (!empty($route)) {
            return explode('/', filter_var(rtrim($route, '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
