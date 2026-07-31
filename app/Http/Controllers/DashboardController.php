<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ================= RINGKASAN HARI INI (CARD ATAS) =================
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

        // ================= LAPORAN HARIAN (BISA PILIH TANGGAL) =================
        $tanggalHarian = $request->input('tanggal', Carbon::today()->toDateString());
        $tglHarian = Carbon::parse($tanggalHarian);

        $transaksiLaporanHarian = Transaksi::with('user')
            ->where('status', 'selesai')
            ->whereDate('created_at', $tglHarian)
            ->orderBy('created_at')
            ->get();

        $totalPendapatanHarian = $transaksiLaporanHarian->sum('total_harga');
        $jumlahTransaksiHarian = $transaksiLaporanHarian->count();

        $itemTerjualHarian = TransaksiItem::whereHas('transaksi', function ($q) use ($tglHarian) {
            $q->where('status', 'selesai')->whereDate('created_at', $tglHarian);
        })->sum('qty');

        // ================= LAPORAN BULANAN (BISA PILIH BULAN & TAHUN) =================
        $bulan = (int) $request->input('bulan', Carbon::now()->month);
        $tahun = (int) $request->input('tahun', Carbon::now()->year);
        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $akhirBulan = (clone $awalBulan)->endOfMonth();

        $transaksiBulanan = Transaksi::where('status', 'selesai')
            ->whereBetween('created_at', [$awalBulan, $akhirBulan])
            ->get();

        $totalPendapatanBulanan = $transaksiBulanan->sum('total_harga');
        $jumlahTransaksiBulanan = $transaksiBulanan->count();
        $rataRataHarianBulanan = $awalBulan->daysInMonth > 0
            ? round($totalPendapatanBulanan / $awalBulan->daysInMonth)
            : 0;

        // Rekap pendapatan per-hari selama sebulan (untuk tabel laporan bulanan)
        $rekapHarianBulanan = [];
        for ($d = 1; $d <= $awalBulan->daysInMonth; $d++) {
            $tgl = Carbon::createFromDate($tahun, $bulan, $d);
            $trxHariIni = $transaksiBulanan->filter(fn($t) => $t->created_at->isSameDay($tgl));

            $rekapHarianBulanan[] = [
                'tanggal' => $tgl->translatedFormat('d M Y'),
                'jumlah_transaksi' => $trxHariIni->count(),
                'total' => $trxHariIni->sum('total_harga'),
            ];
        }

        // Menu terlaris selama bulan yang dipilih
        $menuTerlarisBulanan = TransaksiItem::whereHas('transaksi', function ($q) use ($awalBulan, $akhirBulan) {
            $q->where('status', 'selesai')->whereBetween('created_at', [$awalBulan, $akhirBulan]);
        })
            ->select('menu_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_omset'))
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->with('menu')
            ->take(5)
            ->get();

        $daftarBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return view('dashboard.index', compact(
            'pendapatanHariIni',
            'transaksiSelesai',
            'pesananDiproses',
            'totalMenu',
            'qtyMakanan',
            'qtyMinuman',
            'transaksiTerbaru',
            'grafikHari',
            'grafikOmset',
            'tglHarian',
            'transaksiLaporanHarian',
            'totalPendapatanHarian',
            'jumlahTransaksiHarian',
            'itemTerjualHarian',
            'bulan',
            'tahun',
            'daftarBulan',
            'totalPendapatanBulanan',
            'jumlahTransaksiBulanan',
            'rataRataHarianBulanan',
            'rekapHarianBulanan',
            'menuTerlarisBulanan'
        ));
    }

    public function cetakLaporan(Request $request, string $tipe)
    {
        if ($tipe === 'harian') {
            $tanggal = Carbon::parse($request->input('tanggal', Carbon::today()->toDateString()));

            $transaksis = Transaksi::with(['user', 'items.menu'])
                ->where('status', 'selesai')
                ->whereDate('created_at', $tanggal)
                ->orderBy('created_at')
                ->get();

            $judul = 'Laporan Transaksi Harian';
            $subjudul = $tanggal->translatedFormat('d F Y');
            $namaFile = 'Laporan-Harian-' . $tanggal->format('Ymd') . '.pdf';
        } elseif ($tipe === 'bulanan') {
            $bulan = (int) $request->input('bulan', Carbon::now()->month);
            $tahun = (int) $request->input('tahun', Carbon::now()->year);
            $awal = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
            $akhir = (clone $awal)->endOfMonth();

            $transaksis = Transaksi::with(['user', 'items.menu'])
                ->where('status', 'selesai')
                ->whereBetween('created_at', [$awal, $akhir])
                ->orderBy('created_at')
                ->get();

            $judul = 'Laporan Transaksi Bulanan';
            $subjudul = $awal->translatedFormat('F Y');
            $namaFile = 'Laporan-Bulanan-' . $awal->format('Ym') . '.pdf';
        } else {
            abort(404);
        }

        $totalPendapatan = $transaksis->sum('total_harga');
        $totalItemTerjual = $transaksis->sum(fn($t) => $t->items->sum('qty'));

        $pdf = Pdf::loadView('dashboard.laporan-pdf', compact(
            'transaksis',
            'judul',
            'subjudul',
            'totalPendapatan',
            'totalItemTerjual'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream($namaFile);
    }
}
