@extends('backend.layouts.app')

@section('title','Manajemen Katalog Map')

@section('content')

<!-- PAGE HEADER -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div class="page-title">
                <h4 class="mb-0 font-size-18">Manajemen Katalog Map</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Aplikasi</a></li>
                    <li class="breadcrumb-item active">Katalog Map</li>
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

                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="mdi mdi-plus"></i> Tambah Katalog
                    </button>

                    <p></p>

                    <table id="katalogTable" class="table table-bordered table-sm w-100">
                        <thead>
                            <tr class="table-light">
                                <th>#</th>
                                <th>Judul Peta</th>
                                <th>Instansi</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th width="150px">Aksi</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

@include('backend.katalog.modal')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ===== TOAST ===== */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false
});

function toastSuccess(msg){ Toast.fire({icon:'success', title:msg}); }
function toastError(msg){ Toast.fire({icon:'error', title:msg}); }

/* ===== FORMAT ERROR ===== */
function formatErrors(errors){
    let html = "<ul>";
    $.each(errors,(k,v)=> html += "<li>"+v[0]+"</li>");
    html += "</ul>";
    return html;
}

/* ============================================================
   DATATABLE
   ============================================================ */
var table = $('#katalogTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('backend.katalog.datatable') }}",
    columns: [
        { data:'DT_RowIndex', orderable:false, searchable:false },
        { data:'title', name:'title' },
        { data:'publisher', name:'publisher' },
        { data:'description', name:'description', render: function(d){
            return d ? (d.length > 50 ? d.substr(0, 50) + '...' : d) : '-';
        }},
        { data:'status', name:'status' },
        { data:'action', orderable:false, searchable:false }
    ],
    language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
});

/* RESET FORM */
$('#addModal,#editModal').on('hidden.bs.modal',function(){
    $(this).find('form')[0].reset();
    $(this).find('.error-area').addClass('d-none').empty();
});

/* ============================================================
   SIMPAN KATALOG
   ============================================================ */
$('#addForm').submit(function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('backend.katalog.store') }}",
        method: "POST",
        data: formData,
        processData:false,
        contentType:false,

        success: function(res){
            $('#addModal').modal('hide');
            table.ajax.reload(null,false);
            toastSuccess(res.message);
        },

        error: function(xhr){
            if(xhr.status===422){
                $('#addModal .error-area').removeClass('d-none')
                    .html(formatErrors(xhr.responseJSON.errors));
            }else{
                toastError('Gagal menyimpan katalog');
            }
        }
    });
});

/* ============================================================
   TAMPILKAN FORM EDIT
   ============================================================ */
$(document).on('click','.editBtn',function(){
    let id = $(this).data('id');

    $.get("{{ url('backend/katalog') }}/"+id, function(res){

        $('#edit_id').val(res.id);
        $('#edit_data_spasial_id').val(res.data_spasial_id);
        $('#edit_title').val(res.title);
        $('#edit_publisher').val(res.publisher);
        $('#edit_description').val(res.description);
        $('#edit_status_publish').val(res.status_publish);

        $('#editModal').modal('show');
    });
});

/* ============================================================
   UPDATE KATALOG
   ============================================================ */
$('#editForm').submit(function(e){
    e.preventDefault();

    let id = $('#edit_id').val();
    let formData = new FormData(this);
    formData.append('_method', 'PUT');

    $.ajax({
        url: "{{ url('backend/katalog') }}/" + id,
        method: "POST",
        data: formData,
        processData:false,
        contentType:false,

        success: function(res){
            $('#editModal').modal('hide');
            table.ajax.reload(null,false);
            toastSuccess(res.message);
        },

        error: function(xhr){
            if(xhr.status===422){
                $('#editModal .error-area').removeClass('d-none')
                    .html(formatErrors(xhr.responseJSON.errors));
            }else{
                toastError('Gagal memperbarui katalog');
            }
        }
    });
});

/* ============================================================
   DELETE
   ============================================================ */
$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title: 'Hapus katalog?',
        text: 'Data akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus'
    }).then((r)=>{
        if(r.isConfirmed){
            $.ajax({
                url: "{{ url('backend/katalog') }}/"+id,
                method: "DELETE",
                data: { _token:"{{ csrf_token() }}" }
            }).done(function(res){
                table.ajax.reload(null,false);
                toastSuccess(res.message);
            }).fail(function(){
                toastError('Gagal menghapus katalog');
            });
        }
    });

});
</script>
@endpush
