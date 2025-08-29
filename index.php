<?php
// Simple Laravel-like router for Sahm website
class SimpleRouter {
    private $routes = [];
    
    public function get($uri, $callback) {
        $this->routes['GET'][$uri] = $callback;
    }
    
    public function resolve($method, $uri) {
        $callback = $this->routes[$method][$uri] ?? null;
        
        if ($callback) {
            return call_user_func($callback);
        }
        
        http_response_code(404);
        return "404 Not Found";
    }
}

// Simple view renderer
function view($template, $data = []) {
    extract($data);
    
    // Start output buffering
    ob_start();
    
    // Include the template
    $templatePath = "resources/views/" . str_replace('.', '/', $template) . ".php";
    
    if (file_exists($templatePath)) {
        include $templatePath;
    } else {
        echo "Template not found: " . $templatePath;
    }
    
    // Return the buffer content
    return ob_get_clean();
}

// Asset helper
function asset($path) {
    return '/' . ltrim($path, '/');
}

// Route helper
function route($name, $params = []) {
    $routes = [
        'sahm.index' => '/',
        'shahm.index' => '/shahm'
    ];
    
    return $routes[$name] ?? '#';
}

// Initialize router
$router = new SimpleRouter();

// Define routes
$router->get('/', function() {
    return view('sahm.index');
});

$router->get('/shahm', function() {
    return view('shahm.index');
});

// Get the current URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove trailing slash except for root
if ($uri !== '/' && substr($uri, -1) === '/') {
    $uri = rtrim($uri, '/');
}

// Resolve and output
echo $router->resolve($_SERVER['REQUEST_METHOD'], $uri);
?>