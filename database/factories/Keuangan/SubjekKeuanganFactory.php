<?php

namespace Database\Factories\Keuangan;

use App\Models\Keuangan\SubjekKeuangan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Keuangan\SubjekKeuangan>
 */
class SubjekKeuanganFactory extends Factory
{
    protected $model = SubjekKeuangan::class;

    public function definition(): array
    {
        return [
            'tipe' => $this->faker->randomElement(['siswa', 'santri']),
            'ref_id' => $this->faker->numberBetween(1, 100),
        ];
    }
}
