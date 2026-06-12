<?php

namespace Database\Seeders;

use App\Models\TransaksiItem;
use App\Models\Transaksi;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class TransaksiItemSeeder extends Seeder
{
    public function run(): void
    {
        $transaksiList = Transaksi::all();
        $menuList = Menu::all();

        if ($transaksiList->isEmpty() || $menuList->isEmpty()) return;

        foreach ($transaksiList as $transaksi) {
            $totalHargaTransaksi = 0;

            // Setiap transaksi membeli 1 sampai 3 jenis menu acak
            $jumlahItem = rand(1, 3);

            for ($i = 0; $i < $jumlahItem; $i++) {
                $menu = $menuList->random();
                $qty = rand(1, 3);
                $subtotal = $menu->harga * $qty;
                $totalHargaTransaksi += $subtotal;

                TransaksiItem::create([
                    'transaksi_id' => $transaksi->id,
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            // Update data total harga, jumlah bayar, dan kembalian di tabel transaksi utama
            $jumlahBayar = $transaksi->metode_bayar === 'qris' ? $totalHargaTransaksi : (ceil($totalHargaTransaksi / 50000) * 50000);
            $kembalian = $jumlahBayar - $totalHargaTransaksi;

            $transaksi->update([
                'total_harga' => $totalHargaTransaksi,
                'jumlah_bayar' => $transaksi->status === 'selesai' ? $jumlahBayar : null,
                'kembalian' => $transaksi->status === 'selesai' ? $kembalian : null,
            ]);
        }
    }
}
