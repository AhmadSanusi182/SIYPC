<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Akademik\Kelas;
use App\Models\OrangTua;
use App\Models\Alamat;
use App\Models\Akademik\Jenjang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Siswa>
 */
class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'kelas_id' => Kelas::inRandomOrder()->first()?->id ?? Kelas::factory(),
            'orang_tua_id' => OrangTua::factory(),
            'alamat_id' => Alamat::factory(),
            'jenjang_id' => Jenjang::inRandomOrder()->first()?->id ?? Jenjang::factory(),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->dateTimeBetween('-20 years', 'now')->format('Y-m-d'),
            'nama_sekolah_asal' => $this->faker->company() . ' School',
            'nisn' => $this->faker->unique()->numerify('##############'),
            'status' => $this->faker->randomElement(['aktif', 'nonaktif']),
        ];
    }
}
