<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

$role = Role::where('name', 'admin')->first();
if (!$role) {
    echo "Admin role not found\n";
    exit(1);
}

$perms = Permission::all();
if ($perms->isEmpty()) {
    echo "No permissions found to assign\n";
    exit(1);
}

$role->syncPermissions($perms);

// Also ensure admin user has admin role
$admin = User::where('email', 'admin@ypc.local')->first();
if ($admin) {
    $admin->assignRole('admin');
    echo "Assigned all permissions to role 'admin' and ensured admin user has admin role.\n";
} else {
    echo "Admin user not found; permissions assigned to role only.\n";
}
