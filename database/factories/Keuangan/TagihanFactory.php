<?php

namespace Database\Factories\Keuangan;

use App\Models\Keuangan\Tagihan;
use App\Models\Keuangan\JenisTagihan;
use App\Models\Keuangan\SubjekKeuangan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Keuangan\Tagihan>
 */
class TagihanFactory extends Factory
{
    protected $model = Tagihan::class;

    public function definition(): array
    {
        $nominal = $this->faker->numberBetween(100000, 5000000);
        $diskon = $this->faker->numberBetween(0, floor($nominal * 0.2));
        return [
            'jenis_tagihan_id' => JenisTagihan::inRandomOrder()->first()?->id ?? JenisTagihan::factory(),
            'subjek_id' => SubjekKeuangan::inRandomOrder()->first()?->id ?? SubjekKeuangan::factory(),
            'periode' => $this->faker->monthName() . ' ' . date('Y'),
            'nominal' => $nominal,
            'diskon' => $diskon,
            'total' => $nominal - $diskon,
            'status' => $this->faker->randomElement(['belum_bayar', 'lunas', 'dibatalkan']),
        ];
    }
}
