<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\SiswaRombel;
use App\Models\Akademik\Rombel;
use App\Models\Akademik\TahunAjaran;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\SiswaRombel>
 */
class SiswaRombelFactory extends Factory
{
    protected $model = SiswaRombel::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::inRandomOrder()->first()?->id ?? Siswa::factory(),
            'rombel_id' => Rombel::inRandomOrder()->first()?->id ?? Rombel::factory(),
            'tahun_ajaran_id' => TahunAjaran::inRandomOrder()->first()?->id ?? TahunAjaran::factory(),
            'status' => $this->faker->randomElement(['aktif', 'lulus', 'keluar']),
        ];
    }
}
