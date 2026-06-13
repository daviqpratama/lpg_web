@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-2">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-0">Kelola Master NIK Pelanggan</h5>
                <small class="text-muted">Manajemen data validasi NIK, klasifikasi sub-sektor (role), status subsidi, beserta jatah kuota bulanan</small>
            </div>
            <button type="button" class="btn btn-success fw-bold px-4 shadow-sm border-0" style="background-color: #6A7E55;" data-bs-toggle="modal" data-bs-target="#modalNik">
                <i class="fa-solid fa-plus me-2"></i> Tambah Master NIK
            </button>
        </div>
        
        <div class="card-body p-4 bg-white">
            <div class="table-responsive">
                <table id="tableMasterNik" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-light text-secondary fw-bold text-uppercase small">
                        <tr>
                            <th class="text-center" style="width: 5%">No</th>
                            <th>Nomor NIK</th>
                            <th>Nama Pelanggan</th>
                            <th>Klasifikasi / Role</th>
                            <th class="text-center">Kuota Bulanan</th>
                            <th class="text-center">Status Subsidi</th>
                            <th class="text-center" style="width: 20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($niks as $index => $item)
                        <tr>
                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $item->nik }}</td>
                            <td>{{ $item->nama_pelanggan }}</td>
                            <td><span class="badge bg-secondary px-2 py-1 text-capitalize">{{ $item->role }}</span></td>
                            <td class="text-center fw-bold text-muted">{{ $item->kuota_bulanan }} Tabung</td>
                            <td class="text-center fw-bold">
                                <span class="badge bg-success px-2 py-1">{{ $item->status_subsidi }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" 
                                            class="btn btn-sm btn-warning fw-bold text-white px-3 shadow-sm btn-edit-nik"
                                            style="background-color: #FF9500; border:none;"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalNik"
                                            data-id="{{ $item->id }}" 
                                            data-nik="{{ $item->nik }}" 
                                            data-nama="{{ $item->nama_pelanggan }}" 
                                            data-role="{{ $item->role }}"
                                            data-kuota="{{ $item->kuota_bulanan }}"
                                            data-subsidi="{{ $item->status_subsidi }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Ubah
                                    </button>
                                    
                                    <form action="{{ route('agen.nik.destroy', $item->id) }}" method="POST" class="form-delete d-inline">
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

{{-- MODAL CRUD TUNGGAL (TAMBAH / UBAH) --}}
<div class="modal fade" id="modalNik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formNik" method="POST" class="modal-content border-0 shadow text-dark">
            @csrf
            <div id="method-field"></div>
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-id-card text-success me-2"></i><span id="modalTitle">Tambah Master NIK</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger p-2 small mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Nomor NIK (KTP)</label>
                    <input type="text" name="nik" id="nik" class="form-control" required maxlength="16" placeholder="Contoh: 3201XXXXXXXXXXXX" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Nama Lengkap Pelanggan</label>
                    <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" required placeholder="Contoh: Ahmad Subarjo">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Klasifikasi Sektor (Role)</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="subsidi">Subsidi</option>
                        <option value="mikro">Mikro</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-muted">Kuota Bulanan (Tabung)</label>
                        <input type="number" name="kuota_bulanan" id="kuota_bulanan" class="form-control" required min="1" placeholder="Contoh: 4">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-muted">Status Subsidi</label>
                        <input type="text" name="status_subsidi" id="status_subsidi" class="form-control bg-light" required value="Terverifikasi" readonly>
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
@endsection

@push('scripts')
<script type="module">
    $(document).ready(function() {
        
        // 1. Inisialisasi DataTables untuk Master NIK
        if (!$.fn.DataTable.isDataTable('#tableMasterNik')) {
            $('#tableMasterNik').DataTable({
                "pageLength": 25,
                "responsive": true,
                "order": [[1, "asc"]],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ baris",
                    "zeroRecords": "Data master NIK tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data NIK",
                    "infoEmpty": "Menampilkan 0 data",
                    "search": "Saring baris:",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        }

        // Otomatis memunculkan modal kembali jika terdapat error validasi dari server laravel
        @if ($errors->any())
            var myModal = new bootstrap.Modal(document.getElementById('modalNik'));
            myModal.show();
        @endif

        // 2. Intersepsi Pengaturan Form J-Query (Tambah / Ubah Mode) saat modal dipicu
        $('#modalNik').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const isEdit = button.hasClass('btn-edit-nik');
            
            if (isEdit) {
                const id = button.data('id');
                $('#modalTitle').text('Ubah Data Master NIK');
                $('#formNik').attr('action', '/agen/master-nik/' + id);
                $('#method-field').html('@method("PATCH")');
                
                // Isi komponen form input dengan relasi data-atribut
                $('#nik').val(button.data('nik'));
                $('#nama_pelanggan').val(button.data('nama'));
                $('#role').val(button.data('role'));
                $('#kuota_bulanan').val(button.data('kuota'));
                $('#status_subsidi').val('Terverifikasi');
            } else {
                $('#modalTitle').text('Tambah Master NIK');
                $('#formNik').attr('action', "{{ route('agen.nik.store') }}");
                $('#method-field').empty();
                $('#formNik')[0].reset();
                $('#status_subsidi').val('Terverifikasi');
            }
        });

        // 3. Trigger Flash Message Sukses (SweetAlert2)
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{!! session('success') !!}",
                showConfirmButton: false,
                timer: 2500
            });
        @endif

        // 4. Konfirmasi Aksi Hapus Menggunakan SweetAlert2
        $(document).on('click', '.btn-trigger-delete', function(e) {
            e.preventDefault();
            const form = $(this).closest('.form-delete');

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Apakah Anda yakin ingin menghapus data master NIK ini secara permanen?",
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