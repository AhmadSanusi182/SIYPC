<?php

namespace Database\Factories\Keuangan;

use App\Models\Keuangan\TarifTagihan;
use App\Models\Keuangan\JenisTagihan;
use App\Models\Akademik\Jenjang;
use App\Models\Akademik\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Keuangan\TarifTagihan>
 */
class TarifTagihanFactory extends Factory
{
    protected $model = TarifTagihan::class;

    public function definition(): array
    {
        return [
            'jenis_tagihan_id' => JenisTagihan::inRandomOrder()->first()?->id ?? JenisTagihan::factory(),
            'jenjang_id' => Jenjang::inRandomOrder()->first()?->id ?? Jenjang::factory(),
            'kelas_id' => Kelas::inRandomOrder()->first()?->id ?? Kelas::factory(),
            'nominal' => $this->faker->numberBetween(100000, 5000000),
            'berlaku_mulai' => $this->faker->date(),
            'berlaku_sampai' => $this->faker->date(),
        ];
    }
}
