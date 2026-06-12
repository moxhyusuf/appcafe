@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">Edit Menu</h5>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('menu._form')

                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check"></i> Update
                    </button>
                    <a href="{{ route('menu.index') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
