@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

        <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-6 col-xxl-3">
                        <div class="card mb-0">
                            <div class="card-body">

                                <div class="text-nowrap logo-img text-center d-block py-3 w-100">
                                    <span class="fw-bold text-primary" style="font-size: 1.8rem; letter-spacing: 2px;">Cafe</span>
                                </div>
                                <p class="text-center text-muted mb-4" style="font-size: 0.85rem;">
                                    Sistem Pemesanan Makanan dan Minuman pada Cafe
                                </p>

                                <hr class="mb-4">

                                {{-- Flash Message --}}
                                @if (session('success'))
                                    <div class="alert alert-success mb-4" role="alert">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                {{-- Form --}}
                                <form action="{{ route('login.authenticate') }}" method="POST">
                                    @csrf

                                    {{-- Username --}}
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" placeholder="Username" value="{{ old('username') }}" autocomplete="username">
                                        @error('username')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Password --}}
                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" autocomplete="current-password">
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Tombol Submit --}}
                                    <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>
                                        Masuk
                                    </button>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
