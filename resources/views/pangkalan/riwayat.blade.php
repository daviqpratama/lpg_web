@extends('layouts.lpg-app')

@section('content')
<div class="card border-2 shadow-sm" style="border-color: #BCBEB6 !important;" 
     x-data="{ 
        detail: { nama: '', nik: '', tanggal: '', total: '', qty: 0, harga: 0 },
        searchNama: '{{ $searchNama ?? '' }}',
        results: [],
        showDropdown: false,
        
        async cariNama() {
            if (this.searchNama.trim().length < 2) { 
                this.results = []; 
                this.showDropdown = false; 
                return; 
            }
            try {
                let res = await fetch(`{{ route('transaksi.cari-nama') }}?q=${encodeURIComponent(this.searchNama)}`);
                this.results = await res.json();
                this.showDropdown = this.results.length > 0;
            } catch (error) {
                console.error('Gagal memuat data:', error);
            }
        }
     }">
    
    <div class="card-body p-4 bg-white">

        <form action="{{ route('riwayat') }}" method="GET" class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold text-dark small mb-2">Atur Rentang Waktu</label>
                <div class="d-flex align-items-center gap-2">
                    <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="form-control" style="border-color: #BCBEB6;">
                    <span class="text-muted small">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="form-control" style="border-color: #BCBEB6;">
                </div>
            </div>

            <div class="col-md-3 position-relative" @click.away="showDropdown = false">
                <label class="form-label fw-bold text-dark small mb-2">Cari Nama</label>
                <input type="text" name="nama" x-model="searchNama" @input.debounce.300ms="cariNama()" class="form-control" placeholder="Ketik nama..." style="border-color: #BCBEB6;">
                
                <div x-show="showDropdown" class="position-absolute w-100 card shadow-sm mt-1" style="z-index: 1050; max-height: 200px; overflow-y: auto;">
                    <template x-for="item in results" :key="item.nik">
                        <button type="button" @click="searchNama = item.nama_pelanggan; showDropdown = false;" class="list-group-item list-group-item-action px-3 py-2 border-0 border-bottom">
                            <span x-text="item.nama_pelanggan"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold text-dark small mb-2">NIK</label>
                <input type="text" name="nik" value="{{ $searchNik ?? '' }}" class="form-control" placeholder="Cari NIK..." style="border-color: #BCBEB6;">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-warning w-100 fw-bold text-white shadow-sm" style="background-color: #FF9500; border: none; height: 38px;">
                    <i class="fa-solid fa-filter me-1"></i> Cari Data
                </button>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center fw-bold text-dark small mb-4">
            <span>Mengurutkan data berdasarkan transaksi terbaru</span>
            @if(request()->anyFilled(['nik', 'nama', 'start_date', 'end_date']))
                <a href="{{ route('riwayat') }}" class="btn btn-sm btn-link p-0 text-decoration-none text-danger fw-bold">
                    <i class="fa-solid fa-rotate-left me-1"></i> Reset Filter
                </a>
            @endif
        </div>

        <div class="d-flex flex-column gap-3 mb-4">
            @forelse($riwayat as $item)
                <div @click="detail = { 
                        nama: '{{ $item->nama_pelanggan }}', 
                        nik: '{{ $item->nik }}', 
                        qty: {{ $item->jumlah_beli }}, 
                        harga: {{ $item->harga_satuan }},
                        tanggal: '{{ date('d-m-Y H:i', strtotime($item->created_at)) }} WIB', 
                        total: 'RP {{ number_format($item->total_bayar, 0, ',', '.') }}' 
                     }"
                     data-bs-toggle="modal" data-bs-target="#detailTransaksiModal"
                     class="d-flex align-items-center justify-content-between p-3 rounded text-dark transition-all border cursor-pointer row-item" 
                     style="background-color: #DCDEDB; border-color: #BCBEB6 !important;">
                    
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-circle-user fs-2 text-dark"></i>
                        <div class="d-flex flex-column">
                            <span class="fs-4 fw-bold lh-sm">{{ $item->nama_pelanggan }}</span>
                            <span class="text-secondary small font-monospace">{{ $item->nik }}</span>
                        </div>
                    </div>
                    <div class="fw-bolder fs-5 text-end pe-2">{{ $item->jumlah_beli }} Tabung LPG 3Kg</div>
                    <i class="fa-solid fa-chevron-right text-dark fs-5"></i>
                </div>
            @empty
                <div class="text-center p-4 text-muted border rounded bg-light">
                    <i class="fa-solid fa-receipt fs-1 mb-2 d-block text-secondary"></i>
                    Data transaksi tidak ditemukan.
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $riwayat->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <div class="modal fade" id="detailTransaksiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-2" style="border-color: #BCBEB6;">
                
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-file-invoice-dollar text-success fs-4"></i>
                        <span>Detail Dokumen Transaksi</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="box-shadow: none;"></button>
                  </div>

                <div class="modal-body p-4 text-dark">
                    <div class="row g-4">
                        
                        <div class="col-md-5 border-end border-md-2" style="border-color: #E2E4DC !important;">
                            <div class="text-center mb-3">
                                <i class="fa-solid fa-id-card text-secondary mb-2" style="font-size: 3.5rem;"></i>
                                <h4 class="fw-bold m-0" x-text="detail.nama"></h4>
                                <span class="badge bg-success mt-1 px-3">Terverifikasi Subsidi</span>
                            </div>

                            <div class="bg-light p-3 rounded border mb-2">
                                <span class="text-muted small d-block mb-1"><i class="fa-solid fa-fingerprint me-1"></i> Nomor NIK KTP</span>
                                <span class="fw-bold font-monospace fs-6 text-dark" x-text="detail.nik"></span>
                            </div>

                            <div class="bg-light p-3 rounded border">
                                <span class="text-muted small d-block mb-1"><i class="fa-solid fa-clock me-1"></i> Waktu Transaksi</span>
                                <span class="fw-bold text-dark small" x-text="detail.tanggal"></span>
                            </div>
                        </div>

                        <div class="col-md-7 d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="fw-bold mb-3 border-bottom pb-2 text-secondary small text-uppercase" style="letter-spacing: 0.5px;">
                                    Rincian Pembelian
                                </h5>

                                <div class="d-flex align-items-center justify-content-between p-3 rounded mb-3 bg-light border">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset('images/GAS_LPG-removebg-preview.png') }}" alt="LPG 3Kg" style="height: 50px; object-fit: contain;">
                                        <div>
                                            <span class="fw-bold d-block">LPG 3 Kg (Melon)</span>
                                            <span class="text-muted small">Harga Satuan: RP <span x-text="detail.harga.toLocaleString('id-ID')"></span></span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-dark fs-6" x-text="detail.qty + ' Tabung'"></span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                                    <span class="text-muted">Metode Pembayaran</span>
                                    <span class="fw-bold text-dark"><i class="fa-solid fa-money-bill-wave text-success me-1"></i> Tunai</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                                    <span class="text-muted">Status Penyerahan</span>
                                    <span class="fw-bold text-success"><i class="fa-solid fa-circle-check me-1"></i> Selesai</span>
                                </div>
                            </div>

                            <div class="p-3 rounded border" style="background-color: #DCDEDB; border-color: #BCBEB6 !important;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark fs-5">TOTAL BAYAR</span>
                                    <span class="fw-bolder fs-3 text-success" x-text="detail.total"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold px-4 shadow-sm" data-bs-dismiss="modal" style="background-color: #555555; border: none;">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>

<style>
    .transition-all { transition: background-color 0.2s ease-in-out, transform 0.1s ease-in-out; }
    .transition-all:hover { background-color: #D1D3D0 !important; }
    .cursor-pointer { cursor: pointer; }
</style>
@endsection