@extends('backend.layouts.app')

@section('title','Manajemen OPD')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div class="page-title">
                <h4 class="mb-0 font-size-18">Manajemen OPD</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Master Data</li>
                    <li class="breadcrumb-item active">OPD</li>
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
                    <i class="mdi mdi-plus"></i> Tambah OPD
                </button>

                <p>

                <table id="opdTable" class="table table-bordered table-sm w-100">
                    <thead>
                        <tr class="table-light">
                            <th>#</th>
                            <th>Nama OPD</th>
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

@include('backend.opd.modal')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

/* ============================================================
   TOAST
   ============================================================ */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false
});

function toastSuccess(message) {
    Toast.fire({ icon: 'success', title: message });
}

function toastError(message) {
    Toast.fire({ icon: 'error', title: message });
}

function formatErrors(errors) {
    let html = "<ul>";
    $.each(errors, (k, v) => html += "<li>" + v[0] + "</li>");
    html += "</ul>";
    return html;
}

$(function () {

    var table = $('#opdTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.opd.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'nama_opd', name:'nama_opd' },
            { data: 'is_active', name:'is_active' },
            { data: 'action', orderable:false, searchable:false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });

    $('#addModal, #editModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('.error-area').addClass('d-none').empty();
    });

    // ADD
    $('#addForm').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('backend.opd.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function (res) {
                $('#addModal').modal('hide');
                table.ajax.reload(null, false);
                toastSuccess(res.message);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#addModal .error-area')
                        .removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal menyimpan OPD');
                }
            }
        });
    });

    // EDIT OPEN
    $(document).on('click', '.editBtn', function () {
        var id = $(this).data('id');

        $.get("{{ url('backend/opd') }}/"+id, function (res) {
            $('#edit_id').val(res.id);
            $('#edit_nama_opd').val(res.nama_opd);
            $('#edit_is_active').prop('checked', res.is_active);
            $('#editModal').modal('show');
        });
    });

    // UPDATE
    $('#editForm').submit(function (e) {
        e.preventDefault();
        var id = $('#edit_id').val();

        $.ajax({
            url: "{{ url('backend/opd') }}/" + id,
            method: "PUT",
            data: $(this).serialize(),
            success: function (res) {
                $('#editModal').modal('hide');
                table.ajax.reload(null, false);
                toastSuccess(res.message);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#editModal .error-area')
                        .removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal memperbarui OPD');
                }
            }
        });
    });

    // DELETE
    $(document).on('click', '.deleteBtn', function () {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Hapus OPD?',
            text: 'Data akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus'
        }).then((r)=>{
            if (r.isConfirmed) {
                $.ajax({
                    url: "{{ url('backend/opd') }}/"+id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" }
                }).done(function(res){
                    table.ajax.reload(null,false);
                    toastSuccess(res.message);
                }).fail(function(){
                    toastError('Gagal menghapus OPD');
                });
            }
        });
    });

});
</script>
@endpush
