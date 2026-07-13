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

@if (isset($transaksi))
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="status" class="form-label fw-semibold">Status Transaksi</label>
            @if (in_array(auth()->user()->role, ['chef', 'admin']))
                <select name="status" id="status" class="form-select border-primary">
                    <option value="diproses" {{ $transaksi->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            @else
                <input type="text" class="form-control" value="{{ ucfirst($transaksi->status) }}" readonly>
                <div class="form-text text-danger">* Hanya Chef atau Admin yang berhak merubah status pesanan.</div>
            @endif
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Metode Pembayaran</label>
            <input type="text" class="form-control text-muted text-uppercase" value="{{ $transaksi->metode_bayar }}" readonly>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Status Transaksi</label>
            <input type="text" class="form-control text-success fw-semibold" value="Diproses (Default)" readonly>
        </div>

        <div class="col-md-6 mb-3">
            <label for="metode_bayar" class="form-label">Metode Pembayaran</label>
            <select name="metode_bayar" id="metode_bayar" class="form-select @error('metode_bayar') is-invalid @enderror" required>
                <option value="cash" {{ old('metode_bayar') == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="qris" {{ old('metode_bayar') == 'qris' ? 'selected' : '' }}>QRIS</option>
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
            <div class="form-text">Format JPG/PNG, maksimal 2MB.</div>
            @error('bukti_transfer')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror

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
                <input type="number" name="total_harga" id="total_harga" class="form-control fw-bold fs-4 bg-light text-end" value="0" readonly>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <label for="jumlah_bayar" class="form-label fw-semibold">Jumlah Bayar</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control fw-bold fs-4 text-end" value="{{ old('jumlah_bayar', 0) }}" required>
            </div>
            @error('jumlah_bayar')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="kembalian" class="form-label fw-semibold">Kembalian</label>
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="kembalian" id="kembalian" class="form-control fw-bold fs-4 bg-light text-end text-success" value="0" readonly>
            </div>
        </div>
    </div>
@endif
