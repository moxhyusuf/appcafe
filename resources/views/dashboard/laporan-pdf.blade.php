<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header .logo {
            font-size: 18px;
            font-weight: bold;
        }

        .header .sub {
            font-size: 12px;
            margin-top: 2px;
        }

        .header .periode {
            font-size: 10px;
            color: #555;
        }

        .divider {
            border-top: 1px solid #333;
            margin: 10px 0;
        }

        .summary-table {
            width: 100%;
            margin-bottom: 12px;
        }

        .summary-table td {
            padding: 4px 8px;
            border: 1px solid #ccc;
            text-align: center;
        }

        .summary-table .label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            display: block;
        }

        .summary-table .value {
            font-size: 13px;
            font-weight: bold;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #999;
            padding: 5px 6px;
            font-size: 9.5px;
        }

        table.data-table th {
            background-color: #f0f0f0;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .item-detail {
            font-size: 8.5px;
            color: #444;
            margin: 0;
        }

        .footer {
            margin-top: 16px;
            font-size: 9px;
            color: #666;
            text-align: right;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="logo">STORY CAFE</div>
	<div class="sub">Jl. Pahlawan 1, Dukbulu, Leces, Kec. Leces</div>
	<div class="sub">Kabupaten Probolinggo, Jawa Timur 67273</div>
        <div class="sub">{{ $judul }}</div>
        <div class="periode">Periode: {{ $subjudul }}</div>
    </div>

    <div class="divider"></div>

    <table class="summary-table">
        <tr>
            <td style="width: 33.33%;">
                <span class="label">Jumlah Transaksi</span>
                <span class="value">{{ $transaksis->count() }}</span>
            </td>
            <td style="width: 33.33%;">
                <span class="label">Total Pendapatan</span>
                <span class="value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            </td>
            <td style="width: 33.33%;">
                <span class="label">Item Terjual</span>
                <span class="value">{{ $totalItemTerjual }} pcs</span>
            </td>
        </tr>
    </table>

    @if ($transaksis->isEmpty())
        <div class="no-data">Tidak ada transaksi pada periode ini.</div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px;">#</th>
                    <th>Kode Trx</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>No Meja</th>
                    <th>Detail Item</th>
                    <th class="text-center">Metode</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksis as $i => $trx)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $trx->kode }}</td>
                        <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->user->nama ?? '-' }}</td>
                        <td class="text-center">{{ $trx->no_meja }}</td>
                        <td>
                            @foreach ($trx->items as $item)
                                <p class="item-detail">{{ $item->menu->nama ?? '-' }} x{{ $item->qty }}</p>
                            @endforeach
                        </td>
                        <td class="text-center text-uppercase">{{ $trx->metode_bayar }}</td>
                        <td class="text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="7" class="text-right"><strong>Grand Total</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    @endif

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y H:i') }} WIB
    </div>

</body>

</html>
