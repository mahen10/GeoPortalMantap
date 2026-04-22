@extends('backend.layouts.app')

@section('title','Manajemen Metadata')

@section('content')

<!-- PAGE HEADER -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div class="page-title">
                <h4 class="mb-0 font-size-18">Manajemen Metadata</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Geoportal</a></li>
                    <li class="breadcrumb-item active">Metadata</li>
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

                    <!-- BUTTON TAMBAH -->
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="mdi mdi-plus"></i> Generate Metadata
                    </button>

                    <p></p>

                    <!-- DATATABLE -->
                    <table id="metaTable" class="table table-bordered table-sm w-100">
                        <thead>
                        <tr class="table-light">
                            <th>#</th>
                            <th>Data Spasial</th>
                            <th>Instansi / Produsen</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th width="180px">Aksi</th>
                        </tr>
                        </thead>
                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

@include('backend.metadata.modal')

@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* =======================
   TOAST
======================= */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false
});
function toastSuccess(msg){ Toast.fire({icon:'success', title:msg}); }
function toastError(msg){ Toast.fire({icon:'error', title:msg}); }

/* =======================
   FORMAT ERROR
======================= */
function formatErrors(errors){
    let html = "<ul>";
    $.each(errors,(k,v)=> html += "<li>"+v[0]+"</li>");
    html += "</ul>";
    return html;
}

/* =======================
   DATATABLE
======================= */
var table = $('#metaTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('backend.metadata.datatable') }}",
    columns: [
        { data:'DT_RowIndex', orderable:false, searchable:false },
        { data:'data_spasial_title', name:'dataSpasial.title' },
        { data:'publisher', name:'publisher', defaultContent: '-' },
        { data:'status_badge', name:'status', orderable:false, searchable:false },
        { data:'created_at', name:'created_at' },
        { data:'action', orderable:false, searchable:false }
    ],
    language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
});

/* RESET FORM */
$('#addModal,#editModal').on('hidden.bs.modal',function(){
    $(this).find('form')[0].reset();
    $(this).find('.error-area').addClass('d-none').empty();
});

/* =======================
   SIMPAN (GENERATE METADATA)
======================= */
$('#addForm').submit(function(e){
    e.preventDefault();

    let fd = new FormData(this);

    $.ajax({
        url: "{{ route('backend.metadata.store') }}",
        method: "POST",
        data: fd,
        processData:false,
        contentType:false,

        success: function(res){
            $('#addModal').modal('hide');
            table.ajax.reload(null,false);
            toastSuccess('Metadata berhasil dibuat');
        },

        error: function(xhr){
            if(xhr.status===422){
                $('#addModal .error-area').removeClass('d-none')
                    .html(formatErrors(xhr.responseJSON.errors));
            }else{
                toastError('Gagal membuat metadata');
            }
        }
    });
});

/* =======================
   EDIT (SHOW)
======================= */
$(document).on('click','.editBtn',function(){
    let id = $(this).data('id');

    $.get("{{ url('backend/metadata') }}/"+id, function(res){

        $('#edit_id').val(res.id);
        $('#edit_title').val(res.title);
        $('#edit_abstract').val(res.abstract);
        $('#edit_keywords').val(res.keywords?.join(', '));
        $('#edit_spatial_resolution').val(res.spatial_resolution);

        $('#editModal').modal('show');
    });
});

/* =======================
   UPDATE
======================= */
$('#editForm').submit(function(e){
    e.preventDefault();

    let id = $('#edit_id').val();
    let fd = new FormData(this);

    $.ajax({
        url: "{{ url('backend/metadata') }}/" + id,
        method: "POST",
        data: fd,
        processData:false,
        contentType:false,

        success: function(res){
            $('#editModal').modal('hide');
            table.ajax.reload(null,false);
            toastSuccess('Metadata diperbarui');
        },

        error: function(xhr){
            if(xhr.status===422){
                $('#editModal .error-area').removeClass('d-none')
                    .html(formatErrors(xhr.responseJSON.errors));
            }else{
                toastError('Gagal memperbarui metadata');
            }
        }
    });
});

/* =======================
   DELETE
======================= */
$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title: 'Hapus metadata?',
        text: 'Data akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus'
    }).then((r)=>{
        if(r.isConfirmed){
            $.ajax({
                url: "{{ url('backend/metadata') }}/"+id,
                method: "DELETE",
                data: { _token:"{{ csrf_token() }}" }
            }).done(function(res){
                table.ajax.reload(null,false);
                toastSuccess('Metadata dihapus');
            }).fail(function(){
                toastError('Gagal menghapus metadata');
            });
        }
    });

});

/* =======================
   WORKFLOW BUTTONS
======================= */
$(document).on('click','.verifyBtn',function(){
    let id = $(this).data('id');
    $.post("{{ url('backend/metadata') }}/"+id+"/verify",
        {_token:"{{ csrf_token() }}"},
        function(){
            table.ajax.reload(null,false);
            toastSuccess('Diverifikasi');
        }
    );
});

$(document).on('click','.approveBtn',function(){
    let id = $(this).data('id');
    $.post("{{ url('backend/metadata') }}/"+id+"/approve",
        {_token:"{{ csrf_token() }}"},
        function(){
            table.ajax.reload(null,false);
            toastSuccess('Divalidasi');
        }
    );
});

$(document).on('click','.publishBtn',function(){
    let id = $(this).data('id');
    $.post("{{ url('backend/metadata') }}/"+id+"/publish",
        {_token:"{{ csrf_token() }}"},
        function(){
            table.ajax.reload(null,false);
            toastSuccess('Dipublish');
        }
    );
});

</script>
@endpush
