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
                <p>
                <table id="userTable" class="table table-bordered table-sm dt-responsive nowrap mt-3" width="100%">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>
    </div>
 </div>
</div>

@include('backend.users.modal')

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
            { data: 'role', orderable: false, searchable: false },
            { data: 'action', orderable: false, searchable: false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });

    // ADD USER
    $('#addUserForm').submit(function(e){
        e.preventDefault();

        $.ajax({
            url: "{{ route('backend.users.store') }}",
            method:"POST",
            data: $(this).serialize(),

            success: function(){
                $('#addModal').modal('hide');
                table.ajax.reload();
                toastSuccess('User berhasil ditambahkan');
            },

            error: function(xhr){
                if (xhr.status === 422) {
                    $('#addModal .error-area')
                        .removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Terjadi kesalahan');
                }
            }
        });
    });

    // EDIT - show data
    $(document).on('click','.editBtn',function(){
        let id = $(this).data('id');

        $.get("{{ url('backend/users') }}/" + id, function(res){

            $('#edit_id').val(res.id);
            $('#edit_name').val(res.name);
            $('#edit_email').val(res.email);

            if (res.roles.length > 0) {
                $('#edit_role').val(res.roles[0].name);
            }

            $('#editModal').modal('show');
        });
    });

    // UPDATE user
    $('#editUserForm').submit(function(e){
        e.preventDefault();

        let id = $('#edit_id').val();

        $.ajax({
            url: "{{ url('backend/users') }}/" + id,
            method: "PUT",
            data: $(this).serialize(),

            success: function(){
                $('#editModal').modal('hide');
                table.ajax.reload();
                toastSuccess('User berhasil diperbarui');
            },

            error: function(xhr){
                if (xhr.status === 422) {
                    $('#editModal .error-area')
                        .removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else { toastError('Gagal memperbarui user'); }
            }
        });
    });

    // DELETE
    $(document).on('click','.deleteBtn',function(){

        let id = $(this).data('id');

        Swal.fire({
            title: "Hapus User?",
            text: "Data tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#e3342f",
            confirmButtonText: "Ya, hapus"
        }).then(result=>{
            if(result.isConfirmed){

                $.ajax({
                    url: "{{ url('backend/users') }}/" + id,
                    method: "DELETE",
                    data: { _token:"{{ csrf_token() }}" },

                    success: function(){
                        table.ajax.reload();
                        toastSuccess('User dihapus');
                    },
                    error: ()=>toastError('Gagal menghapus user')
                });
            }
        });
    });

});

function formatErrors(errors){
    let html="<ul>";
    $.each(errors,(k,v)=> html+="<li>"+v[0]+"</li>");
    html+="</ul>";
    return html;
}

</script>
@endpush
