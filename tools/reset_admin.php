<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$admin = User::where('email', 'admin@mrrealty.com')->first();
if ($admin) {
    $admin->password = Hash::make('password');
    $admin->save();
    echo "Password admin direset!";
} else {
    echo "Admin tidak ditemukan";
}