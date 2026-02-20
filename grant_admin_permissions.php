<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

$role = Role::where('name', 'admin')->first();
if (!$role) {
    echo "Admin role not found\n";
    exit(1);
}

$permissions = Permission::all();
if ($permissions->isEmpty()) {
    echo "No permissions found to assign\n";
    exit(1);
}

$role->syncPermissions($permissions->pluck('name')->toArray());

echo "Assigned " . $permissions->count() . " permissions to 'admin' role\n";
