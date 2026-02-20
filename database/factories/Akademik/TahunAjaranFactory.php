<?php

namespace Database\Factories\Akademik;

use App\Models\Akademik\TahunAjaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Akademik\TahunAjaran>
 */
class TahunAjaranFactory extends Factory
{
    protected $model = TahunAjaran::class;

    public function definition(): array
    {
        $year = rand(2020, 2026);
        return [
            'nama' => $year . '/' . ($year + 1),
            'tanggal_mulai' => date('Y-m-d', mktime(0, 0, 0, 7, 1, $year)),
            'tanggal_selesai' => date('Y-m-d', mktime(23, 59, 59, 6, 30, $year + 1)),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
