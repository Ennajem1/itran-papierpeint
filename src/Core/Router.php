<?php
// src/Core/Router.php

class Router {
    private $routes = [];

    public function add($method, $path, $action) {
        // Convert {slug} to a regex pattern
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_.-]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'action' => $action
        ];
    }

    public function dispatch($method, $path) {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $path, $matches)) {
                // Remove integer keys from matches
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                list($controllerName, $methodName) = $route['action'];
                
                // We'll instantiate the controller
                // Namespace handling for admin etc.
                $className = str_replace('/', '\\', $controllerName);
                if (class_exists($className)) {
                    $controller = new $className();
                    if (method_exists($controller, $methodName)) {
                        return call_user_func_array([$controller, $methodName], $params);
                    }
                } else {
                    throw new Exception("Controller $className not found.");
                }
            }
        }
        
        throw new Exception("Route not found for $method $path");
    }
}
