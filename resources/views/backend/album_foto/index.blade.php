@extends('backend.layouts.app')

@section('title', 'Manajemen Galeri Foto')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div class="page-title">
                <h4 class="mb-0 font-size-18">Manajemen Galeri Foto</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Publikasi</a></li>
                    <li class="breadcrumb-item active">Galeri Foto</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="page-content-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="mdi mdi-plus"></i> Tambah Foto
                    </button>
                    
                    <table id="fotoTable" class="table table-bordered table-sm w-100">
                        <thead>
                            <tr class="table-light">
                                <th>#</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include('backend.album_foto.modal')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const Toast = Swal.mixin({
    toast: true, position: 'top-end', timer: 2000, timerProgressBar: true, showConfirmButton: false
});

function toastSuccess(msg){ Toast.fire({icon:'success', title:msg}); }
function toastError(msg){ Toast.fire({icon:'error', title:msg}); }

function formatErrors(errors){
    let html = "<ul>";
    $.each(errors,(k,v)=> html += "<li>"+v[0]+"</li>");
    html += "</ul>";
    return html;
}

$(function () {
    var table = $('#fotoTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.album_foto.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'gambar', orderable:false, searchable:false },
            { data: 'judul', name: 'judul' },
            { data: 'kategori', name: 'kategori' },
            { data: 'action', orderable:false, searchable:false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });

    $('#addModal').on('hidden.bs.modal', function () {
        $('#addForm')[0].reset();
        $('.error-area').addClass('d-none').empty();
    });

    $('#addForm').submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('backend.album_foto.store') }}",
            method: "POST",
            data: formData,
            processData: false, contentType: false,
            success: function (res) {
                $('#addModal').modal('hide');
                table.ajax.reload(null, false);
                toastSuccess(res.message);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#addModal .error-area').removeClass('d-none').html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal mengupload foto');
                }
            }
        });
    });

    $(document).on('click', '.deleteBtn', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus foto?', text: 'Data akan dihapus permanen.', icon: 'warning',
            showCancelButton: true, confirmButtonText: 'Ya, hapus'
        }).then((r)=>{
            if (r.isConfirmed) {
                $.ajax({
                    url: "{{ url('backend/album_foto') }}/"+id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" }
                }).done(function(res){
                    table.ajax.reload(null,false);
                    toastSuccess(res.message);
                }).fail(function(){
                    toastError('Gagal menghapus foto');
                });
            }
        });
    });
});
</script>
@endpush