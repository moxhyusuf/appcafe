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
        $pendapatanHariIni = Transaksi::where('status', 'selesai')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_harga');

        $transaksiSelesai = Transaksi::where('status', 'selesai')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $pesananDiproses = Transaksi::where('status', 'diproses')->count();
        $totalMenu = Menu::count();

        $qtyMakanan = TransaksiItem::whereHas('menu', function ($q) {
            $q->where('kategori', 'makanan');
        })->sum('qty');

        $qtyMinuman = TransaksiItem::whereHas('menu', function ($q) {
            $q->where('kategori', 'minuman');
        })->sum('qty');

        $transaksiTerbaru = Transaksi::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $grafikHari = [];
        $grafikOmset = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $grafikHari[] = $date->isoFormat('dddd');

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
