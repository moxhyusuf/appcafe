<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Pdf;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('user')->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $menus = Menu::all();
        $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        return view('transaksi.create', compact('menus', 'kodeTransaksi'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'no_meja' => 'required|string|max:255',
            'nama_pemesan' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menu,id',
            'items.*.qty' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:cash,qris',
            'jumlah_bayar' => 'required|integer|min:0',
            'bukti_transfer' => 'required_if:metode_bayar,qris|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $total_harga = 0;
                $itemsData = [];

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

                // Upload bukti transfer jika metode QRIS
                $buktiPath = null;
                if ($request->metode_bayar === 'qris' && $request->hasFile('bukti_transfer')) {
                    $buktiPath = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
                }

                $transaksi = Transaksi::create([
                    'user_id' => Auth::id(),
                    'kode' => 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                    'no_meja' => $request->no_meja,
                    'nama_pemesan' => $request->nama_pemesan,
                    'status' => 'diproses',
                    'total_harga' => $total_harga,
                    'metode_bayar' => $request->metode_bayar,
                    'jumlah_bayar' => $jumlah_bayar,
                    'kembalian' => $kembalian > 0 ? $kembalian : 0,
                    'bukti_transfer' => $buktiPath,
                ]);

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
        $transaksi->load(['user', 'items.menu']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'items.menu']);
        $menus = Menu::all();
        return view('transaksi.edit', compact('transaksi', 'menus'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $user = Auth::user();

        if ($user->role === 'kasir') {
            if ($transaksi->status !== 'diproses') {
                return redirect()->route('transaksi.index')->with('error', 'Transaksi yang sudah selesai tidak dapat diubah lagi.');
            }

            $request->validate([
                'no_meja' => 'required|string|max:255',
                'nama_pemesan' => 'nullable|string|max:255',
                'items' => 'required|array|min:1',
                'items.*.menu_id' => 'required|exists:menu,id',
                'items.*.qty' => 'required|integer|min:1',
                'metode_bayar' => 'required|in:cash,qris',
                'jumlah_bayar' => 'required|integer|min:0',
                'bukti_transfer' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($request->metode_bayar === 'qris' && !$transaksi->bukti_transfer && !$request->hasFile('bukti_transfer')) {
                return redirect()->back()->withInput()->withErrors([
                    'bukti_transfer' => 'Bukti transfer wajib diupload untuk pembayaran QRIS.',
                ]);
            }

            try {
                DB::transaction(function () use ($request, $transaksi) {
                    $total_harga = 0;
                    $itemsData = [];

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

                    $buktiPath = $transaksi->bukti_transfer;

                    if ($request->metode_bayar === 'qris' && $request->hasFile('bukti_transfer')) {
                        if ($buktiPath) {
                            Storage::disk('public')->delete($buktiPath);
                        }
                        $buktiPath = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
                    } elseif ($request->metode_bayar === 'cash' && $buktiPath) {
                        Storage::disk('public')->delete($buktiPath);
                        $buktiPath = null;
                    }

                    $transaksi->update([
                        'no_meja' => $request->no_meja,
                        'nama_pemesan' => $request->nama_pemesan,
                        'total_harga' => $total_harga,
                        'metode_bayar' => $request->metode_bayar,
                        'jumlah_bayar' => $jumlah_bayar,
                        'kembalian' => $kembalian > 0 ? $kembalian : 0,
                        'bukti_transfer' => $buktiPath,
                    ]);

                    $transaksi->items()->delete();
                    foreach ($itemsData as $data) {
                        $transaksi->items()->create($data);
                    }
                });

                return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui!');
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
            }
        }

        if (in_array($user->role, ['chef', 'admin'])) {
            $request->validate([
                'status' => 'required|in:diproses,selesai',
            ]);

            $transaksi->update([
                'status' => $request->status,
            ]);

            return redirect()->route('transaksi.index')->with('success', 'Status transaksi berhasil diperbarui oleh ' . $user->nama);
        }

        return redirect()->route('transaksi.index')->with('error', 'Anda tidak memiliki akses untuk mengubah transaksi ini.');
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            $transaksi->items()->delete();
            $transaksi->delete();
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi berhasil dihapus!'
        ]);
    }

    public function cetak(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'items.menu']);

        $itemCount = $transaksi->items->count();
        $paperWidth = 226.77;
        $paperHeight = 280 + ($itemCount * 35);

        $pdf = Pdf::loadView('transaksi.cetak', compact('transaksi'))
            ->setPaper([0, 0, $paperWidth, $paperHeight], 'portrait');

        return $pdf->stream('Struk-' . $transaksi->kode . '.pdf');
    }
}
