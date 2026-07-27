@extends('layouts.app')

@section('title', 'Laporan Penjualan - Kasir Take One')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="card mb-4">
    <div class="card-body pb-0">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row align-items-end g-3 mb-3">
            <div class="col-md-3">
                <label class="form-label">Tipe Laporan</label>
                <select class="form-select" name="tipe" id="tipeLaporan" onchange="toggleInputs()">
                    <option value="harian" {{ $tipe == 'harian' ? 'selected' : '' }}>Harian</option>
                    <option value="bulanan" {{ $tipe == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="rentang" {{ $tipe == 'rentang' ? 'selected' : '' }}>Rentang Tanggal</option>
                </select>
            </div>
            
            <div class="col-md-4" id="inputHarian" style="display: {{ $tipe == 'harian' ? 'block' : 'none' }};">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" value="{{ $tanggal }}">
            </div>
            
            <div class="col-md-4" id="inputBulanan" style="display: {{ $tipe == 'bulanan' ? 'block' : 'none' }};">
                <label class="form-label">Bulan</label>
                <input type="month" class="form-control" name="bulan" value="{{ $bulan }}">
            </div>
            
            <div class="col-md-3" id="inputRentangDari" style="display: {{ $tipe == 'rentang' ? 'block' : 'none' }};">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" name="dari" value="{{ $dari }}">
            </div>
            <div class="col-md-3" id="inputRentangSampai" style="display: {{ $tipe == 'rentang' ? 'block' : 'none' }};">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" name="sampai" value="{{ $sampai }}">
            </div>

            <div class="col-md-auto ms-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tampilkan</button>
                <a href="{{ route('admin.laporan.cetak', request()->all()) }}" target="_blank" class="btn btn-success">
                    <i class="bi bi-printer me-1"></i>Cetak PDF
                </a>
            </div>
        </form>
    </div>
</div>

<h5 class="mb-3 text-center fw-bold">{{ $judul }}</h5>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Total Transaksi</h6>
                <h3 class="mb-0 fw-bold">{{ $jumlahTransaksi }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Total Pendapatan</h6>
                <h3 class="mb-0 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Pembayaran Terbanyak</h6>
                @php
                    $metodeTerbanyak = '-';
                    $jmlTerbanyak = 0;
                    foreach($metodePembayaran as $metode => $jml) {
                        if($jml > $jmlTerbanyak) {
                            $jmlTerbanyak = $jml;
                            $metodeTerbanyak = strtoupper($metode);
                        }
                    }
                @endphp
                <h3 class="mb-0 fw-bold">{{ $metodeTerbanyak }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-success">Daftar Transaksi</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th>Tanggal</th>
                                <th>No. Transaksi</th>
                                <th>Kasir</th>
                                <th>Metode</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $t)
                            <tr>
                                <td>{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                                <td>{{ $t->nomor_transaksi }}</td>
                                <td>{{ $t->pengguna->nama ?? '-' }}</td>
                                <td>{{ strtoupper($t->metode_pembayaran) }}</td>
                                <td class="fw-semibold">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Tidak ada data transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-success">Top 5 Produk Terlaris</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($produkTerlaris as $pt)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>{{ $loop->iteration }}. {{ $pt->nama_produk }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $pt->total_terjual }} terjual</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted px-0">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleInputs() {
        const tipe = document.getElementById('tipeLaporan').value;
        document.getElementById('inputHarian').style.display = tipe === 'harian' ? 'block' : 'none';
        document.getElementById('inputBulanan').style.display = tipe === 'bulanan' ? 'block' : 'none';
        document.getElementById('inputRentangDari').style.display = tipe === 'rentang' ? 'block' : 'none';
        document.getElementById('inputRentangSampai').style.display = tipe === 'rentang' ? 'block' : 'none';
    }
</script>
@endpush
