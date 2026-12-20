<?php
$APP_BASE = '/home/u934264569/domains/coasterra.co/coasterra';
require $APP_BASE.'/vendor/autoload.php';
$app = require_once $APP_BASE.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>";
$kernel->call('migrate', ['--force' => true]);
echo htmlspecialchars($kernel->output());

$kernel->call('db:seed', ['--force' => true]);
echo htmlspecialchars($kernel->output());
echo "</pre>";
