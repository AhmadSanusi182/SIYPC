<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\JadwalMengajar;
use App\Models\Akademik\Mapel;
use App\Models\Akademik\Rombel;
use App\Models\Akademik\TahunAjaran;
use App\Models\Guru;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\JadwalMengajar>
 */
class JadwalMengajarFactory extends Factory
{
    protected $model = JadwalMengajar::class;

    public function definition(): array
    {
        return [
            'guru_id' => Guru::inRandomOrder()->first()?->id ?? Guru::factory(),
            'mapel_id' => Mapel::inRandomOrder()->first()?->id ?? Mapel::factory(),
            'rombel_id' => Rombel::inRandomOrder()->first()?->id ?? Rombel::factory(),
            'tahun_ajaran_id' => TahunAjaran::inRandomOrder()->first()?->id ?? TahunAjaran::factory(),
            'hari' => $this->faker->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']),
            'jam_mulai' => $this->faker->time('H:i:s'),
            'jam_selesai' => $this->faker->time('H:i:s'),
        ];
    }
}
