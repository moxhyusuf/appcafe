@extends('layouts.app')

@section('title', 'Kelola Transaksi')

@push('css')
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">Riwayat Kasir Transaksi</h5>
                    @if (in_array(auth()->user()->role, ['kasir']))
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Transaksi
                        </a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table id="table-transaksi" class="table table-striped table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Kode</th>
                                <th>No Meja</th>
                                <th>Kasir</th>
                                <th>Total Tagihan</th>
                                <th>Status</th>
                                <th>Metode</th>
                                <th>Waktu</th>
                                <th style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksis as $i => $trx)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td><span class="fw-bold text-dark">{{ $trx->kode }}</span></td>
                                    <td>{{ $trx->no_meja }}</td>
                                    <td>{{ $trx->user->nama ?? '-' }}</td>
                                    <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $trx->status == 'selesai' ? 'bg-success' : 'bg-warning' }} text-capitalize">
                                            {{ $trx->status }}
                                        </span>
                                    </td>
                                    <td><span class="badge bg-secondary text-uppercase">{{ $trx->metode_bayar ?? 'N/A' }}</span></td>
                                    <td>{{ $trx->created_at->format('d/m H:i') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('transaksi.show', $trx->id) }}" class="btn btn-sm btn-info text-white" title="Lihat">
                                                <i class="ti ti-eye"></i>
                                            </a>

                                            @if (in_array(auth()->user()->role, ['chef', 'kasir']) && $trx->status == 'diproses')
                                                <a href="{{ route('transaksi.edit', $trx->id) }}" class="btn btn-sm btn-warning text-white" title="Update Status">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                            @endif

                                            @if (in_array(auth()->user()->role, ['admin']))
                                                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $trx->id }}" title="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#table-transaksi').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                },
                order: [
                    [0, 'desc']
                ]
            });

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    timer: 2000,
                    showConfirmButton: false
                });
            @endif

            $('.btn-delete').on('click', function() {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Hapus Transaksi?',
                    text: "Seluruh data riwayat item belanjaan ikut terhapus!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/transaksi/' + id,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(res) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus!',
                                    text: res.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => location.reload());
                            },
                            error: function() {
                                Swal.fire('Gagal!', 'Terjadi kesalahan hak akses hapus.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
