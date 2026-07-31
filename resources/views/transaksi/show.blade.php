@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">Rincian Transaksi #{{ $transaksi->kode }}</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('transaksi.cetak', $transaksi->id) }}" class="btn btn-primary" target="_blank">
                            <i class="ti ti-printer"></i> Cetak Struk
                        </a>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless w-auto">
                            <tr>
                                <th style="width: 160px;">Kode Transaksi</th>
                                <td>: <span class="fw-bold text-dark">{{ $transaksi->kode }}</span></td>
                            </tr>
                            <tr>
                                <th>Kasir Pembuat</th>
                                <td>: {{ $transaksi->user->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>No Meja</th>
                                <td>: {{ $transaksi->no_meja }}</td>
                            </tr>
                            <tr>
                                <th>Nama Pemesan</th>
                                <td>: {{ $transaksi->nama_pemesan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Waktu Order</th>
                                <td>: {{ $transaksi->created_at->format('d M Y H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <th>Status Pesanan</th>
                                <td>:
                                    <span class="badge {{ $transaksi->status == 'selesai' ? 'bg-success' : 'bg-warning' }} text-capitalize">
                                        {{ $transaksi->status }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <div class="card bg-light-subtle shadow-none border h-100">
                            <div class="card-body">
                                <h6 class="fw-semibold mb-3">Ikhtisar Pembayaran ({{ \strtoupper($transaksi->metode_bayar) }})</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Total Tagihan:</span>
                                    <span class="fw-bold text-dark">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Dibayar:</span>
                                    <span class="text-dark">Rp {{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">Kembalian:</span>
                                    <span class="fw-bold text-success">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                                </div>

                                @if ($transaksi->metode_bayar === 'qris')
                                    <hr class="my-2">
                                    <div>
                                        <span class="text-muted d-block mb-2">Bukti Transfer:</span>
                                        @if ($transaksi->bukti_transfer)
                                            <a href="{{ $transaksi->bukti_transfer_url }}" target="_blank">
                                                <img src="{{ $transaksi->bukti_transfer_url }}" alt="Bukti Transfer QRIS" class="img-thumbnail" style="max-height: 220px; cursor: zoom-in;">
                                            </a>
                                            <div class="form-text">Klik gambar untuk memperbesar di tab baru.</div>
                                        @else
                                            <span class="badge bg-danger">Belum ada bukti transfer</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-2">
                    <h6 class="fw-semibold mb-3"><i class="ti ti-list"></i> Item Makanan & Minuman</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Nama Menu</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-center" style="width: 100px;">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->items as $idx => $item)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $item->menu->nama }}</td>
                                        <td class="text-end">Rp {{ number_format($item->menu->harga, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $item->qty }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if (in_array(auth()->user()->role, ['chef', 'admin']) && $transaksi->status == 'diproses')
                    <div class="mt-4">
                        <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning text-white">
                            <i class="ti ti-edit"></i> Proses Status di Dapur
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
