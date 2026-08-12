<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk_{{ $transaksi->kode }}</title>
    <style>
        @page {
            margin: 0px;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 10px;
            line-height: 1.2;
            padding: 12px 10px;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        .logo {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .address {
            font-size: 8px;
            margin-bottom: 10px;
        }

        .meta-table {
            width: 100%;
            margin-bottom: 5px;
        }

        .meta-table td {
            vertical-align: top;
            font-size: 9px;
        }

        .item-table {
            width: 100%;
            border-collapse: collapse;
        }

        .item-table td {
            padding: 2px 0;
        }

        .item-name {
            font-weight: bold;
            display: block;
        }

        .total-table {
            width: 100%;
            margin-top: 4px;
        }

        .total-table td {
            padding: 1px 0;
        }
    </style>
</head>

<body>

    <!-- Header Cafe (Sesuai format Gambar) -->
    <div class="text-center">
        <div class="logo">STORY CAFE</div>
        <div class="address">
            Jl. Pahlawan 1, Dukbulu, Leces, Kec. Leces,<br>
            Kabupaten Probolinggo, Jawa Timur 67273
        </div>
    </div>

    <!-- Metadata Transaksi -->
    <table class="meta-table">
        <tr>
            <td style="width: 45px;">Tanggal</td>
            <td>: {{ $transaksi->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ $transaksi->user->nama ?? 'Kasir' }}</td>
        </tr>
        <tr>
            <td>No Trx</td>
            <td>: {{ $transaksi->kode }}</td>
        </tr>
        <tr>
            <td>No Meja</td>
            <td>: {{ $transaksi->no_meja }}</td>
        </tr>
        @if ($transaksi->nama_pemesan)
            <tr>
                <td>Pemesan</td>
                <td>: {{ $transaksi->nama_pemesan }}</td>
            </tr>
        @endif
        <tr>
            <td>Metode</td>
            <td>: {{ $transaksi->metode_bayar }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Looping Daftar Item Belanjaan -->
    <table class="item-table">
        <tbody>
            @foreach ($transaksi->items as $item)
                <tr>
                    <td colspan="2">
                        <span class="item-name">{{ $item->menu->nama }}</span>
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 9px; color: #333;">
                        {{ $item->qty }} x {{ number_format($item->subtotal / $item->qty, 0, ',', '.') }}
                    </td>
                    <td class="text-right" style="vertical-align: bottom;">
                        {{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <!-- Bagian Perhitungan Total Akumulasi -->
    <table class="total-table">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">{{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr class="bold">
            <td>Total</td>
            <td class="text-right">{{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-uppercase">Jumlah Bayar</td>
            <td class="text-right">{{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td class="text-right">{{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Footer Struk -->
    <div class="text-center" style="font-size: 8px; margin-top: 8px;">
        ** Supported by story cafe **
    </div>

</body>

</html>
