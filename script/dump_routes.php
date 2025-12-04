<?php
putenv('APP_ENV=testing');
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$router = $app->make(Illuminate\Routing\Router::class);
$routes = $router->getRoutes();
echo "Total routes: " . count($routes) . "\n";
foreach ($routes as $r) {
    $methods = implode('|', $r->methods());
    echo $methods . ' ' . $r->uri() . ' -> ' . ($r->getName() ?? '(none)') . PHP_EOL;
}

// Try matching /login
$request = Illuminate\Http\Request::create('/login', 'GET');
try {
    $match = $routes->match($request);
    echo "MATCHED: " . $match->uri() . ' name=' . ($match->getName() ?? '(none)') . PHP_EOL;
} catch (Exception $e) {
    echo "MATCH ERROR: " . $e->getMessage() . PHP_EOL;
}
