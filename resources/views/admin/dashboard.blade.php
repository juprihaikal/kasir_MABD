@extends('layouts.app')

@section('title', 'Dashboard Admin - Kasir Take One')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #198754, #20c997);">
            <div class="stat-icon"><i class="bi bi-box-seam-fill"></i></div>
            <div class="stat-value">{{ number_format($totalProduk) }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #0d6efd, #6ea8fe);">
            <div class="stat-icon"><i class="bi bi-tags-fill"></i></div>
            <div class="stat-value">{{ number_format($totalKategori) }}</div>
            <div class="stat-label">Total Kategori</div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #6f42c1, #a98eda);">
            <div class="stat-icon"><i class="bi bi-plus-circle-fill"></i></div>
            <div class="stat-value">{{ number_format($totalTopping) }}</div>
            <div class="stat-label">Total Topping</div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #fd7e14, #ffc107);">
            <div class="stat-icon"><i class="bi bi-receipt-cutoff"></i></div>
            <div class="stat-value">{{ number_format($totalTransaksiHariIni) }}</div>
            <div class="stat-label">Transaksi Hari Ini</div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #dc3545, #f06292);">
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-value">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Hari Ini</div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #20c997, #0dcaf0);">
            <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-value">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Bulan Ini</div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3" style="font-weight:600;color:#212529;">
                    <i class="bi bi-bar-chart-line-fill text-success me-2"></i>Grafik Penjualan 7 Hari Terakhir
                </h6>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3" style="font-weight:600;color:#212529;">
                    <i class="bi bi-pie-chart-fill text-success me-2"></i>Jumlah Transaksi
                </h6>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="countChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card">
    <div class="card-body">
        <h6 class="mb-3" style="font-weight:600;color:#212529;">
            <i class="bi bi-clock-history text-success me-2"></i>10 Transaksi Terbaru
        </h6>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Kasir</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $trx)
                    <tr>
                        <td><span class="fw-semibold text-success">{{ $trx->nomor_transaksi }}</span></td>
                        <td>{{ $trx->pengguna->nama ?? '-' }}</td>
                        <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $trx->metode_pembayaran === 'cash' ? 'bg-success' : 'bg-primary' }}">
                                {{ strtoupper($trx->metode_pembayaran) }}
                            </span>
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    const grafik = @json($grafikPenjualan);

    // Sales Revenue Chart
    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: grafik.map(g => g.tanggal),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: grafik.map(g => g.total),
                backgroundColor: 'rgba(25, 135, 84, 0.2)',
                borderColor: '#198754',
                borderWidth: 2,
                borderRadius: 8,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: v => 'Rp ' + (v/1000) + 'K'
                    },
                    grid: { color: '#f0f0f0' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Transaction Count Chart
    new Chart(document.getElementById('countChart'), {
        type: 'doughnut',
        data: {
            labels: grafik.map(g => g.tanggal),
            datasets: [{
                data: grafik.map(g => g.jumlah),
                backgroundColor: [
                    '#198754', '#20c997', '#0d6efd', '#6f42c1',
                    '#fd7e14', '#dc3545', '#0dcaf0'
                ],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 11, family: 'Poppins' }, padding: 10 }
                }
            }
        }
    });
</script>
@endpush
