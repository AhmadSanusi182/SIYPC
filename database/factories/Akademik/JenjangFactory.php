<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\Jenjang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\Jenjang>
 */
class JenjangFactory extends Factory
{
    protected $model = Jenjang::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->randomElement(['TK', 'SD', 'SMP', 'SMA']),
        ];
    }
}
