<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\JenisNilai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\JenisNilai>
 */
class JenisNilaiFactory extends Factory
{
    protected $model = JenisNilai::class;

    public function definition(): array
    {
        $types = ['Tugas', 'Kuis', 'UTS', 'UAS'];
        return [
            'nama' => $this->faker->randomElement($types),
            'bobot' => $this->faker->randomFloat(2, 10, 40),
        ];
    }
}
