<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Create permissions for User Management
        Permission::firstOrCreate(['name' => 'create_users', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_users', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit_users', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete_users', 'guard_name' => 'web']);

        // Create permissions for Guru Management
        Permission::firstOrCreate(['name' => 'create_guru', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_guru', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit_guru', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete_guru', 'guard_name' => 'web']);

        // Create permissions for Siswa Management
        Permission::firstOrCreate(['name' => 'create_siswa', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_siswa', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit_siswa', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete_siswa', 'guard_name' => 'web']);

        // Create permissions for Santri Management
        Permission::firstOrCreate(['name' => 'create_santri', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_santri', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'edit_santri', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'delete_santri', 'guard_name' => 'web']);

        // Create permissions for Akademik
        Permission::firstOrCreate(['name' => 'manage_kelas', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'manage_mapel', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'manage_nilai', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_nilai', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'manage_absensi', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_absensi', 'guard_name' => 'web']);

        // Create permissions for Keuangan
        Permission::firstOrCreate(['name' => 'manage_tagihan', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_tagihan', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'manage_pembayaran', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_pembayaran', 'guard_name' => 'web']);

        // Create permissions for Kesehatan
        Permission::firstOrCreate(['name' => 'manage_kesehatan', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_kesehatan', 'guard_name' => 'web']);

        // Create permissions for Reports & Dashboard
        Permission::firstOrCreate(['name' => 'view_dashboard', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'view_reports', 'guard_name' => 'web']);

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $kepalaSekolah = Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
        $guru = Role::firstOrCreate(['name' => 'guru', 'guard_name' => 'web']);
        $siswa = Role::firstOrCreate(['name' => 'siswa', 'guard_name' => 'web']);
        $santri = Role::firstOrCreate(['name' => 'santri', 'guard_name' => 'web']);
        $orangTua = Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

        // Assign permissions to admin (all permissions)
        $admin->syncPermissions(Permission::all());

        // Assign permissions to kepala_sekolah
        $kepalaSekolah->syncPermissions([
            'view_users',
            'view_guru',
            'view_siswa',
            'view_santri',
            'manage_kelas',
            'manage_mapel',
            'view_nilai',
            'manage_absensi',
            'view_absensi',
            'view_tagihan',
            'view_pembayaran',
            'view_kesehatan',
            'view_dashboard',
            'view_reports',
        ]);

        // Assign permissions to guru
        $guru->syncPermissions([
            'view_siswa',
            'manage_mapel',
            'manage_nilai',
            'view_nilai',
            'manage_absensi',
            'view_absensi',
            'view_dashboard',
        ]);

        // Assign permissions to siswa
        $siswa->syncPermissions([
            'view_nilai',
            'view_absensi',
            'view_tagihan',
            'view_pembayaran',
            'view_dashboard',
        ]);

        // Assign permissions to santri
        $santri->syncPermissions([
            'view_kesehatan',
            'view_tagihan',
            'view_pembayaran',
        ]);

        // Assign permissions to orang_tua
        $orangTua->syncPermissions([
            'view_siswa',
            'view_nilai',
            'view_absensi',
            'view_tagihan',
            'view_pembayaran',
        ]);
    }
}
