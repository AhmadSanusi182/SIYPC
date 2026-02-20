<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\Kelas;
use App\Models\Akademik\Jenjang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\Kelas>
 */
class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->randomElement(['A', 'B', 'C', 'D']) . ' - ' . $this->faker->randomElement(['TK', 'SD', 'SMP', 'SMA']),
            'kode' => strtoupper($this->faker->unique()->lexify('????')),
            'jenjang_id' => Jenjang::inRandomOrder()->first()?->id ?? Jenjang::factory(),
        ];
    }
}
