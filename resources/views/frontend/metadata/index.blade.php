@extends('frontend.layouts.app')

@section('title', 'Katalog Metadata - Geoportal')

@section('content')
<div id="wrapper">
    <div class="content">
        <!-- breadcrumbs -->
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a>
                    <span>Katalog Metadata</span>
                </div>
            </div>
        </div>
        <!-- breadcrumbs end -->

        <section class="gray-bg small-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title fl-wrap">
                            <h2>Katalog Metadata (CSW / ISO 19115)</h2>
                            <p>Daftar informasi dan karakteristik detail mengenai data geospasial yang tersedia.</p>
                        </div>
                        
                        <div class="list-single-main-item fl-wrap block_box" style="padding: 20px; background: #fff; border-radius: 8px;">
                            <div class="table-responsive">
                                <table id="metaTable" class="table table-striped table-hover" style="width:100%">
                                    <thead style="background: #f8f9fa;">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="30%">Judul Metadata</th>
                                            <th width="40%">Abstrak</th>
                                            <th width="10%">Kelengkapan</th>
                                            <th width="15%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<style>
    .table-striped tbody tr:nth-of-type(odd) { background-color: #fcfcfc; }
    .table-hover tbody tr:hover { background-color: #f4f7fc; }
    #metaTable th { font-weight: 600; color: #444; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#metaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('frontend.metadata.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { data: 'abstract', name: 'abstract', orderable: false },
            { data: 'completeness', name: 'completeness', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
        }
    });
});
</script>
@endpush
