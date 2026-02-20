<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guru;
use App\Models\Akademik\Jenjang;
use App\Models\Akademik\TahunAjaran;
use App\Models\Akademik\Kelas;
use App\Models\Akademik\Mapel;
use App\Models\Akademik\JenisNilai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Call RoleAndPermissionSeeder first
        $this->call(RoleAndPermissionSeeder::class);

        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@ypc.local',
        ]);
        $admin->assignRole('admin');

        // Seed akademik foundation data
        Jenjang::create(['nama' => 'TK']);
        Jenjang::create(['nama' => 'SD']);
        Jenjang::create(['nama' => 'SMP']);
        Jenjang::create(['nama' => 'SMA']);

        TahunAjaran::create([
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'is_active' => true,
        ]);

        TahunAjaran::create([
            'nama' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
            'is_active' => false,
        ]);

        // Create classes
        $jenjang = Jenjang::first();
        Kelas::create(['nama' => 'Kelas 1A', 'kode' => 'K1A', 'jenjang_id' => $jenjang->id]);
        Kelas::create(['nama' => 'Kelas 1B', 'kode' => 'K1B', 'jenjang_id' => $jenjang->id]);
        Kelas::create(['nama' => 'Kelas 2A', 'kode' => 'K2A', 'jenjang_id' => $jenjang->id]);

        // Create mapels
        Mapel::create(['nama' => 'Matematika', 'kode' => 'MAT', 'kkm' => 70, 'jenjang_id' => $jenjang->id]);
        Mapel::create(['nama' => 'Bahasa Indonesia', 'kode' => 'IND', 'kkm' => 70, 'jenjang_id' => $jenjang->id]);
        Mapel::create(['nama' => 'Bahasa Inggris', 'kode' => 'ENG', 'kkm' => 70, 'jenjang_id' => $jenjang->id]);

        // Create jenis nilai
        JenisNilai::create(['nama' => 'Tugas', 'bobot' => 20]);
        JenisNilai::create(['nama' => 'Kuis', 'bobot' => 20]);
        JenisNilai::create(['nama' => 'Ulangan', 'bobot' => 30]);
        JenisNilai::create(['nama' => 'UAS', 'bobot' => 30]);

        // Create some gurus
        $gurus = User::factory(5)->create();
        foreach ($gurus as $guru) {
            Guru::create([
                'user_id' => $guru->id,
                'nip' => '19800101' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT),
                'status' => 'aktif',
            ]);
            $guru->assignRole('guru');
        }
    }
}
