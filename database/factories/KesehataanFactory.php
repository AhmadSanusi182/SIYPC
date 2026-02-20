<?php

namespace Database\Factories;

use App\Models\Kesehatan;
use App\Models\Santri;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kesehatan>
 */
class KesehataanFactory extends Factory
{
    protected $model = Kesehatan::class;

    public function definition(): array
    {
        return [
            'santri_id' => Santri::factory(),
            'tanggal_periksa' => $this->faker->dateTime(),
            'berat_badan' => $this->faker->randomFloat(2, 30, 80),
            'tinggi_badan' => $this->faker->randomFloat(2, 140, 180),
            'golongan_darah' => $this->faker->randomElement(['A', 'B', 'AB', 'O']),
            'riwayat_penyakit' => $this->faker->words(5, true),
            'alergi' => $this->faker->words(3, true),
            'catatan_kesehatan' => $this->faker->words(10, true),
            'hasil_periksa' => $this->faker->words(5, true),
            'tindakan' => $this->faker->words(5, true),
            'rekomendasi' => $this->faker->words(5, true),
        ];
    }
}
