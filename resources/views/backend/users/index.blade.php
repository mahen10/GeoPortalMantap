@extends('backend.layouts.app')

@section('title', 'Manajemen User')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div class="page-title">
                <h4 class="mb-0 font-size-18">Manajemen Pengguna</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Data Master</a></li>
                    <li class="breadcrumb-item active">Pengguna</li>
                </ol>
            </div>

            <div>
                <a href="{{ route('backend.roles.index') }}">
                    <button class="btn btn-light">
                        <i class="mdi mdi-shield-account"></i> Pengaturan Kontrol Akses
                    </button>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-content-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="mdi mdi-plus"></i> Tambah Pengguna
                    </button>

                    <table id="userTable" class="table table-bordered table-sm dt-responsive nowrap mt-3" width="100%">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>OPD</th>
                                <th>Role</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>


{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addUserForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-danger d-none error-area"></div>

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>OPD</label>
                        <select name="opd_id" class="form-control">
                            <option value="">-- Pilih OPD --</option>
                            @foreach($opds as $opd)
                                <option value="{{ $opd->id }}">{{ $opd->nama_opd }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>


{{-- ================= MODAL EDIT ================= --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editUserForm">
                @csrf
                @method('PUT')

                <input type="hidden" id="edit_id">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-danger d-none error-area"></div>

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" id="edit_name" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" id="edit_role" class="form-control">
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>OPD</label>
                        <select name="opd_id" id="edit_opd_id" class="form-control">
                            <option value="">-- Pilih OPD --</option>
                            @foreach($opds as $opd)
                                <option value="{{ $opd->id }}">{{ $opd->nama_opd }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false
});

function toastSuccess(msg){ Toast.fire({ icon:'success', title:msg }); }
function toastError(msg){ Toast.fire({ icon:'error', title:msg }); }

$(function () {

    let table = $('#userTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.users.datatable') }}",
        columns: [
            { data: 'no', orderable: false, searchable: false },
            { data: 'name' },
            { data: 'email' },
            { data: 'opd' },
            { data: 'role', orderable: false, searchable: false },
            { data: 'action', orderable: false, searchable: false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });


    // STORE
    $('#addUserForm').submit(function(e){
        e.preventDefault();

        $.post("{{ route('backend.users.store') }}", $(this).serialize())
        .done(function(){
            $('#addModal').modal('hide');
            table.ajax.reload();
            toastSuccess('User berhasil ditambahkan');
            $('#addUserForm')[0].reset();
        })
        .fail(function(xhr){
            toastError('Terjadi kesalahan');
        });
    });


    // SHOW EDIT
    $(document).on('click','.editBtn',function(){
        let id = $(this).data('id');

        $.get("{{ url('backend/users') }}/" + id, function(res){

            $('#edit_id').val(res.id);
            $('#edit_name').val(res.name);
            $('#edit_email').val(res.email);
            $('#edit_opd_id').val(res.opd_id);

            if(res.roles.length > 0){
                $('#edit_role').val(res.roles[0].name);
            }

            $('#editModal').modal('show');
        });
    });


    // UPDATE
    $('#editUserForm').submit(function(e){
        e.preventDefault();
        let id = $('#edit_id').val();

        $.ajax({
            url: "{{ url('backend/users') }}/" + id,
            type: "PUT",
            data: $(this).serialize(),
            success: function(){
                $('#editModal').modal('hide');
                table.ajax.reload();
                toastSuccess('User berhasil diperbarui');
            },
            error: function(){
                toastError('Gagal update');
            }
        });
    });


    // DELETE
    $(document).on('click','.deleteBtn',function(){

        let id = $(this).data('id');

        Swal.fire({
            title: "Hapus User?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, hapus",
            confirmButtonColor: "#e3342f"
        }).then(result=>{
            if(result.isConfirmed){
                $.ajax({
                    url: "{{ url('backend/users') }}/" + id,
                    type: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(){
                        table.ajax.reload();
                        toastSuccess('User dihapus');
                    }
                });
            }
        });
    });

});
</script>
@endpush