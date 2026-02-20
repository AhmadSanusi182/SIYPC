<?php

namespace Database\Factories;

use App\Models\OrangTua;
use App\Models\User;
use App\Models\Alamat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrangTua>
 */
class OrangTuaFactory extends Factory
{
    protected $model = OrangTua::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'alamat_id' => Alamat::factory(),
            'nama_ayah' => $this->faker->name('male'),
            'nama_ibu' => $this->faker->name('female'),
            'pekerjaan_ayah' => $this->faker->jobTitle(),
            'pekerjaan_ibu' => $this->faker->jobTitle(),
            'no_telepon' => $this->faker->phoneNumber(),
        ];
    }
}
