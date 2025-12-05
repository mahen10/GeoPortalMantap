@extends('backend.layouts.app')

@section('title', 'Manajemen Data Spasial')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <div class="page-title">
                    <h4 class="mb-0 font-size-18">Manajemen Data Spasial</h4>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Geoportal</a></li>
                        <li class="breadcrumb-item active">Data Spasial</li>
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
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                        <i class="mdi mdi-upload"></i> Unggah Data Spasial Baru
                    </button>
                    <p>
                    <table id="dataSpasialTable" class="table table-bordered table-sm w-100">
                        <thead>
                            <tr class="table-light">
                                <th>#</th>
                                <th>UUID</th>
                                <th>Judul</th>
                                <th>Tipe</th>
                                <th>Produser</th>
                                <th>Status Publish</th>
                                <th width="150px">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Memuat Modal Upload yang sudah kita buat sebelumnya --}}
@include('backend.data_spasial.modal_upload')

@endsection

@push('scripts')
{{-- Library SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ============================================================
   DEFINISI FUNGSI HELPER (Wajib ada)
   ============================================================ */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 3000,
    timerProgressBar: true,
    showConfirmButton: false,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

function toastSuccess(message) {
    Toast.fire({
        icon: 'success',
        title: message
    });
}

function toastError(message) {
    Toast.fire({
        icon: 'error',
        title: message
    });
}

function formatErrors(errors) {
    let html = "<ul>";
    $.each(errors, (k, v) => html += "<li>" + v[0] + "</li>");
    html += "</ul>";
    return html;
}

/* ============================================================
   SETUP DATATABLES DAN AJAX
   ============================================================ */
$(function () {

    // Inisialisasi DataTables
    var table = $('#dataSpasialTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.data_spasial.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'uuid', name: 'uuid' },
            { data: 'title', name: 'title' },
            { data: 'type', name: 'type' },
            { data: 'producer', name: 'producer', orderable:false },
            { data: 'status', name: 'status', orderable:false }, // Menggunakan kolom 'status' dari Controller
            { data: 'action', name: 'action', orderable:false, searchable:false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });

    // Reset form dan error area saat modal ditutup
    $('#uploadModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('.error-area').addClass('d-none').empty();
    });

    // ============================================================
    // UPLOAD DATA SPASIAL (MENGGUNAKAN FORMDATA)
    // ============================================================
    $('#uploadForm').submit(function (e) {
        e.preventDefault();

        var form = $(this);
        var formData = new FormData(form[0]); // Wajib untuk file upload

        $.ajax({
            url: "{{ route('backend.data_spasial.store') }}",
            method: "POST",
            data: formData,
            processData: false, // Penting: Jangan memproses data
            contentType: false, // Penting: Jangan menyetel header content type
            beforeSend: function() {
                // Tampilkan indikator loading atau disable tombol
                form.find('button[type="submit"]').prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin"></i> Processing...');
            },
            success: function (res) {
                $('#uploadModal').modal('hide');
                table.ajax.reload(null, false); // Reload tabel
                toastSuccess(res.message);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    // Validation Error dari Laravel
                    $('#uploadModal .error-area').removeClass('d-none').html(formatErrors(xhr.responseJSON.errors));
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    // Custom Error Message dari Controller (misal, error GeoServer)
                    toastError(xhr.responseJSON.message);
                }
                else {
                    // General 500 Error
                    toastError('Gagal mengunggah data spasial. Silakan cek log server.');
                }
            },
            complete: function() {
                 // Kembalikan tombol ke keadaan semula
                form.find('button[type="submit"]').prop('disabled', false).html('<i class="mdi mdi-upload"></i> Unggah & Simpan');
            }
        });
    });

    // ============================================================
    // DELETE DATA SPASIAL
    // ============================================================
    $(document).on('click', '.deleteBtn', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Data Spasial?',
            text: 'Data, file, dan relasi GeoServer akan dihapus. Aksi ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus Permanen!',
            cancelButtonText: 'Batal'
        }).then((r)=>{
            if (r.isConfirmed) {
                $.ajax({
                    url: "{{ url('backend/data_spasial') }}/"+id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" }
                }).done(function(res){
                    table.ajax.reload(null,false);
                    toastSuccess(res.message);
                }).fail(function(xhr){
                    toastError(xhr.responseJSON.message || 'Gagal menghapus data.');
                });
            }
        });
    });

});
</script>
@endpush