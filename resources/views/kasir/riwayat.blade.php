@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Kasir Take One')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ auth()->user()->isAdmin() ? route('admin.transaksi.riwayat') : route('kasir.transaksi.riwayat') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Cari No. Transaksi</label>
                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="TRX-...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i>Cari Transaksi</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">No. Transaksi</th>
                        <th>Tanggal & Waktu</th>
                        @if(auth()->user()->isAdmin())
                            <th>Kasir</th>
                        @endif
                        <th>Metode</th>
                        <th>Total Pembayaran</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $t)
                    <tr>
                        <td class="ps-4"><span class="fw-semibold text-success">{{ $t->nomor_transaksi }}</span></td>
                        <td>{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                        @if(auth()->user()->isAdmin())
                            <td>{{ $t->pengguna->nama ?? '-' }}</td>
                        @endif
                        <td>
                            <span class="badge {{ $t->metode_pembayaran === 'cash' ? 'bg-success' : 'bg-primary' }}">
                                {{ strtoupper($t->metode_pembayaran) }}
                            </span>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-center pe-4">
                            <button class="btn btn-sm btn-outline-info" onclick="showDetail({{ $t->id }})">
                                <i class="bi bi-eye-fill"></i> Detail
                            </button>
                            <a href="{{ route('kasir.transaksi.struk', $t->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-printer"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada data transaksi ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transaksi->hasPages())
    <div class="card-footer bg-white border-top-0 pt-3">
        {{ $transaksi->links() }}
    </div>
    @endif
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Detail Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-4 bg-light border-bottom text-center">
                    <h4 class="mb-1 text-success fw-bold" id="detNoTrx">TRX-XXXX</h4>
                    <p class="text-muted mb-0 small" id="detTanggal">Tanggal</p>
                </div>
                
                <div class="p-4">
                    <h6 class="fw-semibold mb-3 border-bottom pb-2">Daftar Pesanan</h6>
                    <div id="detItems">
                        <!-- Filled by JS -->
                    </div>
                    
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Metode Pembayaran</span>
                            <span id="detMetode" class="fw-semibold text-dark text-uppercase">CASH</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Total Tagihan</span>
                            <span id="detTotal" class="fw-bold text-dark">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small text-muted" id="rowNominal">
                            <span>Nominal Bayar</span>
                            <span id="detNominal" class="text-dark">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between small text-muted" id="rowKembalian">
                            <span>Kembalian</span>
                            <span id="detKembalian" class="text-dark">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" id="btnCetakModal" target="_blank" class="btn btn-outline-primary">
                    <i class="bi bi-printer me-1"></i> Cetak Struk
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
    
    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
    }

    function showDetail(id) {
        // Build detail URL based on role
        const baseUrl = "{{ auth()->user()->isAdmin() ? url('admin/transaksi') : url('kasir/transaksi') }}";
        const url = `${baseUrl}/${id}/detail`;
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                document.getElementById('detNoTrx').textContent = data.nomor_transaksi;
                
                const date = new Date(data.tanggal_transaksi);
                document.getElementById('detTanggal').textContent = date.toLocaleString('id-ID');
                
                let itemsHtml = '';
                data.detail_transaksi.forEach(item => {
                    let toppingsText = '';
                    if (item.toppings && item.toppings.length > 0) {
                        toppingsText = '<div class="text-muted" style="font-size: 0.75rem;">+ ' + 
                                       item.toppings.map(t => t.nama_topping).join(', ') + 
                                       '</div>';
                    }
                    
                    itemsHtml += `
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <div class="fw-semibold" style="font-size: 0.9rem;">${item.nama_produk}</div>
                                <div class="text-muted" style="font-size: 0.8rem;">${item.jumlah}x @ ${formatRupiah(item.subtotal / item.jumlah)} (${item.nama_ukuran})</div>
                                ${toppingsText}
                            </div>
                            <div class="fw-semibold text-end">${formatRupiah(item.subtotal)}</div>
                        </div>
                    `;
                });
                
                document.getElementById('detItems').innerHTML = itemsHtml;
                
                document.getElementById('detMetode').textContent = data.metode_pembayaran;
                document.getElementById('detTotal').textContent = formatRupiah(data.total_bayar);
                
                if (data.metode_pembayaran === 'cash') {
                    document.getElementById('rowNominal').style.display = 'flex';
                    document.getElementById('rowKembalian').style.display = 'flex';
                    document.getElementById('detNominal').textContent = formatRupiah(data.nominal_bayar);
                    document.getElementById('detKembalian').textContent = formatRupiah(data.kembalian);
                } else {
                    document.getElementById('rowNominal').style.display = 'none';
                    document.getElementById('rowKembalian').style.display = 'none';
                }
                
                document.getElementById('btnCetakModal').href = `{{ url('kasir/transaksi') }}/${data.id}/struk`;
                
                detailModal.show();
            })
            .catch(error => {
                Swal.fire('Error', 'Gagal mengambil data transaksi.', 'error');
            });
    }
</script>
@endpush
