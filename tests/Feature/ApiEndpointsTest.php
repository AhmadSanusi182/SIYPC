<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

test('api endpoints accessible using login token', function () {

    // 1️⃣ Create user
    $user = User::factory()->create([
        'email' => 'pest@local',
        'password' => Hash::make('password'),
    ]);

    // 2️⃣ Create role (guard harus sama dengan user = default "web")
    Role::firstOrCreate([
        'name' => 'admin',
        'guard_name' => 'web',
    ]);

    // 3️⃣ Create permissions
    $needed = [
        'manage_kelas',
        'manage_siswa',
        'manage_santri',
        'manage_kesehatan',
        'manage_tagihan',
        'manage_pembayaran',
    ];

    foreach ($needed as $permission) {
        Permission::firstOrCreate([
            'name' => $permission,
            'guard_name' => 'web',
        ]);
    }

    // 4️⃣ Assign role & permission
    $user->assignRole('admin');
    $user->givePermissionTo($needed);

    // 5️⃣ Login via API
    $login = $this->postJson('/api/login', [
        'email' => 'pest@local',
        'password' => 'password',
    ]);

    $login->assertStatus(200);

    $token = $login->json('data.token');
    expect($token)->not->toBeNull();

    $headers = [
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ];

    // 6️⃣ Test endpoints
    $this->withHeaders($headers)
        ->getJson('/api/jenjang')
        ->assertStatus(200);

    $this->withHeaders($headers)
        ->getJson('/api/siswa')
        ->assertStatus(200);

    $this->withHeaders($headers)
        ->getJson('/api/santri')
        ->assertStatus(200);

    $this->withHeaders($headers)
        ->getJson('/api/kesehatan')
        ->assertStatus(200);
});
