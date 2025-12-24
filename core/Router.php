<?php

class Router
{
    public function dispatch()
    {
        $url = $_GET['url'] ?? '';
        $url = trim($url, '/');
        $urlComponents = explode('/', $url);
        
        // Custom Routes
        if ($urlComponents[0] == 'login') {
            $controllerName = 'AuthController';
            $methodName = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'store' : 'login';
        } elseif ($urlComponents[0] == 'register') {
            $controllerName = 'AuthController';
            $methodName = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'storeRegister' : 'register';
        }elseif($urlComponents[0] == 'logout'){
            $controllerName = 'AuthController';
            $methodName = 'logout';
        } 
        else {
            // Default Routing
            $controllerSlug = !empty($urlComponents[0]) ? $urlComponents[0] : 'Home';
            $controllerName = ucfirst($controllerSlug) . 'Controller';
            $methodName = $urlComponents[1] ?? 'index';
        }

        $params = array_slice($urlComponents, 2);

        // Path to controller file
        // user's original logic was checking file manually. 
        // We can check if class exists to use autoloader, or check file. 
        // Following user's style of manual check for clarity in "learning" context.
        $controllerFile = __DIR__ . '/../app/Controllers/' . $controllerName . '.php';

        if(file_exists($controllerFile)){
            require_once $controllerFile;
            $controller = new $controllerName();
            
            if(method_exists($controller, $methodName)){
                call_user_func_array([$controller, $methodName], $params);
            } else {
                die(" Method Not Found 404 ");
            }
        }else{
            die(" Page Not Found 404 ");
        }
    }
}