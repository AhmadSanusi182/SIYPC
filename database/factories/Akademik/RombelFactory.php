<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\Rombel;
use App\Models\Akademik\Kelas;
use App\Models\Akademik\TahunAjaran;
use App\Models\Guru;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\Rombel>
 */
class RombelFactory extends Factory
{
    protected $model = Rombel::class;

    public function definition(): array
    {
        return [
            'kelas_id' => Kelas::inRandomOrder()->first()?->id ?? Kelas::factory(),
            'nama' => 'Rombel ' . $this->faker->randomElement(['1', '2', '3']),
            'kode' => strtoupper($this->faker->unique()->lexify('ROM????')),
            'tahun_ajaran_id' => TahunAjaran::inRandomOrder()->first()?->id ?? TahunAjaran::factory(),
            'wali_kelas_id' => Guru::inRandomOrder()->first()?->id,
        ];
    }
}
