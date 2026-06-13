@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-2">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-0">Management Master Data LPG (Sisi Agen)</h5>
                <small class="text-muted">Monitoring kontrol kuota bulanan, distribusi mingguan, serta sisa alokasi pangkalan</small>
            </div>
            <button type="button" class="btn btn-success fw-bold px-4 shadow-sm border-0" style="background-color: #6A7E55;" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fa-solid fa-plus me-2"></i> Tambah Data Pangkalan
            </button>
        </div>
        
        <div class="card-body p-4 bg-white">
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table id="tableMasterLpg" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-light text-secondary fw-bold text-uppercase small">
                        <tr>
                            <th class="text-center" style="width: 5%">No</th>
                            <th>Nama Pangkalan</th>
                            <th class="text-center">Jatah Kuota/Bulan</th>
                            <th class="text-center">Terpasok Bulan Ini</th>
                            <th class="text-center">Sisa Jatah Kuota</th>
                            <th class="text-center">Stok Fisik Gudang</th>
                            <th>Harga (Beli / HET)</th>
                            <th class="text-center" style="width: 20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($masterLpg as $index => $item)
                        <tr>
                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">
                                {{ $item->nama_pangkalan }}<br>
                                <span class="badge bg-secondary font-monospace" style="font-size:0.75rem;">{{ $item->nama_produk }}</span>
                            </td>
                            <td class="text-center fw-bold text-secondary" style="font-size: 1.05rem;">{{ $item->kuota_bulanan }} Tabung</td>
                            <td class="text-center fw-bold text-dark">{{ $item->terpasok_bulan_ini }} Tabung</td>
                            <td class="text-center">
                                @if($item->sisa_kuota == 0)
                                    <span class="badge bg-danger p-2 w-100">Jatah Habis</span>
                                @else
                                    <span class="badge bg-success p-2 w-100" style="font-size:0.9rem;">{{ $item->sisa_kuota }} Tabung Sisa</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold text-primary" style="font-size: 1.05rem;">{{ $item->stok_gudang }} Tabung</td>
                            <td>
                                <small class="text-muted d-block">Beli: Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</small>
                                <strong class="text-success">HET: Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-success fw-bold text-white px-2 shadow-sm btn-suplai"
                                            style="background-color: #28a745; border:none;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalSuplai"
                                            data-id="{{ $item->id }}"
                                            data-pangkalan="{{ $item->nama_pangkalan }}"
                                            data-sisakuota="{{ $item->sisa_kuota }}">
                                        <i class="fa-solid fa-truck-ramp-box"></i> Suplai
                                    </button>

                                    <button type="button" 
                                            class="btn btn-sm btn-warning fw-bold text-white px-2 shadow-sm btn-edit"
                                            style="background-color: #FF9500; border:none;"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEdit"
                                            data-url="{{ route('agen.lpg.update', $item->id) }}"
                                            data-pangkalan="{{ $item->nama_pangkalan }}"
                                            data-produk="{{ $item->nama_produk }}"
                                            data-kuota="{{ $item->kuota_bulanan }}"
                                            data-hbeli="{{ $item->harga_beli }}"
                                            data-hjual="{{ $item->harga_jual }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Ubah
                                    </button>
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-danger fw-bold px-2 shadow-sm btn-trigger-delete" 
                                            data-url="{{ route('agen.lpg.destroy', $item->id) }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<form id="globalFormDelete" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow text-dark">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-building-circle-plus text-success me-2"></i>Tambah Master LPG</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('agen.lpg.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Pangkalan</label>
                        <select name="nama_pangkalan" id="select_pangkalan_tambah" class="form-select select2-pangkalan" style="width: 100%;" required>
                            <option value="">-- Pilih Pangkalan Terdaftar --</option>
                            @foreach($pangkalanList as $pangkalan)
                                <option value="{{ $pangkalan->nama_pangkalan }}">{{ $pangkalan->nama_pangkalan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control bg-light" value="LPG 3Kg Bersubsidi" readonly required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Kuota Alokasi Per Bulan</label>
                            <input type="number" name="kuota_bulanan" class="form-control fw-bold border-primary text-primary" min="1" required placeholder="Contoh: 100">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Stok Awal Gudang Fisik</label>
                            <input type="number" name="stok_gudang" class="form-control" min="0" required placeholder="0">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Harga Beli Agen (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control" min="0" required placeholder="18000">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Harga Jual HET (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control" min="0" required placeholder="25000">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4" style="background-color: #6A7E55; border:none;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSuplai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow text-dark">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-truck-moving me-2"></i>Kirim Suplai LPG Mingguan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('agen.lpg.suplai') }}" method="POST">
                @csrf
                <input type="hidden" name="id_master" id="suplai_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Pangkalan Penerima</label>
                        <input type="text" id="suplai_pangkalan" class="form-control bg-light fw-bold text-dark" readonly>
                    </div>
                    <div class="p-3 mb-3 bg-light rounded border border-success">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small fw-bold text-muted">Sisa Jatah Kuota Bulan Ini:</span>
                            <span class="badge bg-success font-monospace p-2" id="label_sisa_kuota" style="font-size:0.95rem;">0 Tabung</span>
                        </div>
                        <small class="text-muted d-block mt-1">*Sistem mendeteksi otomatis distribusi masuk ke **Minggu ke-{{ min(5, ceil(date('d') / 7)) }}** pada bulan ini.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Jumlah Pasokan Tabung yang Dikirim</label>
                        <input type="number" name="jumlah_pasok" id="suplai_jumlah_pasok" class="form-control form-control-lg fw-bold text-center border-success" min="1" placeholder="0" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Konfirmasi Kirim Pasokan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow text-dark">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-building-circle-check text-warning me-2"></i>Ubah Konfigurasi Jatah & Harga Pangkalan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditLpg" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Pangkalan</label>
                        <input type="text" name="nama_pangkalan" id="edit_pangkalan" class="form-control bg-light" readonly required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Produk</label>
                        <input type="text" name="nama_produk" id="edit_produk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Jatah Alokasi Kuota / Bulan (Tabung)</label>
                        <input type="number" name="kuota_bulanan" id="edit_kuota" class="form-control fw-bold border-warning text-dark" min="1" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" id="edit_hbeli" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-muted">Harga Jual HET (Rp)</label>
                            <input type="number" name="harga_jual" id="edit_hjual" class="form-control" min="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold text-white px-4" style="background-color: #FF9500; border:none;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const $ = window.jQuery || window.$; 
        
        if (!$) {
            console.error("jQuery tidak ditemukan!");
            return;
        }

        if (!$.fn.DataTable.isDataTable('#tableMasterLpg')) {
            $('#tableMasterLpg').DataTable({
                "pageLength": 25,
                "responsive": true,
                "order": [[0, "asc"]],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ baris",
                    "zeroRecords": "Data pangkalan tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ pangkalan",
                    "infoEmpty": "Menampilkan 0 data",
                    "search": "Saring baris:",
                    "paginate": { "next": "Berikutnya", "previous": "Sebelumnya" }
                }
            });
        }

        $('.select2-pangkalan').select2({
            dropdownParent: $('#modalTambah'),
            placeholder: "-- Pilih Pangkalan Terdaftar --",
            allowClear: true
        });

        $(document).on('click', '.btn-suplai', function() {
            const id = $(this).data('id');
            const pangkalan = $(this).data('pangkalan');
            const sisaKuota = parseInt($(this).data('sisakuota'));

            $('#suplai_id').val(id);
            $('#suplai_pangkalan').val(pangkalan);
            $('#label_sisa_kuota').text(sisaKuota + ' Tabung');
            
            $('#suplai_jumlah_pasok').attr('max', sisaKuota);
            $('#suplai_jumlah_pasok').val('');

            if(sisaKuota <= 0) {
                $('#modalSuplai button[type="submit"]').attr('disabled', true).text('Jatah Bulan Ini Habis');
            } else {
                $('#modalSuplai button[type="submit"]').attr('disabled', false).text('Konfirmasi Kirim Pasokan');
            }
        });

        $(document).on('click', '.btn-edit', function() {
            const url = $(this).data('url');
            const pangkalan = $(this).data('pangkalan');
            const produk = $(this).data('produk');
            const kuota = $(this).data('kuota');
            const hbeli = $(this).data('hbeli');
            const hjual = $(this).data('hjual');

            $('#formEditLpg').attr('action', url);
            $('#edit_pangkalan').val(pangkalan);
            $('#edit_produk').val(produk);
            $('#edit_kuota').val(kuota);
            $('#edit_hbeli').val(hbeli);
            $('#edit_hjual').val(hjual);
        });

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{!! session('success') !!}", showConfirmButton: false, timer: 2500 });
        @endif

        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal Terjadi Kesalahan!', text: "{!! session('error') !!}", showConfirmButton: true });
        @endif

        $(document).on('click', '.btn-trigger-delete', function(e) {
            e.preventDefault();
            const actionUrl = $(this).data('url');
            
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Apakah Anda yakin ingin menghapus data master pangkalan ini beserta riwayatnya?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Data!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('#globalFormDelete');
                    form.attr('action', actionUrl);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush