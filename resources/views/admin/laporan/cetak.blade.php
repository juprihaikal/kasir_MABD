<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak {{ $judul }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0 0;
        }
        .summary-box {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f5f5f5;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer;">Print Laporan</button>
    </div>

    <div class="header">
        <h2>KASIR TAKE ONE</h2>
        <p>{{ $judul }}</p>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="summary-box">
        <div>
            <strong>Total Transaksi:</strong> <br>
            {{ $jumlahTransaksi }}
        </div>
        <div>
            <strong>Total Pendapatan:</strong> <br>
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </div>
        <div>
            <strong>Metode Pembayaran:</strong> <br>
            @foreach($metodePembayaran as $m => $j)
                {{ strtoupper($m) }}: {{ $j }}<br>
            @endforeach
        </div>
    </div>

    <h4>Daftar Transaksi</h4>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="15%">No. Trx</th>
                <th width="15%">Kasir</th>
                <th width="10%">Metode</th>
                <th width="20%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $t)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                <td>{{ $t->nomor_transaksi }}</td>
                <td>{{ $t->pengguna->nama ?? '-' }}</td>
                <td class="text-center">{{ strtoupper($t->metode_pembayaran) }}</td>
                <td class="text-right">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
            <tr>
                <th colspan="5" class="text-right">Total Pendapatan:</th>
                <th class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    @if($produkTerlaris->count() > 0)
    <h4>Produk Terlaris</h4>
    <table style="width: 50%;">
        <thead>
            <tr>
                <th width="10%">No</th>
                <th>Nama Produk</th>
                <th width="20%" class="text-center">Terjual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produkTerlaris as $pt)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $pt->nama_produk }}</td>
                <td class="text-center">{{ $pt->total_terjual }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</body>
</html>
