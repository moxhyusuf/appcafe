@php
    $isEdit = isset($transaksi);
    $isKasirFullEdit = $isEdit && auth()->user()->role === 'kasir' && $transaksi->status === 'diproses';
    $showFullForm = !$isEdit || $isKasirFullEdit;
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kode Transaksi</label>
        <input type="text" class="form-control text-muted" value="{{ $transaksi->kode ?? $kodeTransaksi }}" readonly>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Kasir / Penanggung Jawab</label>
        <input type="text" class="form-control text-muted" value="{{ $transaksi->user->nama ?? auth()->user()->nama }}" readonly>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="no_meja" class="form-label fw-semibold">No Meja</label>
        @if ($showFullForm)
            <input type="text" name="no_meja" id="no_meja" class="form-control @error('no_meja') is-invalid @enderror" value="{{ old('no_meja', $transaksi->no_meja ?? '') }}" required>
            @error('no_meja')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        @else
            <input type="text" class="form-control text-muted" value="{{ $transaksi->no_meja }}" readonly>
        @endif
    </div>

    <div class="col-md-6 mb-3">
        <label for="nama_pemesan" class="form-label">Nama Pemesan (Opsional)</label>
        @if ($showFullForm)
            <input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control @error('nama_pemesan') is-invalid @enderror" value="{{ old('nama_pemesan', $transaksi->nama_pemesan ?? '') }}">
            @error('nama_pemesan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        @else
            <input type="text" class="form-control text-muted" value="{{ $transaksi->nama_pemesan ?? '-' }}" readonly>
        @endif
    </div>
</div>

@if ($isEdit && !$isKasirFullEdit)
    {{-- Mode status-only: chef/admin memproses status, atau transaksi sudah selesai --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="status" class="form-label fw-semibold">Status Transaksi</label>
            @if (in_array(auth()->user()->role, ['chef', 'admin']) && $transaksi->status === 'diproses')
                <select name="status" id="status" class="form-select border-primary">
                    <option value="diproses" {{ $transaksi->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            @else
                <input type="text" class="form-control" value="{{ ucfirst($transaksi->status) }}" readonly>
                @if ($transaksi->status === 'selesai')
                    <div class="form-text text-muted">* Transaksi yang sudah selesai tidak dapat diubah lagi.</div>
                @else
                    <div class="form-text text-danger">* Hanya Chef atau Admin yang berhak merubah status pesanan.</div>
                @endif
            @endif
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Metode Pembayaran</label>
            <input type="text" class="form-control text-muted text-uppercase" value="{{ $transaksi->metode_bayar }}" readonly>
        </div>
    </div>
@else
    {{-- Mode full form: transaksi baru ATAU kasir mengedit transaksi yang masih diproses --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Status Transaksi</label>
            <input type="text" class="form-control text-success fw-semibold" value="{{ $isEdit ? 'Diproses' : 'Diproses (Default)' }}" readonly>
        </div>

        <div class="col-md-6 mb-3">
            <label for="metode_bayar" class="form-label">Metode Pembayaran</label>
            <select name="metode_bayar" id="metode_bayar" class="form-select @error('metode_bayar') is-invalid @enderror" required>
                <option value="cash" {{ old('metode_bayar', $transaksi->metode_bayar ?? '') == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="qris" {{ old('metode_bayar', $transaksi->metode_bayar ?? '') == 'qris' ? 'selected' : '' }}>QRIS</option>
            </select>
            @error('metode_bayar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row" id="wrapper-bukti-transfer" style="display: none;">
        <div class="col-md-6 mb-3">
            <label for="bukti_transfer" class="form-label fw-semibold">Bukti Transfer QRIS</label>
            <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control @error('bukti_transfer') is-invalid @enderror" accept="image/png, image/jpeg, image/jpg">
            <div class="form-text">
                Format JPG/PNG, maksimal 2MB.
                @if ($isEdit)
                    Kosongkan jika tidak ingin mengganti bukti transfer sebelumnya.
                @endif
            </div>
            @error('bukti_transfer')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror

            @if ($isEdit && $transaksi->bukti_transfer)
                <div class="mt-2">
                    <span class="d-block text-muted mb-1" style="font-size: 12px;">Bukti transfer saat ini:</span>
                    <img src="{{ $transaksi->bukti_transfer_url }}" alt="Bukti Transfer Lama" class="img-thumbnail" style="max-height: 150px;">
                </div>
            @endif

            <img id="preview-bukti" src="#" alt="Preview Bukti Transfer" class="img-thumbnail mt-2" style="max-height: 200px; display: none;">
        </div>
    </div>

    <div class="card border border-light-subtle my-4">
        <div class="card-header bg-light">
            <h6 class="mb-0 fw-semibold">Pilih Menu / Item Pesanan</h6>
        </div>
        <div class="card-body">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Pilih Item Menu</label>
                    <select id="select-menu" class="form-select">
                        <option value="">-- Silakan Pilih Menu --</option>
                        @foreach ($menus as $menu)
                            <option value="{{ $menu->id }}" data-nama="{{ $menu->nama }}" data-harga="{{ $menu->harga }}">
                                {{ $menu->nama }} (Rp {{ number_format($menu->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah (Qty)</label>
                    <input type="number" id="input-qty" class="form-control" value="1" min="1">
                </div>
                <div class="col-md-3">
                    <button type="button" id="btn-tambah-item" class="btn btn-info w-100">
                        <i class="ti ti-plus"></i> Tambah Item
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Menu</th>
                            <th>Harga Satuan</th>
                            <th style="width: 120px;">Qty</th>
                            <th>Subtotal</th>
                            <th style="width: 80px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="item-list">
                        @if ($isKasirFullEdit)
                            @foreach ($transaksi->items as $item)
                                <tr data-menu-id="{{ $item->menu_id }}">
                                    <td>{{ $item->menu->nama }}</td>
                                    <td>Rp {{ number_format($item->menu->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <input type="hidden" name="items[{{ $item->id }}][menu_id]" value="{{ $item->menu_id }}">
                                        <input type="number" name="items[{{ $item->id }}][qty]" class="form-control form-control-sm item-qty text-center" value="{{ $item->qty }}" min="1" data-harga="{{ $item->menu->harga }}">
                                    </td>
                                    <td>
                                        <span class="label-subtotal">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                        <input type="hidden" class="row-subtotal" value="{{ $item->subtotal }}">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger btn-hapus-item"><i class="ti ti-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="total_harga" class="form-label fw-semibold">Total Harga</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="total_harga" id="total_harga" class="form-control fw-bold fs-4 bg-light text-end" value="{{ $transaksi->total_harga ?? 0 }}" readonly>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <label for="jumlah_bayar" class="form-label fw-semibold">Jumlah Bayar</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control fw-bold fs-4 text-end" value="{{ old('jumlah_bayar', $transaksi->jumlah_bayar ?? 0) }}" required>
            </div>
            @error('jumlah_bayar')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="kembalian" class="form-label fw-semibold">Kembalian</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="kembalian" id="kembalian" class="form-control fw-bold fs-4 bg-light text-end text-success" value="{{ $transaksi->kembalian ?? 0 }}" readonly>
            </div>
        </div>
    </div>
@endif
