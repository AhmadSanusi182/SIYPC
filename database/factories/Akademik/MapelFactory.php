<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\Mapel;
use App\Models\Akademik\Jenjang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\Mapel>
 */
class MapelFactory extends Factory
{
    protected $model = Mapel::class;

    public function definition(): array
    {
        $subjects = ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS', 'PJOK', 'Seni', 'TIK'];
        return [
            'nama' => $this->faker->randomElement($subjects),
            'kode' => strtoupper($this->faker->unique()->lexify('MAP????')),
            'kkm' => $this->faker->randomElement([70, 75, 80]),
            'jenjang_id' => Jenjang::inRandomOrder()->first()?->id ?? Jenjang::factory(),
        ];
    }
}
