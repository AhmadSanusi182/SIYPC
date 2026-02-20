<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\AbsensiSekolah;
use App\Models\Akademik\JadwalMengajar;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\AbsensiSekolah>
 */
class AbsensiSekolahFactory extends Factory
{
    protected $model = AbsensiSekolah::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::inRandomOrder()->first()?->id ?? Siswa::factory(),
            'jadwal_mengajar_id' => JadwalMengajar::inRandomOrder()->first()?->id ?? JadwalMengajar::factory(),
            'tanggal' => $this->faker->dateTime(),
            'status' => $this->faker->randomElement(['hadir', 'izin', 'sakit', 'alpha']),
            'keterangan' => $this->faker->words(3, true),
        ];
    }
}
