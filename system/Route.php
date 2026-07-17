<?php

class route
{
    /**
     * Registered routes storage
     * @var array
     */
    protected static $routes = [];

    /**
     * Register a GET route
     *
     * @param string $path    URL path (e.g. '/', '/about', '/blog/{slug}')
     * @param array  $action  [route_name, 'controller:method']
     */
    public static function get($path, $action)
    {
        self::addRoute('GET', $path, $action);
    }

    /**
     * Register a POST route
     *
     * @param string $path    URL path
     * @param array  $action  [route_name, 'controller:method']
     */
    public static function post($path, $action)
    {
        self::addRoute('POST', $path, $action);
    }

    /**
     * Register a PUT route
     *
     * @param string $path    URL path
     * @param array  $action  [route_name, 'controller:method']
     */
    public static function put($path, $action)
    {
        self::addRoute('PUT', $path, $action);
    }

    /**
     * Register a DELETE route
     *
     * @param string $path    URL path
     * @param array  $action  [route_name, 'controller:method']
     */
    public static function delete($path, $action)
    {
        self::addRoute('DELETE', $path, $action);
    }

    /**
     * Register a PATCH route
     *
     * @param string $path    URL path
     * @param array  $action  [route_name, 'controller:method']
     */
    public static function patch($path, $action)
    {
        self::addRoute('PATCH', $path, $action);
    }

    /**
     * Add a route to the routes collection
     *
     * @param string $method  HTTP method
     * @param string $path    URL path
     * @param array  $action  [route_name, 'controller:method']
     */
    protected static function addRoute($method, $path, $action)
    {
        self::$routes[] = [
            'method'  => $method,
            'path'    => $path,
            'name'    => $action[0],
            'handler' => $action[1],
        ];
    }

    /**
     * Dispatch the current request to the matching route
     */
    public static function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri    = self::getRequestUri();

        foreach (self::$routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $params = self::matchRoute($route['path'], $requestUri);

            if ($params !== false) {
                return self::executeHandler($route['handler'], $params);
            }
        }

        // No route matched — 404
        http_response_code(404);
        echo '<h1>404 - Page Not Found</h1>';
        echo '<p>The page you are looking for does not exist.</p>';
    }

    /**
     * Get the clean request URI (without query string)
     *
     * @return string
     */
    protected static function getRequestUri()
    {
        $uri = $_SERVER['REQUEST_URI'];

        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Normalize: ensure leading slash, remove trailing slash (except root)
        $uri = '/' . trim($uri, '/');

        return $uri;
    }

    /**
     * Match a route pattern against a URI
     *
     * @param string $pattern  Route pattern (e.g. '/blog/{slug}')
     * @param string $uri      Actual request URI
     * @return array|false     Array of matched parameters, or false if no match
     */
    protected static function matchRoute($pattern, $uri)
    {
        // Normalize pattern
        $pattern = '/' . trim($pattern, '/');

        // Exact match (no parameters)
        if ($pattern === $uri) {
            return [];
        }

        // Convert {param} placeholders to regex groups
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $uri, $matches)) {
            // Extract only named parameters
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return $params;
        }

        return false;
    }

    /**
     * Execute the route handler
     *
     * @param string $handler  Handler string (e.g. 'web:index', 'blog:show')
     * @param array  $params   Route parameters
     */
    protected static function executeHandler($handler, $params)
    {
        // Parse handler — format: 'controller:method'
        list($controllerName, $method) = explode(':', $handler);

        // Build controller class name (e.g. 'web' -> 'WebController')
        $className = ucfirst($controllerName) . 'Controller';

        // Include the controller file
        $controllerFile = BASE_PATH . '/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(500);
            echo "<h1>500 - Internal Server Error</h1>";
            echo "<p>Controller file not found: controllers/{$controllerName}.php</p>";
            return;
        }

        require_once $controllerFile;

        if (!class_exists($className)) {
            http_response_code(500);
            echo "<h1>500 - Internal Server Error</h1>";
            echo "<p>Controller class not found: {$className}</p>";
            return;
        }

        $controller = new $className();

        if (!method_exists($controller, $method)) {
            http_response_code(500);
            echo "<h1>500 - Internal Server Error</h1>";
            echo "<p>Method not found: {$className}::{$method}()</p>";
            return;
        }

        // Call the method with route parameters
        $response = call_user_func_array([$controller, $method], array_values($params));

        // If the controller returns a string, output it
        if (is_string($response)) {
            echo $response;
        }
    }

    /**
     * Get all registered routes
     *
     * @return array
     */
    public static function getRoutes()
    {
        return self::$routes;
    }
}