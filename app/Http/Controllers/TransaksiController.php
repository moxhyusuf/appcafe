<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Pdf; // Facade dompdf yang sudah benar

class TransaksiController extends Controller
{
    public function index()
    {
        // Memuat relasi kasir (user) agar efisien
        $transaksis = Transaksi::with('user')->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        // Ambil semua menu untuk dipilih di view transaksi_item
        $menus = Menu::all();
        // Generate kode unik otomatis
        $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        return view('transaksi.create', compact('menus', 'kodeTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menu,id',
            'items.*.qty' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:cash,qris',
            'jumlah_bayar' => 'required|integer|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $total_harga = 0;
                $itemsData = [];

                // Hitung total dan subtotal di backend demi keamanan data harga
                foreach ($request->items as $item) {
                    $menu = Menu::findOrFail($item['menu_id']);
                    $subtotal = $menu->harga * $item['qty'];
                    $total_harga += $subtotal;

                    $itemsData[] = [
                        'menu_id' => $menu->id,
                        'qty' => $item['qty'],
                        'subtotal' => $subtotal,
                    ];
                }

                $jumlah_bayar = $request->jumlah_bayar;
                $kembalian = $jumlah_bayar - $total_harga;

                // 1. Simpan ke tabel induk (transaksi)
                $transaksi = Transaksi::create([
                    'user_id' => Auth::id(),
                    'kode' => 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                    'status' => 'diproses',
                    'total_harga' => $total_harga,
                    'metode_bayar' => $request->metode_bayar,
                    'jumlah_bayar' => $jumlah_bayar,
                    'kembalian' => $kembalian > 0 ? $kembalian : 0,
                ]);

                // 2. Simpan detail item ke tabel anak (transaksi_item)
                foreach ($itemsData as $data) {
                    $transaksi->items()->create($data);
                }
            });

            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }

    public function show(Transaksi $transaksi)
    {
        // Load item berserta data menu terkait
        $transaksi->load(['user', 'items.menu']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'items.menu']);
        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        // Validasi hak akses role Chef atau Admin untuk mengganti status
        if (!in_array(Auth::user()->role, ['chef', 'admin'])) {
            return redirect()->route('transaksi.index')->with('error', 'Anda tidak memiliki akses untuk mengubah status transaksi.');
        }

        $request->validate([
            'status' => 'required|in:diproses,selesai',
        ]);

        $transaksi->update([
            'status' => $request->status
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Status transaksi berhasil diperbarui oleh ' . Auth::user()->nama);
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            $transaksi->items()->delete(); // Soft delete item detailnya dahulu
            $transaksi->delete(); // Soft delete data induk
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi berhasil dihapus!'
        ]);
    }

    public function cetak(Transaksi $transaksi)
    {
        // Load relasi kasir dan item pesanan beserta nama menunya
        $transaksi->load(['user', 'items.menu']);

        // Menghitung tinggi kertas dinamis (80mm width = 226.77 points)
        $itemCount = $transaksi->items->count();
        $paperWidth = 226.77;
        $paperHeight = 280 + ($itemCount * 35);

        // Generate PDF menggunakan view khusus struk
        $pdf = Pdf::loadView('transaksi.cetak', compact('transaksi'))
            ->setPaper([0, 0, $paperWidth, $paperHeight], 'portrait');

        // Alihkan langsung untuk stream/buka di browser
        return $pdf->stream('Struk-' . $transaksi->kode . '.pdf');
    }
}
