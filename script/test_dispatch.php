<?php
putenv('APP_ENV=testing');
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/login', 'GET');
$response = $kernel->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
echo "Headers:\n";
foreach ($response->headers->all() as $k => $v) {
    echo $k . ': ' . implode(', ', $v) . "\n";
}
echo "\nContent:\n";
echo $response->getContent();
$kernel->terminate($request, $response);
