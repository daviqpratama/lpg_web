@extends('layouts.lpg-app')

@section('content')
<div class="container-fluid py-2">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
            <div>
                <h5 class="fw-bold text-dark mb-0">Kelola Akun Pengguna</h5>
                <small class="text-muted">Manajemen data akun login untuk entitas pangkalan dan agen</small>
            </div>
            <button type="button" class="btn btn-success fw-bold px-4 shadow-sm border-0" style="background-color: #6A7E55;" data-bs-toggle="modal" data-bs-target="#modalUser">
                <i class="fa-solid fa-plus me-2"></i> Tambah Akun
            </button>
        </div>
        
        <div class="card-body p-4 bg-white">
            <div class="table-responsive">
                <table id="tableUsers" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-light text-secondary fw-bold text-uppercase small">
                        <tr>
                            <th class="text-center" style="width: 5%">No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th class="text-center">Role</th>
                            <th class="text-center" style="width: 20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                        <tr>
                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">
                                @if($user->role == 'agen')
                                    <span class="badge bg-primary px-2 py-1 text-uppercase">{{ $user->role }}</span>
                                @else
                                    <span class="badge bg-secondary px-2 py-1 text-uppercase">{{ $user->role }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" 
                                            class="btn btn-sm btn-warning fw-bold text-white px-3 shadow-sm btn-edit-user"
                                            style="background-color: #FF9500; border:none;"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalUser"
                                            data-id="{{ $user->id }}" 
                                            data-name="{{ $user->name }}" 
                                            data-email="{{ $user->email }}" 
                                            data-role="{{ $user->role }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Ubah
                                    </button>
                                    
                                    <form action="{{ route('agen.users.destroy', $user->id) }}" method="POST" class="form-delete d-inline">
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

<div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formUser" method="POST" class="modal-content border-0 shadow text-dark">
            @csrf
            <div id="method-field"></div>
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-user-gear text-success me-2"></i><span id="modalTitle">Tambah Akun Pengguna</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control" required placeholder="Contoh: Pangkalan Utama">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required placeholder="Contoh: pangkalan@gmail.com">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Hak Akses (Role)</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="pangkalan">Pangkalan</option>
                        <option value="agen">Agen</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">Password <small id="passwordNote" class="text-danger d-none">(Kosongkan jika tidak diubah)</small></label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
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
        
        // 1. Inisialisasi DataTables
        if (!$.fn.DataTable.isDataTable('#tableUsers')) {
            $('#tableUsers').DataTable({
                "pageLength": 25,
                "responsive": true,
                "order": [[0, "asc"]],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ baris",
                    "zeroRecords": "Data akun tidak ditemukan",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ akun",
                    "infoEmpty": "Menampilkan 0 data",
                    "search": "Saring baris:",
                    "paginate": {
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        }

        // 2. Reset Form saat Modal Ditambah dibuka
        $('#modalUser').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const isEdit = button.hasClass('btn-edit-user');
            
            if (isEdit) {
                const id = button.data('id');
                $('#modalTitle').text('Ubah Akun Pengguna');
                $('#formUser').attr('action', '/agen/users/' + id);
                $('#method-field').html('@method("PATCH")');
                $('#name').val(button.data('name'));
                $('#email').val(button.data('email'));
                $('#role').val(button.data('role'));
                $('#passwordNote').removeClass('d-none');
            } else {
                $('#modalTitle').text('Tambah Akun Pengguna');
                $('#formUser').attr('action', "{{ route('agen.users.store') }}");
                $('#method-field').empty();
                $('#formUser')[0].reset();
                $('#passwordNote').addClass('d-none');
            }
        });

        // 3. Trigger Flash Message Sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{!! session('success') !!}",
                showConfirmButton: false,
                timer: 2500
            });
        @endif

        // 4. Intersepsi Tombol Hapus dengan Konfirmasi SweetAlert2
        $(document).on('click', '.btn-trigger-delete', function(e) {
            e.preventDefault();
            const form = $(this).closest('.form-delete');

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Apakah Anda yakin ingin menghapus akun ini secara permanen?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Akun!',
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