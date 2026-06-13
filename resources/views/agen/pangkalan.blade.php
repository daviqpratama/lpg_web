@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-2">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-0">Kelola Data Pangkalan</h5>
                <small class="text-muted">Manajemen profile pangkalan resmi, alamat, kontak, beserta status operasional</small>
            </div>
            <button type="button" class="btn btn-success fw-bold px-4 shadow-sm border-0" style="background-color: #6A7E55;" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fa-solid fa-plus me-2"></i> Tambah Pangkalan
            </button>
        </div>
        
        <div class="card-body p-4 bg-white">
            <div class="table-responsive">
                <table id="tablePangkalan" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-light text-secondary fw-bold text-uppercase small">
                        <tr>
                            <th class="text-center" style="width: 5%">No</th>
                            <th>Nama Pangkalan</th>
                            <th>Pemilik</th>
                            <th>Alamat</th>
                            <th>No. Telp</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pangkalan as $index => $item)
                        <tr>
                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $item->nama_pangkalan }}</td>
                            <td>{{ $item->pemilik }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->no_telp }}</td>
                            <td class="text-center">
                                @if($item->status == 'Aktif')
                                    <span class="badge bg-success px-2 py-1">Aktif</span>
                                @else
                                    <span class="badge bg-danger px-2 py-1">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" 
                                            class="btn btn-sm btn-warning fw-bold text-white px-3 shadow-sm btn-edit"
                                            style="background-color: #FF9500; border:none;"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEdit"
                                            data-url="{{ route('agen.pangkalan.update', $item->id) }}"
                                            data-pangkalan="{{ $item->nama_pangkalan }}"
                                            data-pemilik="{{ $item->pemilik }}"
                                            data-alamat="{{ $item->alamat }}"
                                            data-telp="{{ $item->no_telp }}"
                                            data-status="{{ $item->status }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Ubah
                                    </button>
                                    
                                    <form action="{{ route('agen.pangkalan.destroy', $item->id) }}" method="POST" class="form-delete d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger fw-bold px-3 shadow-sm btn-trigger-delete">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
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

{{-- MODAL TAMBAH DATA --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow text-dark">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-store text-success me-2"></i>Tambah Data Pangkalan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('agen.pangkalan.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Pangkalan</label>
                        <input type="text" name="nama_pangkalan" class="form-control" required placeholder="Contoh: Pangkalan Mitra Gas">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Pemilik (Cari Berdasarkan Akun Users)</label>
                        <select name="pemilik" id="select_pemilik_tambah" class="form-select select2-user" style="width: 100%;" required>
                            <option value="">-- Cari Nama Pengguna --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->name }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" required placeholder="Contoh: 081234567890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required placeholder="Nama jalan, RT/RW, Kecamatan..."></textarea>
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

{{-- MODAL EDIT DATA --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow text-dark">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-store text-warning me-2"></i>Ubah Data Pangkalan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditPangkalan" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Pangkalan</label>
                        <input type="text" name="nama_pangkalan" id="edit_pangkalan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nama Pemilik</label>
                        <input type="text" name="pemilik" id="edit_pemilik" class="form-control bg-light" readonly>
                        <small class="text-muted d-block mt-1">* Perubahan nama pemilik terintegrasi, dilakukan melalui Master Users.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">No. Telepon</label>
                        <input type="text" name="no_telp" id="edit_telp" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Status</label>
                        <select name="status" id="edit_status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Alamat Lengkap</label>
                        <textarea name="alamat" id="edit_alamat" class="form-control" rows="3" required></textarea>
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
<script type="module">
    $(document).ready(function() {
        
        // 1. Inisialisasi DataTables
        if (!$.fn.DataTable.isDataTable('#tablePangkalan')) {
            $('#tablePangkalan').DataTable({
                "pageLength": 25,
                "responsive": true,
                "order": [[0, "asc"]],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ baris",
                    "zeroRecords": "Data pangkalan tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ pangkalan",
                    "infoEmpty": "Menampilkan 0 data",
                    "search": "Saring baris:",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        }

        // 2. Inisialisasi Select2 pada Modal Tambah (Mencegah bug modal bootstrap)
        $('.select2-user').select2({
            dropdownParent: $('#modalTambah'),
            placeholder: "-- Cari Nama Pengguna --",
            allowClear: true
        });

        // Reset komponen Select2 saat modal tambah ditutup kembali
        $('#modalTambah').on('hidden.bs.modal', function () {
            $('#select_pemilik_tambah').val(null).trigger('change');
        });

        // 3. Mapping Data ke Form Modal Edit
        $(document).on('click', '.btn-edit', function() {
            const url = $(this).data('url');
            const pangkalan = $(this).data('pangkalan');
            const pemilik = $(this).data('pemilik');
            const alamat = $(this).data('alamat');
            const telp = $(this).data('telp');
            const status = $(this).data('status');

            $('#formEditPangkalan').attr('action', url);
            $('#edit_pangkalan').val(pangkalan);
            $('#edit_pemilik').val(pemilik);
            $('#edit_alamat').val(alamat);
            $('#edit_telp').val(telp);
            $('#edit_status').val(status);
        });

        // 4. Trigger SweetAlert2 Flash Message Sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{!! session('success') !!}",
                showConfirmButton: false,
                timer: 2500
            });
        @endif

        // 5. Intersepsi Tombol Hapus dengan Konfirmasi SweetAlert2
        $(document).on('click', '.btn-trigger-delete', function(e) {
            e.preventDefault();
            const form = $(this).closest('.form-delete');

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Apakah Anda yakin ingin menghapus data pangkalan ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Data!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush