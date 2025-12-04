<?php
putenv('APP_ENV=testing');
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$request = Illuminate\Http\Request::create('/login', 'GET');
$router = $app->make(Illuminate\Routing\Router::class);
try {
    $route = $router->getRoutes()->match($request);
    echo "Matched route name: " . ($route->getName() ?? '(none)') . "\n";
    echo "Action: " . $route->getActionName() . "\n";
    echo "URI: " . $route->uri() . "\n";
    echo "Middleware: " . implode(', ', $route->middleware()) . "\n";
} catch (Exception $e) {
    echo "No route matched: " . $e->getMessage() . "\n";
}

// Also show which middleware are defined in the app
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
echo "Kernel middleware groups: \n";
if (method_exists($kernel, 'getMiddlewareGroups')) {
    print_r($kernel->getMiddlewareGroups());
}

echo "\nNamed middleware aliases:\n";
if (method_exists($kernel, 'getRouteMiddleware')) {
    print_r($kernel->getRouteMiddleware());
}
