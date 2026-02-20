<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

$toAdd = ['manage_siswa', 'manage_santri', 'manage_guru', 'manage_orang_tua'];
$created = [];
foreach ($toAdd as $name) {
    $perm = Permission::where('name', $name)->first();
    if (!$perm) {
        $perm = Permission::create(['name' => $name]);
        $created[] = $name;
    }
}

$role = Role::where('name', 'admin')->first();
if (!$role) {
    echo "Admin role not found\n";
    exit(1);
}

$role->givePermissionTo($toAdd);

echo "Created permissions: " . implode(',', $created) . "\n";
echo "Assigned missing permissions to admin.\n";
