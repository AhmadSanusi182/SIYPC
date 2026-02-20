<?php

namespace Database\Factories;

use App\Models\Santri;
use App\Models\User;
use App\Models\OrangTua;
use App\Models\Alamat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Santri>
 */
class SantriFactory extends Factory
{
    protected $model = Santri::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'orang_tua_id' => OrangTua::factory(),
            'alamat_id' => Alamat::factory(),
            'nis_santri' => $this->faker->unique()->numerify('SAN###'),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->dateTimeBetween('-20 years', 'now')->format('Y-m-d'),
            'status' => $this->faker->randomElement(['aktif', 'nonaktif']),
        ];
    }
}
