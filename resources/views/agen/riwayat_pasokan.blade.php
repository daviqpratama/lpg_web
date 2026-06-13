@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-3">

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="fw-bold text-dark mb-0">🔍 Saring Data Pasokan</h5>
            <small class="text-muted">Gunakan filter di bawah untuk menganalisis pasokan logistik pangkalan</small>
        </div>
        <div class="card-body bg-light">
            <form action="{{ route('agen.riwayat_pasokan') }}" method="GET" class="row g-3">
                
                <div class="col-md-4">
                    <label class="form-label fw-bold text-secondary small">Nama Pangkalan</label>
                    <select name="pangkalan" class="form-select border-2 select2-pangkalan" style="width: 100%;">
                        <option value="">-- Semua Pangkalan --</option>
                        @foreach($listPangkalan as $p)
                            <option value="{{ $p->nama_pangkalan }}" {{ $filterPangkalan == $p->nama_pangkalan ? 'selected' : '' }}>
                                {{ $p->nama_pangkalan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold text-secondary small">Tahun</label>
                    <select name="tahun" class="form-select border-2">
                        <option value="">-- Semua Tahun --</option>
                        @foreach($listTahun as $t)
                            <option value="{{ $t }}" {{ $filterTahun == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold text-secondary small">Bulan</label>
                    <select name="bulan" class="form-select border-2">
                        <option value="">-- Semua Bulan --</option>
                        @foreach($bulanIndo as $key => $val)
                            <option value="{{ $key }}" {{ $filterBulan == $key ? 'selected' : '' }}>
                                {{ $val }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">
                        Filter
                    </button>
                    <a href="{{ route('agen.riwayat_pasokan') }}" class="btn btn-outline-secondary fw-bold" title="Reset Filter">
                        🔄
                    </a>
                </div>

            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-0">Riwayat Distribusi Pasokan LPG</h5>
                <small class="text-muted">Monitoring rekapitulasi kuota pasokan pangkalan per minggu dan per bulan</small>
            </div>
            <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold">
                Total Record: {{ count($riwayatPasokan) }} Periode
            </span>
        </div>
        
        <div class="card-body p-4 bg-white">
            <div class="table-responsive">
                <table id="tableRiwayatPasokan" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-light text-secondary fw-bold text-uppercase small">
                        <tr>
                            <th class="text-center" style="width: 5%; vertical-align: middle;" rowspan="2">No</th>
                            <th style="vertical-align: middle;" rowspan="2">Nama Pangkalan</th>
                            <th class="text-center" style="vertical-align: middle;" rowspan="2">Periode Bulan</th>
                            <th class="text-center" style="vertical-align: middle;" rowspan="2">Tahun</th>
                            <th class="text-center" colspan="5">Minggu Ke (Jumlah Pasok)</th>
                            <th class="text-center text-primary" style="vertical-align: middle;" rowspan="2">Total Bulanan</th>
                        </tr>
                        <tr>
                            <th class="text-center" style="width: 9%">M1</th>
                            <th class="text-center" style="width: 9%">M2</th>
                            <th class="text-center" style="width: 9%">M3</th>
                            <th class="text-center" style="width: 9%">M4</th>
                            <th class="text-center" style="width: 9%">M5</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($riwayatPasokan as $data)
                        <tr>
                            <td class="text-center fw-bold">{{ $no++ }}</td>
                            <td class="fw-bold text-dark">{{ $data->nama_pangkalan }}</td>
                            <td class="text-center fw-semibold">
                                {{ $bulanIndo[$data->bulan_ke] ?? 'Bulan '.$data->bulan_ke }}
                            </td>
                            <td class="text-center fw-bold text-secondary">{{ $data->tahun }}</td>
                            
                            <td class="text-center">{{ $data->w1 > 0 ? number_format($data->w1, 0, ',', '.') . ' Tabung' : '-' }}</td>
                            <td class="text-center">{{ $data->w2 > 0 ? number_format($data->w2, 0, ',', '.') . ' Tabung' : '-' }}</td>
                            <td class="text-center">{{ $data->w3 > 0 ? number_format($data->w3, 0, ',', '.') . ' Tabung' : '-' }}</td>
                            <td class="text-center">{{ $data->w4 > 0 ? number_format($data->w4, 0, ',', '.') . ' Tabung' : '-' }}</td>
                            <td class="text-center">{{ $data->w5 > 0 ? number_format($data->w5, 0, ',', '.') . ' Tabung' : '-' }}</td>
                            
                            <td class="text-center fw-bold text-success bg-light">
                                {{ number_format($data->total_bulan, 0, ',', '.') }} Tabung
                            </td>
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
        if (!$.fn.DataTable.isDataTable('#tableRiwayatPasokan')) {
            $('#tableRiwayatPasokan').DataTable({
                "pageLength": 25,
                "responsive": true,
                "order": [[3, "desc"], [2, "desc"], [1, "asc"]],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ baris",
                    "zeroRecords": "Data pasokan berdasarkan kriteria filter tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ catatan pasokan",
                    "infoEmpty": "Menampilkan 0 data",
                    "search": "Cari Cepat di Tabel:",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        }

        // 2. Inisialisasi Select2 untuk Saring Nama Pangkalan
        $('.select2-pangkalan').select2({
            placeholder: "-- Semua Pangkalan --",
            allowClear: true
        });
    });
</script>
@endpush