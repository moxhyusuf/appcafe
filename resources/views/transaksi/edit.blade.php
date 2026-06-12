@extends('layouts.app')

@section('title', 'Perbarui Status Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">Update Status Transaksi: <span class="text-primary">{{ $transaksi->kode }}</span></h5>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('transaksi._form')

                    @if (in_array(auth()->user()->role, ['chef', 'admin']))
                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="ti ti-check"></i> Perbarui Status
                        </button>
                    @endif
                    <a href="{{ route('transaksi.index') }}" class="btn btn-light mt-3">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
