<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaksi->nomor_transaksi }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', Courier, monospace;
        }

        body {
            background: #f4f6f9;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .receipt-container {
            background: #fff;
            width: 300px;
            padding: 20px 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
        
        .header { margin-bottom: 15px; }
        .header h3 { font-size: 1.2rem; margin-bottom: 5px; }
        .header p { font-size: 0.8rem; color: #555; }

        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .info {
            font-size: 0.8rem;
            margin-bottom: 10px;
        }

        .info table { width: 100%; }
        .info table td { padding: 2px 0; }

        .items {
            font-size: 0.8rem;
            margin-bottom: 10px;
        }

        .item { margin-bottom: 8px; }
        .item-name { display: block; font-weight: bold; }
        .item-details { display: flex; justify-content: space-between; }
        .item-meta { color: #555; font-size: 0.75rem; padding-left: 10px;}

        .summary { font-size: 0.8rem; }
        .summary table { width: 100%; }
        .summary table td { padding: 3px 0; }
        .summary .total { font-size: 0.9rem; font-weight: bold; border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 5px 0;}

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 0.8rem;
        }

        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
        }

        .btn-print {
            padding: 10px 20px;
            background: #198754;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            font-weight: bold;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .receipt-container { box-shadow: none; width: 100%; max-width: 300px; padding: 0; margin: 0 auto;}
            .no-print { display: none; }
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak Struk</button>
    </div>

    <div class="receipt-container">
        <div class="header text-center">
            <h3>KASIR TAKE ONE</h3>
            <p>Jl. Contoh Jalan No. 123, Kota</p>
            <p>Telp: 08123456789</p>
        </div>

        <div class="divider"></div>

        <div class="info">
            <table>
                <tr>
                    <td>Tgl</td>
                    <td>: {{ $transaksi->tanggal_transaksi->format('d/m/y H:i') }}</td>
                </tr>
                <tr>
                    <td>Trx</td>
                    <td>: {{ $transaksi->nomor_transaksi }}</td>
                </tr>
                <tr>
                    <td>Ksr</td>
                    <td>: {{ $transaksi->pengguna->nama ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="divider"></div>

        <div class="items">
            @foreach($transaksi->detailTransaksi as $detail)
            <div class="item">
                <span class="item-name">{{ $detail->nama_produk }}</span>
                <div class="item-meta">
                    Ukr: {{ $detail->nama_ukuran }} <br>
                    @if($detail->toppings->count() > 0)
                        Top: {{ $detail->toppings->pluck('nama_topping')->implode(', ') }}
                    @endif
                </div>
                <div class="item-details">
                    <span>{{ $detail->jumlah }}x {{ number_format($detail->subtotal / $detail->jumlah, 0, ',', '.') }}</span>
                    <span>{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="summary">
            <table>
                <tr class="total">
                    <td>TOTAL</td>
                    <td class="text-right">{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>METODE</td>
                    <td class="text-right">{{ strtoupper($transaksi->metode_pembayaran) }}</td>
                </tr>
                @if($transaksi->metode_pembayaran === 'cash')
                <tr>
                    <td>TUNAI</td>
                    <td class="text-right">{{ number_format($transaksi->nominal_bayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>KEMBALI</td>
                    <td class="text-right">{{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
                </tr>
                @endif
            </table>
        </div>

        <div class="divider"></div>

        <div class="footer">
            <p>Terima Kasih</p>
            <p>Atas Kunjungan Anda</p>
        </div>
    </div>

</body>
</html>
