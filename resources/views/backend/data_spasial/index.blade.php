@extends('backend.layouts.app')

@section('title','Pengelolaan Data Spasial')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <div class="page-title">
                    <h4 class="mb-0 font-size-18">Pengelolaan Data Spasial</h4>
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
                            <th>Judul Data</th>
                            <th>Produsen</th>
                            <th>Tipe</th>
                            <th>KUGI</th>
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

{{-- Modal Upload --}}
@include('backend.data_spasial.modal_upload') 

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Tambahkan library untuk progress bar (opsional) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script> 

<script>
// (FUNGSI TOAST DAN FORMAT ERRORS SAMA SEPERTI YANG ANDA BERIKAN)
// ...
const Toast = Swal.mixin({ /* ... */ });
function toastSuccess(message) { /* ... */ }
function toastError(message) { /* ... */ }
function formatErrors(errors) { /* ... */ }
// ...

$(function () {

    var table = $('#dataSpasialTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.data_spasial.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'title', name: 'title' },
            { data: 'producer_name', name: 'producer_name' },
            { data: 'type', name: 'type' },
            { data: 'kugi_name', name: 'kugi_name' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable:false, searchable:false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });


    // ... (DataTable Initialization) ...

    // Reset on modal close
    $('#uploadModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('.error-area').addClass('d-none').empty();
        
        // Sembunyikan semua indikator
        $('#loadingOverlay').hide();
        $('#progressBarContainer').hide();
        $('#progressBar').css('width', '0%').text('0%');
        
        // Aktifkan kembali tombol
        $('#btnUpload').prop('disabled', false).html('<i class="mdi mdi-cloud-upload"></i> Unggah & Analisis');
        $('#cancelUploadBtn').prop('disabled', false);
    });

    // UPLOAD FILE & ANALISIS
    $('#uploadForm').submit(function (e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData(form[0]);
        
        // Nonaktifkan tombol untuk mencegah double click
        $('#btnUpload').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengunggah...');
        $('#cancelUploadBtn').prop('disabled', true);
        
        // Tampilkan progress bar (di dalam overlay)
        $('#loadingOverlay').show(); // Tampilkan overlay di awal
        $('#progressBarContainer').show();

        $.ajax({
            url: "{{ route('backend.data_spasial.upload_file') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            timeout: 0, // PENTING: Set timeout ke 0 agar tidak ter-timeout oleh jQuery untuk proses analisis yang lama
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                // FASE 1: Progress Upload
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = (evt.loaded / evt.total) * 100;
                        $('#progressBar').css('width', percentComplete + '%').text(Math.round(percentComplete) + '%');
                    }
                }, false);
                
                // Setelah upload selesai, progress bar akan mencapai 100%, 
                // dan proses beralih ke FASE 2: Analisis (Server-Side)
                xhr.addEventListener("load", function() {
                    $('#btnUpload').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menganalisis...');
                    $('#progressBar').css('width', '100%').text('100% - Menunggu Analisis Server...');
                    
                    // Tampilkan pesan analisis yang lebih jelas
                    $('#loadingOverlay h5').text('Sedang Menganalisis Data...');
                    $('#loadingOverlay p').show(); // Tampilkan pesan jangan menutup jendela
                    
                }, false);
                return xhr;
            },
            success: function (res) {
                $('#uploadModal').modal('hide');
                table.ajax.reload(null, false);
                toastSuccess(res.message);
            },
            error: function (xhr) {
                $('#loadingOverlay').hide();
                $('#btnUpload').prop('disabled', false).html('<i class="mdi mdi-cloud-upload"></i> Unggah & Analisis');
                $('#cancelUploadBtn').prop('disabled', false);
                
                if (xhr.status === 422) {
                    $('#uploadModal .error-area').removeClass('d-none').html(formatErrors(xhr.responseJSON.errors));
                } else if (xhr.statusText === 'timeout') {
                    toastError('Timeout: Proses analisis terlalu lama atau server sibuk. Cek kembali setting PHP `max_execution_time`.');
                } else {
                    toastError('Gagal mengunggah atau menganalisis file.');
                    console.error(xhr);
                }
            }
        });
    });
   
});
</script>
@endpush