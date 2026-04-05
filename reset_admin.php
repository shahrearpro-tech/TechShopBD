<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

DB::table('users')->where('email', 'admin@example.com')->update([
    'password' => Hash::make('password'),
    'role' => 'admin'
]);

echo "Admin password reset successfully to 'password' and role set to 'admin'\n";
