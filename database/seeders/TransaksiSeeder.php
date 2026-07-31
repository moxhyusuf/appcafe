<?php

namespace Database\Seeders;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $kasirIds = User::where('role', 'kasir')->pluck('id')->toArray();

        if (empty($kasirIds)) return;

        for ($i = 0; $i < 5; $i++) {
            Transaksi::create([
                'user_id' => $faker->randomElement($kasirIds),
                'kode' => 'TRX-' . strtoupper($faker->unique()->bothify('??###')),
                'no_meja' => (string) $faker->numberBetween(1, 20),
                'nama_pemesan' => $faker->boolean(70) ? $faker->firstName() : null,
                'status' => $faker->randomElement(['diproses', 'selesai']),
                'total_harga' => 0,
                'metode_bayar' => $faker->randomElement(['cash', 'qris']),
                'jumlah_bayar' => 0,
                'kembalian' => 0,
            ]);
        }
    }
}
