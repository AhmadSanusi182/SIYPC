<?php

namespace Database\Factories\Keuangan;

use App\Models\Keuangan\JenisTagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Keuangan\JenisTagihan>
 */
class JenisTagihanFactory extends Factory
{
    protected $model = JenisTagihan::class;

    public function definition(): array
    {
        $types = ['SPP', 'Uang Gedung', 'Uang Seragam', 'Uang Buku', 'Uang Kegiatan'];
        return [
            'nama' => $this->faker->randomElement($types),
            'kategori' => $this->faker->randomElement(['Wajib', 'Opsional']),
            'is_bulanan' => $this->faker->boolean(),
        ];
    }
}
