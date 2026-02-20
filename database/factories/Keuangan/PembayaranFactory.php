<?php

namespace Database\Factories\Keuangan;

use App\Models\Keuangan\Pembayaran;
use App\Models\Keuangan\Tagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Keuangan\Pembayaran>
 */
class PembayaranFactory extends Factory
{
    protected $model = Pembayaran::class;

    public function definition(): array
    {
        return [
            'tagihan_id' => Tagihan::inRandomOrder()->first()?->id ?? Tagihan::factory(),
            'tanggal_bayar' => $this->faker->dateTime(),
            'jumlah_bayar' => $this->faker->numberBetween(100000, 5000000),
            'metode_pembayaran' => $this->faker->randomElement(['transfer_bank', 'tunai', 'cek']),
        ];
    }
}
