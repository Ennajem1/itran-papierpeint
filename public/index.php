<?php

// Front Controller
// public/index.php

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load environment variables (basic parser for .env)
$envFile = BASE_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Error reporting
if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Global helpers
require BASE_PATH . '/src/Core/helpers.php';

// Autoloader (searches in src/ subdirectories)
spl_autoload_register(function ($class) {
    // Extract base class name in case namespaces were used
    $className = basename(str_replace('\\', '/', $class));
    
    $directories = [
        BASE_PATH . '/src/Core/',
        BASE_PATH . '/src/Controllers/',
        BASE_PATH . '/src/Controllers/Admin/',
        BASE_PATH . '/src/Models/'
    ];
    
    foreach ($directories as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Start Session
$session = new Session();
$session->start();

// Initialize Language — persist in session, validate against allowed list
$allowedLangs = ['fr', 'ar', 'en'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLangs)) {
    $session->set('lang', $_GET['lang']);
}
$lang = $session->get('lang') ?? 'fr';
if (!in_array($lang, $allowedLangs)) $lang = 'fr';
Lang::init($lang);

// Initialize Router
$router = new Router();
$routes = require BASE_PATH . '/config/routes.php';
foreach ($routes as $route => $action) {
    list($method, $path) = explode(' ', $route, 2);
    $router->add($method, $path, $action);
}

// Dispatch
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Strip any subfolder prefix (auto-detect from SCRIPT_NAME for portability)
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptDir !== '/' && strpos($path, $scriptDir) === 0) {
    $path = substr($path, strlen($scriptDir));
}
if ($path === '' || $path[0] !== '/') $path = '/' . $path;

try {
    $router->dispatch($method, $path);
} catch (Exception $e) {
    http_response_code(404);
    if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
        // Dev: show error details
        echo "<h1 style='font-family:sans-serif;color:#c0392b;'>" . htmlspecialchars($e->getMessage()) . "</h1>";
        echo "<pre style='background:#f8f8f8;padding:20px;font-size:13px;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        // Prod: show 404 page
        $title = '404 — Page introuvable';
        ob_start();
        if (file_exists(BASE_PATH . '/src/Views/pages/404.php')) {
            include BASE_PATH . '/src/Views/pages/404.php';
        } else {
            echo '<div style="text-align:center;padding:80px;font-family:sans-serif;"><h1>404</h1><p>Page introuvable</p><a href="/">Retour à l\'accueil</a></div>';
        }
        $content = ob_get_clean();
        if (file_exists(BASE_PATH . '/src/Views/layouts/main.php')) {
            require BASE_PATH . '/src/Views/layouts/main.php';
        } else {
            echo $content;
        }
    }
}
