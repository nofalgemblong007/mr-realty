<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$admin = User::create([
    'name' => 'Admin MR Realty',
    'email' => 'admin@mrrealty.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'phone' => '6281234567890',
]);

echo "Admin created! Email: admin@mrrealty.com, Password: password";