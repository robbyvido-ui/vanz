<?php
// Autoload composer
require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';

// Create the application
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

// Run migration
$status = $kernel->call('migrate', ['--force' => true]);

echo $status === 0 ? "Migration berhasil!\n" : "Migration gagal!\n";
exit($status);
