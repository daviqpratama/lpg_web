@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="fw-bold text-dark mb-0">🎯 Filter & Grouping Transaksi</h5>
            <small class="text-muted">Kelola visualisasi data riwayat penyaluran secara berkala</small>
        </div>
        <div class="card-body bg-light">
            <form action="{{ route('agen.riwayat') }}" method="GET" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small">Mode Tampilan (Grouping)</label>
                        <select name="group_by" class="form-select border-2" onchange="this.form.submit()">
                            <option value="daily" {{ $filterGroup == 'daily' ? 'selected' : '' }}>📅 Harian (Detail Transaksi)</option>
                            <option value="weekly" {{ $filterGroup == 'weekly' ? 'selected' : '' }}>🗓️ Mingguan (Per Minggu)</option>
                            <option value="monthly" {{ $filterGroup == 'monthly' ? 'selected' : '' }}>📊 Bulanan (Per Bulan)</option>
                            <option value="yearly" {{ $filterGroup == 'yearly' ? 'selected' : '' }}>📈 Tahunan (Per Tahun)</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold text-secondary small">Pilih Pangkalan</label>
                        <select name="pangkalan_id" class="form-select border-2 select2-pangkalan" style="width: 100%;">
                            <option value="">-- Semua Pangkalan --</option>
                            @foreach($listPangkalan as $p)
                                <option value="{{ $p->id }}" {{ $filterPangkalan == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_pangkalan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary small">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="form-input form-control border-2">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold text-secondary small">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="form-input form-control border-2">
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fas fa-filter"></i> Terapkan</button>
                        <a href="{{ route('agen.riwayat') }}" class="btn btn-outline-secondary fw-bold" title="Reset Filter"><i class="fas fa-undo"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold text-dark mb-0">Riwayat Transaksi (Mode: {{ ucfirst($filterGroup) }})</h5>
                <small class="text-muted">Menampilkan ringkasan distribusi data log LPG</small>
            </div>
            <span class="badge bg-dark rounded-pill px-3 py-2">Total Baris: {{ $riwayat->count() }}</span>
        </div>
        
        <div class="card-body p-4 bg-white">
            <div class="table-responsive">
                <table id="riwayatTable" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-light text-secondary fw-bold text-uppercase small">
                        <tr>
                            @if($filterGroup == 'daily')
                                <th class="text-center">Tanggal</th>
                                <th>Pangkalan</th> 
                                <th>NIK</th>
                                <th>Nama Pelanggan</th>
                                <th class="text-center">Jumlah Beli</th>
                                <th>Harga Satuan</th>
                                <th>Total Bayar</th>
                            @else
                                <th class="text-center">Periode / Waktu</th>
                                <th>Nama Pangkalan</th>
                                <th class="text-center">Total Transaksi (Log)</th>
                                <th class="text-center">Total Tabung Disalurkan</th>
                                <th>Rata-rata Harga Satuan</th>
                                <th>Omzet / Total Pendapatan</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $item)
                        <tr>
                            @if($filterGroup == 'daily')
                                <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_sampel)->format('d-m-Y H:i') }}</td>
                                <td class="fw-bold text-secondary">{{ $item->nama_pangkalan ?? 'Pangkalan Terhapus' }}</td>
                                <td class="fw-bold text-dark">{{ $item->nik }}</td>
                                <td>{{ $item->nama_pelanggan }}</td>
                                <td class="text-center fw-bold text-primary">{{ $item->jumlah_beli }} Tabung</td>
                                <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="fw-bolder text-success">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                            @else
                                <td class="text-center fw-bold text-dark">
                                    @if($filterGroup == 'weekly')
                                        Minggu ke-{{ $item->periode_ke }} (Th. {{ $item->tahun }})
                                    @elseif($filterGroup == 'monthly')
                                        {{ \Carbon\Carbon::parse($item->tanggal_sampel)->translatedFormat('F Y') }}
                                    @elseif($filterGroup == 'yearly')
                                        Tahun {{ $item->tahun }}
                                    @endif
                                </td>
                                <td class="fw-bold text-secondary">{{ $item->nama_pangkalan }}</td>
                                <td class="text-center badge bg-light text-dark fw-bold m-2">{{ $item->total_transaksi }}x Transaksi</td>
                                <td class="text-center fw-bold text-primary">{{ number_format($item->total_jumlah_beli, 0, ',', '.') }} Tabung</td>
                                <td>Rp {{ number_format($item->avg_harga_satuan, 0, ',', '.') }}</td>
                                <td class="fw-bolder text-success">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    $(document).ready(function() {
        // 1. Inisialisasi DataTable
        if (!$.fn.DataTable.isDataTable('#riwayatTable')) {
            $('#riwayatTable').DataTable({
                "pageLength": 25,
                "responsive": true,
                "order": [[0, "desc"]],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ baris",
                    "zeroRecords": "Data riwayat berdasarkan filter ini tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri data",
                    "infoEmpty": "Menampilkan 0 data",
                    "search": "Cari Cepat:",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        }

        // 2. Inisialisasi Select2 untuk Filter Pangkalan
        $('.select2-pangkalan').select2({
            placeholder: "-- Semua Pangkalan --",
            allowClear: true,
            theme: 'bootstrap-5' // Jika layout Anda menggunakan tema Select2 Bootstrap 5
        });
    });
</script>
@endpush