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
let map;
let wmsLayer;

$(function () {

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


   // ================= PREVIEW OPENLAYERS =================
$(document).on('click','.btn-preview',function(){

    let wmsUrl = $(this).data('wms');
    let layerName = $(this).data('layer');

    $('#mapModal').modal('show');

    setTimeout(() => {

        if (!map) {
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
        }

        // Hapus layer lama
        if (wmsLayer) {
            map.removeLayer(wmsLayer);
        }

        // ===== WMS LAYER =====
        wmsLayer = new ol.layer.Tile({
            source: new ol.source.TileWMS({
                url: wmsUrl,
                params: {
                    'LAYERS': layerName,
                    'TILED': true
                },
                serverType: 'geoserver',
                crossOrigin: 'anonymous'
            })
        });

        map.addLayer(wmsLayer);

        // ===== AUTO ZOOM KE EXTENT =====
        fetch(wmsUrl + 
            '?service=WMS&version=1.1.1&request=GetCapabilities')
            .then(res => res.text())
            .then(text => {

                let parser = new DOMParser();
                let xml = parser.parseFromString(text, "text/xml");
                let layers = xml.getElementsByTagName("Layer");

                for (let i = 0; i < layers.length; i++) {
                    let nameNode = layers[i].getElementsByTagName("Name")[0];
                    if (nameNode && nameNode.textContent === layerName) {

                        let bbox = layers[i]
                            .getElementsByTagName("LatLonBoundingBox")[0];

                        if (bbox) {
                            let minx = parseFloat(bbox.getAttribute("minx"));
                            let miny = parseFloat(bbox.getAttribute("miny"));
                            let maxx = parseFloat(bbox.getAttribute("maxx"));
                            let maxy = parseFloat(bbox.getAttribute("maxy"));

                            let extent = ol.proj.transformExtent(
                                [minx, miny, maxx, maxy],
                                'EPSG:4326',
                                'EPSG:3857'
                            );

                            map.getView().fit(extent, { padding: [50,50,50,50] });
                        }
                    }
                }
            });

        // ===== GET FEATURE INFO =====
        map.on('singleclick', function(evt){

            let viewResolution = map.getView().getResolution();

            let url = wmsLayer.getSource().getFeatureInfoUrl(
                evt.coordinate,
                viewResolution,
                'EPSG:3857',
                {
                    'INFO_FORMAT': 'application/json'
                }
            );

            if (url) {
                fetch(url)
                    .then(res => res.json())
                    .then(data => {

                        if (data.features.length > 0) {

                            let props = data.features[0].properties;

                            let html = "<h6>Atribut:</h6><table class='table table-sm'>";
                            for (let key in props) {
                                html += `<tr>
                                    <td><b>${key}</b></td>
                                    <td>${props[key]}</td>
                                </tr>`;
                            }
                            html += "</table>";

                            $('#infoBox').html(html);
                        } else {
                            $('#infoBox').html("Tidak ada data.");
                        }
                    });
            }

        });

    }, 300);
});


});
</script>

@endpush
