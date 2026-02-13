@extends('backend.layouts.app')

@section('title','Pengelolaan Data Spasial')

@section('content')

<p>dd<br>dd<p>dd<br>dd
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
                        <th width="150">Preview</th>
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
        <h5 class="modal-title">Preview Spssssasial</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="map" style="width:100%; height:600px;"></div>
        <div id="infoBox" class="mt-2 p-2 border bg-light"></div>
      </div>
    </div>
  </div>
</div>


@include('backend.data_spasial.modal_upload')

@endsection







@push('scripts')
<script>

let map = null;
let vectorLayer = null;
let selectedFeature = null;

// ================= LOADING OVERLAY =================
function showLoading() {
    $('#infoBox').html(`
        <div class="text-center p-3">
            <div class="spinner-border text-primary"></div>
            <div class="mt-2">Memuat data spasial...</div>
        </div>
    `);
}

function clearInfo() {
    $('#infoBox').fadeOut(100, function(){
        $(this).html('').show();
    });
}

$(document).ready(function () {

    // ================= INIT MAP =================
    map = new ol.Map({
        target: 'map',
        renderer: 'canvas',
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

    // ================= DATATABLE =================
    let table = $('#dataSpasialTable').DataTable({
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
                    if(data == 0) return '<span class="badge bg-warning">Draft</span>';
                    if(data == 1) return '<span class="badge bg-info">Terverifikasi</span>';
                    if(data == 2) return '<span class="badge bg-success">Publish</span>';
                    return '-';
                }
            },
            { data: 'preview', orderable:false, searchable:false }
        ]
    });

    $('#uploadForm').on('submit', function(){
        setTimeout(function(){
            $('#uploadModal').modal('hide');
            table.ajax.reload();
        }, 1000);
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

            let html = "<h6>Metadata:</h6><table class='table table-sm'>";
            for (let key in props) {
                html += `<tr>
                    <td><b>${key}</b></td>
                    <td>${props[key]}</td>
                </tr>`;
            }
            html += "</table>";

            $('#infoBox').hide().html(html).fadeIn(200);

        } else {
            clearInfo();
        }
    });

    // ================= PREVIEW BUTTON =================
    $(document).on('click','.btn-preview',function(){

        let wfsUrl = $(this).data('wfs');
        let layerName = $(this).data('layer');

        $('#mapModal').modal('show');

        setTimeout(() => {

            map.updateSize(); // penting agar modal resize benar

            // Bersihkan layer lama
            map.getLayers().getArray().slice(1).forEach(layer => {
                map.removeLayer(layer);
            });

            selectedFeature = null;
            showLoading();

            let vectorSource = new ol.source.Vector({
                format: new ol.format.GeoJSON(),
                url: wfsUrl +
                    '?service=WFS&version=1.0.0&request=GetFeature' +
                    '&typeName=' + layerName +
                    '&outputFormat=application/json',
                strategy: ol.loadingstrategy.all
            });

            vectorLayer = new ol.layer.Vector({
                source: vectorSource,
                style: defaultStyle,
                declutter: true,
                updateWhileAnimating: false,
                updateWhileInteracting: false
            });

            map.addLayer(vectorLayer);

            vectorSource.once('change', function() {
                if (vectorSource.getState() === 'ready') {

                    clearInfo();

                    let extent = vectorSource.getExtent();

                    if (!ol.extent.isEmpty(extent)) {
                        map.getView().fit(extent, {
                            padding: [80,80,80,80],
                            duration: 600,
                            maxZoom: 16
                        });
                    }
                }
            });

        }, 300);
    });

    // ================= RESET SAAT MODAL DITUTUP =================
    $('#mapModal').on('hidden.bs.modal', function () {

        clearInfo();

        if (selectedFeature) {
            selectedFeature.setStyle(defaultStyle);
            selectedFeature = null;
        }

        if (vectorLayer) {
            map.removeLayer(vectorLayer);
            vectorLayer = null;
        }
    });

});

// ================= STYLE DEFAULT =================
function defaultStyle(feature) {
    return new ol.style.Style({
        stroke: new ol.style.Stroke({
            color: '#0066ff',
            width: 2
        }),
        fill: new ol.style.Fill({
            color: 'rgba(0,102,255,0.2)'
        }),
        image: new ol.style.Circle({
            radius: 5,
            fill: new ol.style.Fill({ color: '#0066ff' }),
            stroke: new ol.style.Stroke({ color: '#ffffff', width: 1 })
        })
    });
}

// ================= STYLE HIGHLIGHT =================
function highlightStyle(feature) {
    return new ol.style.Style({
        stroke: new ol.style.Stroke({
            color: '#ff0000',
            width: 3
        }),
        fill: new ol.style.Fill({
            color: 'rgba(255,0,0,0.35)'
        }),
        image: new ol.style.Circle({
            radius: 7,
            fill: new ol.style.Fill({ color: '#ff0000' }),
            stroke: new ol.style.Stroke({ color: '#ffffff', width: 2 })
        })
    });
}

$('#mapModal').on('hidden.bs.modal', function () {

    // Hapus metadata
    $('#infoBox').html('');

    // Reset highlight
    if (selectedFeature) {
        selectedFeature.setStyle(defaultStyle);
        selectedFeature = null;
    }

    // Hapus layer vector
    if (vectorLayer) {
        map.removeLayer(vectorLayer);
        vectorLayer = null;
    }
});


</script>
@endpush










