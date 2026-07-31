@extends('layouts.app')

@section('title', 'Dashboard')

@push('css')
    <style>
        .icon-box {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-subtitle mb-1 text-muted text-uppercase fs-2">Pendapatan Hari Ini</h6>
                                <h4 class="card-title mb-0 fw-semibold">Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}</h4>
                            </div>
                            <div class="icon-box bg-light-primary text-primary fs-6">
                                <i class="ti ti-wallet fs-7"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-subtitle mb-1 text-muted text-uppercase fs-2">Transaksi Selesai</h6>
                                <h4 class="card-title mb-0 fw-semibold">{{ $transaksiSelesai ?? 0 }} <span class="fs-3 fw-normal text-muted">Trx</span></h4>
                            </div>
                            <div class="icon-box bg-light-success text-success fs-6">
                                <i class="ti ti-circle-check fs-7"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-subtitle mb-1 text-muted text-uppercase fs-2">Pesanan Diproses</h6>
                                <h4 class="card-title mb-0 fw-semibold">{{ $pesananDiproses ?? 0 }} <span class="fs-3 fw-normal text-muted">Antrean</span></h4>
                            </div>
                            <div class="icon-box bg-light-warning text-warning fs-6">
                                <i class="ti ti-loader fs-7"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-subtitle mb-1 text-muted text-uppercase fs-2">Total Menu Cafe</h6>
                                <h4 class="card-title mb-0 fw-semibold">{{ $totalMenu ?? 0 }} <span class="fs-3 fw-normal text-muted">Item</span></h4>
                            </div>
                            <div class="icon-box bg-light-info text-info fs-6">
                                <i class="ti ti-cup fs-7"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title fw-semibold mb-0">Grafik Omset Penjualan (7 Hari Terakhir)</h5>
                        </div>
                        <div style="height: 300px;">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Kategori Terlaris</h5>
                        <div style="height: 220px;" class="d-flex justify-content-center align-items-center">
                            <canvas id="categoryChart"></canvas>
                        </div>
                        <div class="mt-4 d-flex justify-content-center gap-3">
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-primary rounded-circle p-1">&nbsp;</span>
                                <span class="fs-2 text-muted">Makanan ({{ $qtyMakanan ?? 0 }} pcs)</span>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <span class="badge bg-info rounded-circle p-1">&nbsp;</span>
                                <span class="fs-2 text-muted">Minuman ({{ $qtyMinuman ?? 0 }} pcs)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= LAPORAN HARIAN ================= --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="card-title fw-semibold mb-0">Laporan Harian</h5>

                            <form method="GET" action="{{ route('dashboard.index') }}" class="d-flex align-items-center gap-2">
                                <input type="date" name="tanggal" value="{{ $tglHarian->toDateString() }}" class="form-control form-control-sm" style="width: 160px;">
                                <button type="submit" class="btn btn-sm btn-secondary">
                                    <i class="ti ti-filter"></i> Tampilkan
                                </button>
                                <button type="submit" formaction="{{ route('dashboard.laporan.cetak', 'harian') }}" formtarget="_blank" class="btn btn-sm btn-danger">
                                    <i class="ti ti-printer"></i> Cetak PDF
                                </button>
                            </form>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <div class="border rounded p-3 h-100">
                                    <span class="d-block text-muted text-uppercase fs-2">Total Pendapatan</span>
                                    <span class="fw-semibold fs-4">Rp {{ number_format($totalPendapatanHarian, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3 h-100">
                                    <span class="d-block text-muted text-uppercase fs-2">Jumlah Transaksi</span>
                                    <span class="fw-semibold fs-4">{{ $jumlahTransaksiHarian }} Trx</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3 h-100">
                                    <span class="d-block text-muted text-uppercase fs-2">Item Terjual</span>
                                    <span class="fw-semibold fs-4">{{ $itemTerjualHarian }} pcs</span>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode Trx</th>
                                        <th>Kasir</th>
                                        <th>Waktu</th>
                                        <th>Metode</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($transaksiLaporanHarian as $trx)
                                        <tr>
                                            <td>{{ $trx->kode }}</td>
                                            <td>{{ $trx->user->nama ?? '-' }}</td>
                                            <td>{{ $trx->created_at->format('H:i') }}</td>
                                            <td class="text-uppercase">{{ $trx->metode_bayar }}</td>
                                            <td class="text-end">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">Tidak ada transaksi selesai pada tanggal ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= LAPORAN BULANAN ================= --}}
        <div class="row mb-4">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="card-title fw-semibold mb-0">Laporan Bulanan</h5>

                            <form method="GET" action="{{ route('dashboard.index') }}" class="d-flex align-items-center gap-2">
                                <select name="bulan" class="form-select form-select-sm" style="width: 130px;">
                                    @foreach ($daftarBulan as $angka => $nama)
                                        <option value="{{ $angka }}" {{ $bulan == $angka ? 'selected' : '' }}>{{ $nama }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="tahun" value="{{ $tahun }}" class="form-control form-control-sm" style="width: 90px;" min="2000" max="2100">
                                <button type="submit" class="btn btn-sm btn-secondary">
                                    <i class="ti ti-filter"></i> Tampilkan
                                </button>
                                <button type="submit" formaction="{{ route('dashboard.laporan.cetak', 'bulanan') }}" formtarget="_blank" class="btn btn-sm btn-danger">
                                    <i class="ti ti-printer"></i> Cetak PDF
                                </button>
                            </form>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <div class="border rounded p-3 h-100">
                                    <span class="d-block text-muted text-uppercase fs-2">Total Pendapatan</span>
                                    <span class="fw-semibold fs-4">Rp {{ number_format($totalPendapatanBulanan, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3 h-100">
                                    <span class="d-block text-muted text-uppercase fs-2">Jumlah Transaksi</span>
                                    <span class="fw-semibold fs-4">{{ $jumlahTransaksiBulanan }} Trx</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3 h-100">
                                    <span class="d-block text-muted text-uppercase fs-2">Rata-rata/Hari</span>
                                    <span class="fw-semibold fs-4">Rp {{ number_format($rataRataHarianBulanan, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead class="table-light" style="position: sticky; top: 0;">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th class="text-center">Jumlah Trx</th>
                                        <th class="text-end">Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rekapHarianBulanan as $rekap)
                                        <tr class="{{ $rekap['jumlah_transaksi'] == 0 ? 'text-muted' : '' }}">
                                            <td>{{ $rekap['tanggal'] }}</td>
                                            <td class="text-center">{{ $rekap['jumlah_transaksi'] }}</td>
                                            <td class="text-end">Rp {{ number_format($rekap['total'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-3">Menu Terlaris Bulan Ini</h5>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Menu</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Omset</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($menuTerlarisBulanan as $mt)
                                        <tr>
                                            <td>{{ $mt->menu->nama ?? '-' }}</td>
                                            <td class="text-center">{{ $mt->total_qty }}</td>
                                            <td class="text-end">Rp {{ number_format($mt->total_omset, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Belum ada penjualan bulan ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-3">Transaksi Terkini</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="text-dark fs-3 table-light">
                                    <tr>
                                        <th>Kode TRX</th>
                                        <th>Kasir</th>
                                        <th>Waktu</th>
                                        <th>Total Harga</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($transaksiTerbaru ?? [] as $trx)
                                        <tr>
                                            <td><span class="fw-semibold text-primary">{{ $trx->kode }}</span></td>
                                            <td>{{ $trx->user->nama }}</td>
                                            <td>{{ $trx->created_at->diffForHumans() }}</td>
                                            <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                            <td><span class="text-uppercase small fw-bold">{{ $trx->metode_bayar ?? '-' }}</span></td>
                                            <td>
                                                <span class="badge {{ $trx->status == 'selesai' ? 'bg-success' : 'bg-warning' }} rounded-3 fw-semibold text-capitalize">
                                                    {{ $trx->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">Belum ada transaksi hari ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Setup Grafik Lingkaran / Donut Kategori Terlaris
            const ctxCategory = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctxCategory, {
                type: 'doughnut',
                data: {
                    labels: ['Makanan', 'Minuman'],
                    datasets: [{
                        data: [{{ $qtyMakanan ?? 5 }}, {{ $qtyMinuman ?? 5 }}], // Data fallback jika kosong
                        backgroundColor: ['#5d87ff', '#49cedd'],
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    cutout: '75%'
                }
            });

            // 2. Setup Grafik Penjualan Mingguan (Line Chart)
            const ctxSales = document.getElementById('salesChart').getContext('2d');

            // Mengambil data dari Backend Laravel (Default Dummy array jika data belum dioper)
            const labelHari = {!! json_encode($grafikHari ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']) !!};
            const dataOmset = {!! json_encode($grafikOmset ?? [0, 0, 0, 0, 0, 0, 0]) !!};

            new Chart(ctxSales, {
                type: 'line',
                data: {
                    labels: labelHari,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: dataOmset,
                        borderColor: '#5d87ff',
                        backgroundColor: 'rgba(93, 135, 255, 0.1)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 3,
                        pointBackgroundColor: '#5d87ff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
