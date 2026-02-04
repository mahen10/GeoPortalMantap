@extends('backend.layouts.app')

@section('title','Pengelolaan Data Spasial')

@section('content')
<p>d<br>p<p>d<br>p<p>d<br>p
<div class="page-content-wrapper">
    <div class="card">
        <div class="card-body">

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="mdi mdi-upload"></i> Unggah Data Spasial
            </button>

            <table id="dataSpasialTable" class="table table-bordered w-100">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Format</th>
                        <th>Ukuran</th>
                        <th>Status</th>
                        <th width="120">Preview</th>
                    </tr>
                </thead>
            </table>

        </div>
    </div>
</div>

@include('backend.data_spasial.modal_upload')

{{-- ================= MODAL PREVIEW MAP ================= --}}
<div class="modal fade" id="mapModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Layer WMS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="map" style="height:600px;"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
let map;
let wmsLayer;

$(function () {

    // ================= DATATABLE =================
    let table = $('#dataSpasialTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.data_spasial.datatable') }}",
        columns: [
            { data: 'title' },
            { data: 'spatial_format' },
            {
                data: 'file_size',
                render: function(data){
                    return (data / 1024 / 1024).toFixed(2) + ' MB';
                }
            },
            {
                data: 'status_publish',
                render: function(data){
                    if(data == 0) return '<span class="badge bg-warning">Draft</span>';
                    if(data == 1) return '<span class="badge bg-info">Terverifikasi</span>';
                    if(data == 2) return '<span class="badge bg-success">Publish</span>';
                }
            },
            { data: 'preview', orderable:false, searchable:false }
        ]
    });

    // ================= UPLOAD =================
    $('#uploadForm').submit(function(e){
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('backend.data_spasial.store') }}",
            method: 'POST',
            data: formData,
            processData:false,
            contentType:false,
            success: function(){
                $('#uploadModal').modal('hide');
                table.ajax.reload();
            },
            error: function(res){
                alert(res.responseJSON.error);
            }
        });
    });

    // ================= PREVIEW WMS LEAFLET =================
    $(document).on('click','.btn-preview',function(){

        let wms = $(this).data('wms');
        let layer = $(this).data('layer');

        $('#mapModal').modal('show');

        setTimeout(() => {

            if (!map) {
                map = L.map('map').setView([-2,118],5);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
                    .addTo(map);
            }

            if (wmsLayer) {
                map.removeLayer(wmsLayer);
            }

            wmsLayer = L.tileLayer.wms(wms, {
                layers: layer,
                format: 'image/png',
                transparent: true
            }).addTo(map);

        }, 400);
    });

});
</script>

@endpush
