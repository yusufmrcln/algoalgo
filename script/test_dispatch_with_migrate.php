<?php
putenv('APP_ENV=testing');
putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=:memory:');
putenv('SESSION_DRIVER=array');
putenv('MAIL_MAILER=array');
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
// run migrations
$status = $kernel->call('migrate', ['--force' => true]);
echo "Migrate status: $status\n";
// now dispatch
$http = $app->make(Illuminate\Contracts\Http\Kernel::class);
try {
	$request = Illuminate\Http\Request::create('/login', 'GET');
	$response = $http->handle($request);
	echo "Status: " . $response->getStatusCode() . "\n";
	echo "Content length: " . strlen($response->getContent()) . "\n";
	// dump first 2000 chars for inspection
	echo "--- RESPONSE START ---\n";
	echo substr($response->getContent(), 0, 2000) . "\n";
	echo "--- RESPONSE END ---\n";
	$http->terminate($request, $response);
} catch (\Throwable $e) {
	echo "Exception: " . get_class($e) . " - " . $e->getMessage() . "\n";
	echo $e->getTraceAsString() . "\n";
}
