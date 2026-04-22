@extends('frontend.layouts.app')

@section('title', 'Katalog Peta Geospasial')

@section('content')
<div id="wrapper">
    <div class="content">
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a> <span>Katalog Peta</span>
                </div>
            </div>
        </div>

        <section class="gray-bg small-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title fl-wrap text-center">
                            <h4>Eksplorasi Data</h4>
                            <h2>Katalog Peta Geospasial</h2>
                        </div>
                    </div>
                </div>

                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-12">
                        <div class="list-single-main-item fl-wrap block_box" style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover" id="katalog-table" style="width:100%">
                                    <thead style="background:#f9f9f9;">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Judul Peta</th>
                                            <th>Instansi / Produsen</th>
                                            <th>Deskripsi</th>
                                            <th width="15%">Tanggal Publikasi</th>
                                            <th width="12%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@push('scripts')
<!-- Scripts section for datatables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<style>
    #katalog-table th { padding: 12px; }
    #katalog-table td { vertical-align: middle; padding: 10px; }
</style>
<!-- jQuery sudah di-load di app.blade.php, langsung load DataTables -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#katalog-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('katalog.datatable') }}",
        language: {
            processing:     "Sedang memproses...",
            search:         "Cari:",
            lengthMenu:     "Tampilkan _MENU_ data",
            info:           "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty:      "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered:   "(disaring dari _MAX_ total data)",
            zeroRecords:    "Tidak ditemukan data yang sesuai",
            emptyTable:     "Tidak ada data tersedia",
            paginate: {
                first:    "Pertama",
                previous: "Sebelumnya",
                next:     "Selanjutnya",
                last:     "Terakhir"
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'title', name: 'title'},
            {data: 'publisher', name: 'publisher'},
            {data: 'description', name: 'description', render: function(data) {
                return data ? (data.length > 50 ? data.substr(0, 50) + '...' : data) : '-';
            }},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ]
    });
});
</script>
@endpush
@endsection
