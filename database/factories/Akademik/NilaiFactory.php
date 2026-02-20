<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\Nilai;
use App\Models\Akademik\Siswa;
use App\Models\Akademik\Mapel;
use App\Models\Akademik\JenisNilai;
use App\Models\Akademik\TahunAjaran;
use App\Models\Akademik\Rombel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\Nilai>
 */
class NilaiFactory extends Factory
{
    protected $model = Nilai::class;

    public function definition(): array
    {
        return [
            'siswa_id' => \App\Models\Siswa::inRandomOrder()->first()?->id ?? \App\Models\Siswa::factory(),
            'mapel_id' => Mapel::inRandomOrder()->first()?->id ?? Mapel::factory(),
            'jenis_nilai_id' => JenisNilai::inRandomOrder()->first()?->id ?? JenisNilai::factory(),
            'tahun_ajaran_id' => TahunAjaran::inRandomOrder()->first()?->id ?? TahunAjaran::factory(),
            'rombel_id' => Rombel::inRandomOrder()->first()?->id ?? Rombel::factory(),
            'nilai' => $this->faker->randomFloat(2, 50, 100),
            'semester' => $this->faker->randomElement([1, 2]),
        ];
    }
}
