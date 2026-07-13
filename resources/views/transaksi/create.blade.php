@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-semibold mb-0">Tambah Transaksi</h5>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('transaksi.store') }}" method="POST" id="form-transaksi" enctype="multipart/form-data">
                    @csrf
                    @include('transaksi._form')

                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="ti ti-check"></i> Simpan Transaksi
                    </button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-light mt-3">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            let itemIndex = 0;
            // Toggle input bukti transfer berdasarkan metode bayar
            function toggleBuktiTransfer() {
                let metode = $('#metode_bayar').val();
                if (metode === 'qris') {
                    $('#wrapper-bukti-transfer').slideDown();
                    $('#bukti_transfer').prop('required', true);
                } else {
                    $('#wrapper-bukti-transfer').slideUp();
                    $('#bukti_transfer').prop('required', false).val('');
                    $('#preview-bukti').hide().attr('src', '#');
                }
            }

            $('#metode_bayar').on('change', toggleBuktiTransfer);
            toggleBuktiTransfer(); // jalankan saat load (misal karena old() input)

            // Preview gambar bukti transfer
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

            // Event Klik Tambah Item Menu ke Tabel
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

                // Cek apakah item tersebut sudah dimasukkan sebelumnya
                let existingRow = $(`#item-list tr[data-menu-id="${menuId}"]`);
                if (existingRow.length > 0) {
                    let inputQty = existingRow.find('.item-qty');
                    let newQty = parseInt(inputQty.val()) + qty;
                    inputQty.val(newQty).trigger('change');
                } else {
                    let subtotal = menuHarga * qty;
                    let htmlRow = `
                    <tr data-menu-id="${menuId}">
                        <td>${menuNama}</td>
                        <td>Rp ${formatRupiah(menuHarga)}</td>
                        <td>
                            <input type="hidden" name="items[${itemIndex}][menu_id]" value="${menuId}">
                            <input type="number" name="items[${itemIndex}][qty]" class="form-control form-control-sm item-qty text-center" value="${qty}" min="1" data-harga="${menuHarga}">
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
                    itemIndex++;
                }

                // Reset Form Pilihan Item
                $('#select-menu').val('').trigger('change');
                $('#input-qty').val(1);
                hitungGrandTotal();
            });

            // Event ketika Qty di dalam tabel diubah manual oleh Kasir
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

            // Event Hapus baris belanjaan
            $(document).on('click', '.btn-hapus-item', function() {
                $(this).closest('tr').remove();
                hitungGrandTotal();
            });

            // Event Ketik jumlah bayar
            $('#jumlah_bayar').on('input', function() {
                hitungGrandTotal();
            });

            // Validasi pengisian sebelum form di-submit ke controller
            $('#form-transaksi').on('submit', function(e) {
                if ($('#metode_bayar').val() === 'qris' && $('#bukti_transfer')[0].files.length === 0) {
                    e.preventDefault();
                    Swal.fire('Bukti Transfer Wajib', 'Silakan upload bukti transfer untuk pembayaran QRIS.', 'warning');
                    return false;
                }
                if ($('#item-list tr').length === 0) {
                    e.preventDefault();
                    Swal.fire('Gagal menyimpan', 'Belum ada item pesanan yang ditambahkan!', 'error');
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
@endpush
