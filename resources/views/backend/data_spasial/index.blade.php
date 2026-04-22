@extends('backend.layouts.app')

@section('title','Pengelolaan Data Spasial')

@section('content')
<br>dd<p>ddd<br>ddd
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@latest/ol.css">
<script src="https://cdn.jsdelivr.net/npm/ol@latest/dist/ol.js"></script>

<div class="page-content-wrapper">
    <div class="card">
        <div class="card-body">

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="mdi mdi-upload"></i> Unggah Data Spasial
            </button>

            <table id="dataSpasialTable" class="table table-bordered w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Format</th>
                        <th>Ukuran</th>
                        <th>Status</th>
                        <th>Metadata</th>
                         <th width="150">Preview Geomerty</th>
                    </tr>
                </thead>
            </table>

        </div>
    </div>
</div>

{{-- ================= MAP MODAL ================= --}}
<div class="modal fade" id="mapModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Spasial</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="map" style="width:100%; height:600px;"></div>
        <div id="infoBox" class="mt-2 p-2 border bg-light"></div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="metadataModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Kelola Metadata</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form id="metadataForm">

<div class="modal-body">

<input type="hidden" id="metadata_uuid">

<div class="mb-3">
<label>Title</label>
<input type="text" name="title" class="form-control">
</div>

<div class="mb-3">
<label>Abstract</label>
<textarea name="abstract" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Lineage</label>
<textarea name="lineage" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Distribution Format</label>
<input type="text" name="distribution_format" class="form-control">
</div>

<div class="mb-3">
<label>Organization</label>
<input type="text" name="organization" class="form-control">
</div>

<div class="mb-3">
<label>Contact Name</label>
<input type="text" name="individual_name" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Role</label>
<input type="text" name="role" class="form-control" value="pointOfContact">
</div>

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-success">
Simpan Metadata
</button>
</div>

</form>

</div>
</div>
</div>

@include('backend.data_spasial.modal_upload')

@endsection

@push('scripts')
<script>



// =======================================================
// UPLOAD AJAX + PROGRESS BAR (TIDAK MENGGANGGU MAP)
// =======================================================
$('#uploadForm').on('submit', function(e){
    e.preventDefault();

    let fileInput = $('#uploadFile')[0];
    let file = fileInput.files[0];

    if(!file){
        Swal.fire({
            icon: 'warning',
            title: 'File belum dipilih',
            text: 'Silakan pilih file terlebih dahulu.'
        });
        return;
    }

    // ================= VALIDASI FORMAT =================
    let allowedExt = ['zip','geojson','json','kml','gpkg','tif','tiff'];
    let fileExt = file.name.split('.').pop().toLowerCase();

    if(!allowedExt.includes(fileExt)){
        Swal.fire({
            icon: 'error',
            title: 'Format tidak didukung',
            html: `
                Format yang diperbolehkan:<br><br>
                <b>ZIP (Shapefile)</b><br>
                <b>GeoJSON / JSON</b><br>
                <b>KML</b><br>
                <b>GPKG</b><br>
                <b>GeoTIFF (TIF/TIFF)</b>
            `
        });
        return;
    }

    let formData = new FormData(this);

    $('#uploadBtn').prop('disabled', true);
    $('#uploadProgressWrapper').removeClass('d-none');
    $('#uploadProgress')
        .css('width','0%')
        .text('0%')
        .removeClass('bg-success')
        .addClass('progress-bar-animated');

    $.ajax({
        xhr: function(){
            let xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt){
                if(evt.lengthComputable){
                    let percent = Math.round((evt.loaded / evt.total) * 100);

                    $('#uploadProgress')
                        .css('width', percent + '%')
                        .text(percent + '%');

                    if(percent === 100){
                        $('#uploadProgress')
                            .removeClass('progress-bar-animated')
                            .addClass('bg-success');
                    }
                }
            }, false);
            return xhr;
        },
        url: $('#uploadForm').attr('action'),
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){

            setTimeout(function(){

                Swal.fire({
                    icon: 'success',
                    title: 'Upload Berhasil',
                    text: 'Data spasial berhasil dipublish ke GeoServer.',
                    timer: 2000,
                    showConfirmButton: false
                });

                $('#uploadModal').modal('hide');
                $('#uploadForm')[0].reset();
                $('#uploadProgressWrapper').addClass('d-none');
                $('#uploadBtn').prop('disabled', false);

                $('#dataSpasialTable').DataTable().ajax.reload();

            }, 500);
        },
        error: function(xhr){

            let message = 'Terjadi kesalahan saat upload.';

            if(xhr.responseJSON && xhr.responseJSON.message){
                message = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: 'error',
                title: 'Upload Gagal',
                text: message
            });

            $('#uploadBtn').prop('disabled', false);
            $('#uploadProgressWrapper').addClass('d-none');
        }
    });
});


// =======================================================
// RESET PROGRESS SAAT MODAL DITUTUP
// =======================================================
$('#uploadModal').on('hidden.bs.modal', function () {

    $('#uploadForm')[0].reset();

    $('#uploadProgressWrapper').addClass('d-none');

    $('#uploadProgress')
        .css('width','0%')
        .text('0%')
        .removeClass('bg-success')
        .addClass('progress-bar-animated');

    $('#uploadBtn').prop('disabled', false);
});






let map = null;
let vectorLayer = null;
let rasterLayer = null;
let selectedFeature = null;
let hoverFeature = null;

// ================= LOADING =================
function showLoading() {
    $('#infoBox').html(`
        <div class="text-center p-3">
            <div class="spinner-border text-primary"></div>
            <div class="mt-2">Memuat data spasial...</div>
        </div>
    `);
}

function clearInfo() {
    $('#infoBox').html('');
}

// ================= AUTO GEOMETRY STYLE =================
function getGeometryType(feature) {
    return feature.getGeometry().getType();
}

function defaultStyle(feature) {

    let type = getGeometryType(feature);

    if (type === 'Point' || type === 'MultiPoint') {
        return new ol.style.Style({
            image: new ol.style.Circle({
                radius: 6,
                fill: new ol.style.Fill({ color: '#0066ff' }),
                stroke: new ol.style.Stroke({ color: '#ffffff', width: 2 })
            })
        });
    }

    if (type === 'LineString' || type === 'MultiLineString') {
        return new ol.style.Style({
            stroke: new ol.style.Stroke({
                color: '#0066ff',
                width: 3
            })
        });
    }

    return new ol.style.Style({
        stroke: new ol.style.Stroke({
            color: '#0066ff',
            width: 2
        }),
        fill: new ol.style.Fill({
            color: 'rgba(0,102,255,0.2)'
        })
    });
}

function hoverStyle(feature) {

    let type = getGeometryType(feature);

    if (type === 'Point' || type === 'MultiPoint') {
        return new ol.style.Style({
            image: new ol.style.Circle({
                radius: 8,
                fill: new ol.style.Fill({ color: '#ffaa00' }),
                stroke: new ol.style.Stroke({ color: '#ffffff', width: 3 })
            })
        });
    }

    if (type === 'LineString' || type === 'MultiLineString') {
        return new ol.style.Style({
            stroke: new ol.style.Stroke({
                color: '#ffaa00',
                width: 5
            })
        });
    }

    return new ol.style.Style({
        stroke: new ol.style.Stroke({
            color: '#ffaa00',
            width: 3
        }),
        fill: new ol.style.Fill({
            color: 'rgba(255,170,0,0.25)'
        })
    });
}

function highlightStyle(feature) {

    let type = getGeometryType(feature);

    if (type === 'Point' || type === 'MultiPoint') {
        return new ol.style.Style({
            image: new ol.style.Circle({
                radius: 9,
                fill: new ol.style.Fill({ color: '#ff0000' }),
                stroke: new ol.style.Stroke({ color: '#ffffff', width: 3 })
            })
        });
    }

    if (type === 'LineString' || type === 'MultiLineString') {
        return new ol.style.Style({
            stroke: new ol.style.Stroke({
                color: '#ff0000',
                width: 6
            })
        });
    }

    return new ol.style.Style({
        stroke: new ol.style.Stroke({
            color: '#ff0000',
            width: 3
        }),
        fill: new ol.style.Fill({
            color: 'rgba(255,0,0,0.35)'
        })
    });
}

$(document).ready(function () {

    // ================= INIT MAP =================
    map = new ol.Map({
        target: 'map',
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM()
            })
        ],
        view: new ol.View({
            center: ol.proj.fromLonLat([118, -2]),
            zoom: 5
        })
    });

    // Fix modal sizing
    $('#mapModal').on('shown.bs.modal', function () {
        map.updateSize();
        map.render();
    });

    // ================= DATATABLE =================
    $('#dataSpasialTable').DataTable({

    processing: true,
    serverSide: true,

    ajax: "{{ route('backend.data_spasial.datatable') }}",

    columns: [

        { data: 'DT_RowIndex', orderable:false, searchable:false },

        { data: 'title' },

        { data: 'spatial_format' },

        {
            data: 'file_size',
            render: function(data){
                if (!data) return '-';
                return (data / 1024 / 1024).toFixed(2) + ' MB';
            }
        },

        {
            data: 'status_publish',
            render: function(data){

                if(data == 0)
                    return '<span class="badge bg-warning">Draft</span>';

                if(data == 1)
                    return '<span class="badge bg-info">Terverifikasi</span>';

                if(data == 2)
                    return '<span class="badge bg-success">Publish</span>';

                return '-';
            }
        },

        { data: 'metadata', orderable:false, searchable:false },

        { data: 'preview', orderable:false, searchable:false }

    ]

});

    // ================= PREVIEW =================
    $(document).on('click','.btn-preview',function(){

        let wfsProxy  = $(this).data('wfs-proxy');
        let workspace = $(this).data('workspace');
        let layerName = $(this).data('layer');
        let type      = $(this).data('type');
        let bboxRaw   = $(this).data('bbox');

        $('#mapModal').modal('show');

        setTimeout(() => {

            map.updateSize();
            map.render();

            if(vectorLayer){ map.removeLayer(vectorLayer); vectorLayer = null; }
            if(rasterLayer){ map.removeLayer(rasterLayer); rasterLayer = null; }

            selectedFeature = null;
            hoverFeature = null;
            clearInfo();

            if(type === 'vector') {

                showLoading();

                // Gunakan proxy lokal agar tidak kena CORS
                let proxyUrl = wfsProxy
                    + '?workspace=' + encodeURIComponent(workspace)
                    + '&service=WFS&version=1.0.0&request=GetFeature'
                    + '&typeName=' + encodeURIComponent(layerName)
                    + '&outputFormat=application/json';

                let vectorSource = new ol.source.Vector({
                    format: new ol.format.GeoJSON(),
                    url: proxyUrl
                });

                vectorLayer = new ol.layer.Vector({
                    source: vectorSource,
                    style: defaultStyle
                });

                map.addLayer(vectorLayer);

                vectorSource.once('change', function() {
                    if (vectorSource.getState() === 'ready') {
                        let extent = vectorSource.getExtent();
                        if (!ol.extent.isEmpty(extent)) {
                            map.getView().fit(extent, {
                                padding: [60,60,60,60],
                                duration: 800,
                                maxZoom: 16
                            });
                        }
                        clearInfo();
                    }
                });

                // Fallback: jika ada bbox di database, zoom ke sana
                if (bboxRaw && Array.isArray(bboxRaw) && bboxRaw.length === 4) {
                    let extent = ol.proj.transformExtent(
                        [bboxRaw[0], bboxRaw[1], bboxRaw[2], bboxRaw[3]],
                        'EPSG:4326', 'EPSG:3857'
                    );
                    map.getView().fit(extent, { padding: [60,60,60,60], duration: 600, maxZoom: 15 });
                }
            }

            if(type === 'raster') {

                // Gunakan WMS proxy
                rasterLayer = new ol.layer.Tile({
                    source: new ol.source.TileWMS({
                        url: '/wms-proxy',
                        params: {
                            'LAYERS': layerName,
                            'TILED': true,
                            'FORMAT': 'image/png'
                        },
                        serverType: 'geoserver'
                    })
                });

                map.addLayer(rasterLayer);

                if (bboxRaw && Array.isArray(bboxRaw) && bboxRaw.length === 4) {
                    let extent = ol.proj.transformExtent(
                        [bboxRaw[0], bboxRaw[1], bboxRaw[2], bboxRaw[3]],
                        'EPSG:4326', 'EPSG:3857'
                    );
                    map.getView().fit(extent, { padding: [60,60,60,60], duration: 600, maxZoom: 15 });
                } else {
                    map.getView().setZoom(8);
                }

                $('#infoBox').html(`
                    <div class="alert alert-info">
                        Raster layer — klik tidak menampilkan atribut.
                    </div>
                `);
            }

        }, 300);
    });

    // ================= HAPUS DATA SPASIAL =================
    $(document).on('click', '.btn-hapus', function(){
        let uuid  = $(this).data('uuid');
        let title = $(this).data('title');

        Swal.fire({
            title: 'Hapus Data Spasial?',
            html: `Data <b>${title}</b> akan dihapus permanen beserta layer di GeoServer.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Hapus!'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/backend/data_spasial/' + uuid,
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        Swal.fire({ icon: 'success', title: 'Dihapus!', text: res.message, timer: 1500, showConfirmButton: false });
                        $('#dataSpasialTable').DataTable().ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus data.' });
                    }
                });
            }
        });
    });

    // ================= CLICK FEATURE =================
    map.on('singleclick', function(evt){

        if (!vectorLayer) return;

        let feature = map.forEachFeatureAtPixel(evt.pixel, f => f);

        if (selectedFeature) {
            selectedFeature.setStyle(defaultStyle);
            selectedFeature = null;
        }

        if (feature) {

            selectedFeature = feature;
            feature.setStyle(highlightStyle);

            let props = feature.getProperties();
            delete props.geometry;

            let html = "<h6 style='color:#0066ff;'>📍 Informasi Fitur:</h6><table class='table table-sm table-bordered'>";
            for (let key in props) {
                if (key === 'wkb_geometry') continue;
                html += `<tr><td><b>${key}</b></td><td>${props[key] ?? '-'}</td></tr>`;
            }
            html += "</table>";

            $('#infoBox').html(html);
        } else {
            clearInfo();
        }
    });

    // ================= HOVER =================
    map.on('pointermove', function(evt){

        if (!vectorLayer) return;
        if (evt.dragging) return;

        let feature = map.forEachFeatureAtPixel(evt.pixel, f => f);

        map.getTargetElement().style.cursor = feature ? 'pointer' : '';

        if (hoverFeature && hoverFeature !== selectedFeature) {
            hoverFeature.setStyle(defaultStyle);
            hoverFeature = null;
        }

        if (feature && feature !== selectedFeature) {
            hoverFeature = feature;
            feature.setStyle(hoverStyle);
        }
    });

    // ================= RESET SAAT MODAL TUTUP =================
    $('#mapModal').on('hidden.bs.modal', function () {

        clearInfo();

        if (selectedFeature) {
            selectedFeature.setStyle(defaultStyle);
            selectedFeature = null;
        }

        if (hoverFeature) {
            hoverFeature.setStyle(defaultStyle);
            hoverFeature = null;
        }

        if(vectorLayer){ map.removeLayer(vectorLayer); vectorLayer = null; }
        if(rasterLayer){ map.removeLayer(rasterLayer); rasterLayer = null; }

    });

    $(document).on('click','.btn-metadata',function(){

    let uuid  = $(this).data('uuid');
    let title = $(this).data('title');

    $('#metadata_uuid').val(uuid);

    $('#metadataModal .modal-title').text('Metadata - ' + title);

    $('#metadataForm')[0].reset();

    $('#metadataModal').modal('show');

});

});
</script>
@endpush
