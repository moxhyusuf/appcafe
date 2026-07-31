@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">
                        @if (auth()->user()->role === 'kasir' && $transaksi->status === 'diproses')
                            Edit Transaksi: <span class="text-primary">{{ $transaksi->kode }}</span>
                        @else
                            Update Status Transaksi: <span class="text-primary">{{ $transaksi->kode }}</span>
                        @endif
                    </h5>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" id="form-transaksi" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('transaksi._form')

                    @if (auth()->user()->role === 'kasir' && $transaksi->status === 'diproses')
                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="ti ti-check"></i> Simpan Perubahan
                        </button>
                    @elseif (in_array(auth()->user()->role, ['chef', 'admin']) && $transaksi->status === 'diproses')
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

@push('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (auth()->user()->role === 'kasir' && $transaksi->status === 'diproses')
        <script>
            $(document).ready(function() {
                let itemCounter = 0;
                const buktiSebelumnyaAda = {{ $transaksi->bukti_transfer ? 'true' : 'false' }};

                function toggleBuktiTransfer() {
                    let metode = $('#metode_bayar').val();
                    if (metode === 'qris') {
                        $('#wrapper-bukti-transfer').slideDown();
                    } else {
                        $('#wrapper-bukti-transfer').slideUp();
                        $('#bukti_transfer').val('');
                        $('#preview-bukti').hide().attr('src', '#');
                    }
                }

                $('#metode_bayar').on('change', toggleBuktiTransfer);
                toggleBuktiTransfer(); // jalankan saat load

                // Preview gambar bukti transfer baru
                $('#bukti_transfer').on('change', function(e) {
                    let file = e.target.files[0];
                    if (file) {
                        let reader = new FileReader();
                        reader.onload = function(event) {
                            $('#preview-bukti').attr('src', event.target.result).show();
                        };
                        reader.readAsDataURL(file);
                    }
                });

                function formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID').format(angka);
                }

                // Hitung ulang Grand Total dan Kembalian secara real-time
                function hitungGrandTotal() {
                    let totalHarga = 0;
                    $('.row-subtotal').each(function() {
                        totalHarga += parseInt($(this).val()) || 0;
                    });
                    $('#total_harga').val(totalHarga);

                    let jumlahBayar = parseInt($('#jumlah_bayar').val()) || 0;
                    let kembalian = jumlahBayar - totalHarga;
                    $('#kembalian').val(kembalian > 0 ? kembalian : 0);
                }

                // Tambah item baru ke tabel
                $('#btn-tambah-item').on('click', function() {
                    let selectMenu = $('#select-menu option:selected');
                    let menuId = selectMenu.val();
                    let menuNama = selectMenu.data('nama');
                    let menuHarga = parseInt(selectMenu.data('harga'));
                    let qty = parseInt($('#input-qty').val()) || 1;

                    if (!menuId) {
                        Swal.fire('Perhatian', 'Silakan pilih menu makanan/minuman terlebih dahulu.', 'warning');
                        return;
                    }

                    let existingRow = $(`#item-list tr[data-menu-id="${menuId}"]`);
                    if (existingRow.length > 0) {
                        let inputQty = existingRow.find('.item-qty');
                        let newQty = parseInt(inputQty.val()) + qty;
                        inputQty.val(newQty).trigger('change');
                    } else {
                        let subtotal = menuHarga * qty;
                        // Prefix "new_" agar key array tidak bentrok dengan id item lama milik transaksi ini
                        let key = 'new_' + itemCounter;
                        let htmlRow = `
                        <tr data-menu-id="${menuId}">
                            <td>${menuNama}</td>
                            <td>Rp ${formatRupiah(menuHarga)}</td>
                            <td>
                                <input type="hidden" name="items[${key}][menu_id]" value="${menuId}">
                                <input type="number" name="items[${key}][qty]" class="form-control form-control-sm item-qty text-center" value="${qty}" min="1" data-harga="${menuHarga}">
                            </td>
                            <td>
                                <span class="label-subtotal">Rp ${formatRupiah(subtotal)}</span>
                                <input type="hidden" class="row-subtotal" value="${subtotal}">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-danger btn-hapus-item"><i class="ti ti-trash"></i></button>
                            </td>
                        </tr>
                    `;
                        $('#item-list').append(htmlRow);
                        itemCounter++;
                    }

                    $('#select-menu').val('').trigger('change');
                    $('#input-qty').val(1);
                    hitungGrandTotal();
                });

                // Ubah qty item secara manual
                $(document).on('change input', '.item-qty', function() {
                    let qty = parseInt($(this).val()) || 1;
                    if (qty < 1) {
                        $(this).val(1);
                        qty = 1;
                    }

                    let harga = parseInt($(this).data('harga'));
                    let subtotal = harga * qty;

                    let tr = $(this).closest('tr');
                    tr.find('.label-subtotal').text('Rp ' + formatRupiah(subtotal));
                    tr.find('.row-subtotal').val(subtotal);

                    hitungGrandTotal();
                });

                // Hapus baris item
                $(document).on('click', '.btn-hapus-item', function() {
                    $(this).closest('tr').remove();
                    hitungGrandTotal();
                });

                $('#jumlah_bayar').on('input', function() {
                    hitungGrandTotal();
                });

                // Hitung ulang saat halaman baru dimuat (data item lama sudah terisi)
                hitungGrandTotal();

                // Validasi sebelum submit
                $('#form-transaksi').on('submit', function(e) {
                    let adaFileBaru = $('#bukti_transfer')[0].files.length > 0;
                    if ($('#metode_bayar').val() === 'qris' && !adaFileBaru && !buktiSebelumnyaAda) {
                        e.preventDefault();
                        Swal.fire('Bukti Transfer Wajib', 'Silakan upload bukti transfer untuk pembayaran QRIS.', 'warning');
                        return false;
                    }
                    if ($('#item-list tr').length === 0) {
                        e.preventDefault();
                        Swal.fire('Gagal menyimpan', 'Item pesanan tidak boleh kosong!', 'error');
                        return false;
                    }

                    let total = parseInt($('#total_harga').val()) || 0;
                    let bayar = parseInt($('#jumlah_bayar').val()) || 0;

                    if (bayar < total) {
                        e.preventDefault();
                        Swal.fire('Uang Kurang', 'Jumlah bayar tidak boleh kurang dari total harga belanja.', 'warning');
                        return false;
                    }
                });
            });
        </script>
    @endif
@endpush
