<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

$admin = User::where('email', 'admin@ypc.local')->first();
$role = Role::where('name', 'admin')->first();

if (!$admin || !$role) {
    echo "Admin or role not found\n";
    exit(1);
}

echo "Admin roles: " . $admin->roles->pluck('name')->join(', ') . "\n";
echo "Role permissions count: " . $role->permissions->count() . "\n";
echo "Role permissions: " . $role->permissions->pluck('name')->join(', ') . "\n\n";

$checks = ['manage_siswa', 'manage_santri', 'manage_guru', 'manage_orang_tua', 'manage_kesehatan', 'manage_kelas', 'manage_tagihan'];
foreach ($checks as $c) {
    echo $c . ': ' . ($admin->hasPermissionTo($c) ? 'YES' : 'NO') . "\n";
}
