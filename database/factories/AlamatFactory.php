<?php

namespace Database\Factories;

use App\Models\Alamat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alamat>
 */
class AlamatFactory extends Factory
{
    protected $model = Alamat::class;

    public function definition(): array
    {
        return [
            'provinsi' => $this->faker->state(),
            'kabupaten_kota' => $this->faker->city(),
            'kecamatan' => $this->faker->streetName(),
            'desa_kelurahan' => $this->faker->streetName(),
            'alamat_detail' => $this->faker->address(),
            'kode_pos' => $this->faker->postcode(),
        ];
    }
}
