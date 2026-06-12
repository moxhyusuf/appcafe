@extends('layouts.app')

@section('title', 'Detail Menu')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">Detail Menu</h5>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        @if ($menu->gambar)
                            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" class="img-fluid rounded border">
                        @else
                            <div class="border rounded d-flex align-items-center justify-content-center text-muted" style="height: 150px;">
                                Tidak ada gambar
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <table class="table table-borderless w-auto">
                            <tr>
                                <th style="width: 150px;">Nama</th>
                                <td>: {{ $menu->nama }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>:
                                    @php
                                        $badge = $menu->kategori == 'makanan' ? 'bg-success' : 'bg-info';
                                    @endphp
                                    <span class="badge {{ $badge }} text-capitalize">{{ $menu->kategori }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>: {{ $menu->created_at->format('d-m-Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui Pada</th>
                                <td>: {{ $menu->updated_at->format('d-m-Y H:i') }}</td>
                            </tr>
                        </table>

                        <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-warning text-white">
                            <i class="ti ti-edit"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
