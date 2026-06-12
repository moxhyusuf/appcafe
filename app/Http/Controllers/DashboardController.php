<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Metrik Utama Kartu Atas
        $pendapatanHariIni = Transaksi::where('status', 'selesai')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_harga');

        $transaksiSelesai = Transaksi::where('status', 'selesai')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $pesananDiproses = Transaksi::where('status', 'diproses')->count();
        $totalMenu = Menu::count();

        // 2. Data Grafik Kategori Terlaris (Makanan vs Minuman)
        $qtyMakanan = TransaksiItem::whereHas('menu', function ($q) {
            $q->where('kategori', 'makanan');
        })->sum('qty');

        $qtyMinuman = TransaksiItem::whereHas('menu', function ($q) {
            $q->where('kategori', 'minuman');
        })->sum('qty');

        // 3. Tabel Transaksi Terbaru (Limit 5 item)
        $transaksiTerbaru = Transaksi::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // 4. Data Line Chart Penjualan (7 Hari Terakhir)
        $grafikHari = [];
        $grafikOmset = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $grafikHari[] = $date->isoFormat('dddd'); // Format nama hari lokal (Senin, Selasa, dll)

            $omset = Transaksi::where('status', 'selesai')
                ->whereDate('created_at', $date)
                ->sum('total_harga');
            $grafikOmset[] = $omset;
        }

        return view('dashboard.index', compact(
            'pendapatanHariIni',
            'transaksiSelesai',
            'pesananDiproses',
            'totalMenu',
            'qtyMakanan',
            'qtyMinuman',
            'transaksiTerbaru',
            'grafikHari',
            'grafikOmset'
        ));
    }
}
