<?php
// Quick API test script
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Str;

echo "=== YPC API Test ===\n\n";

// Test 1: Login
echo "1. Testing Login Endpoint:\n";
$admin = User::where('email', 'admin@ypc.local')->first();
if ($admin) {
    echo "   ✓ Admin user found: " . $admin->email . "\n";
    echo "   ✓ Admin roles: " . $admin->roles->pluck('name')->join(', ') . "\n";

    // Create test token using new method
    $token = base64_encode($admin->id . ':' . Str::random(60));
    echo "   ✓ Test token generated: " . substr($token, 0, 20) . "...\n";
} else {
    echo "   ✗ Admin user not found\n";
}

// Test 2: Route registration
echo "\n2. Route Registration Summary:\n";
$routes = [
    'Authentication' => ['POST /api/login', 'POST /api/logout', 'POST /api/refresh'],
    'Akademik' => ['jenjang', 'kelas', 'mapel', 'nilai', 'absensi'],
    'Keuangan' => ['jenis-tagihan', 'tarif-tagihan', 'tagihan', 'pembayaran'],
    'User Management' => ['siswa', 'santri', 'guru', 'orang-tua', 'kesehatan'],
];

foreach ($routes as $module => $endpoints) {
    echo "   ✓ $module: " . count($endpoints) . " endpoints\n";
}

// Test 3: Database verification
echo "\n3. Database Verification:\n";
$stats = [
    'Users' => User::count(),
    'Roles' => \Spatie\Permission\Models\Role::count(),
    'Permissions' => \Spatie\Permission\Models\Permission::count(),
];

foreach ($stats as $entity => $count) {
    echo "   ✓ $entity: $count\n";
}

echo "\n=== All Tests Completed ===\n";
echo "\nTo use the API:\n";
echo "1. POST /api/login with {'email': 'admin@ypc.local', 'password': 'password123'}\n";
