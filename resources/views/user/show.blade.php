@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">Detail User</h5>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <table class="table table-borderless w-auto">
                    <tr>
                        <th style="width: 150px;">Nama</th>
                        <td>: {{ $user->nama }}</td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>: {{ $user->username }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>:
                            @php
                                $badge = match ($user->role) {
                                    'admin' => 'bg-primary',
                                    'kasir' => 'bg-success',
                                    'chef' => 'bg-warning',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badge }} text-capitalize">{{ $user->role }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>: {{ $user->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diperbarui Pada</th>
                        <td>: {{ $user->updated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </table>

                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning text-white">
                    <i class="ti ti-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
@endsection
