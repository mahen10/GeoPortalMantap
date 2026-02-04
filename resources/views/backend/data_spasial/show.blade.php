@extends('backend.layouts.app')

@section('title', 'Detail Data Spasial')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v7.3.0/ol.css">
<style>
#map { height: 500px; width:100%; border:1px solid #ccc; }
</style>
@endpush

@section('content')

<div class="card">
    <div class="card-body">

        <h4>{{ $dataSpasial->title }}</h4>

        <ul>
            <li><b>Tipe:</b> {{ $dataSpasial->type }}</li>
            <li><b>SRS:</b> {{ $dataSpasial->srs }}</li>
            <li><b>BBOX:</b>
                @if($dataSpasial->bbox)
                    {{ implode(', ', $dataSpasial->bbox) }}
                @endif
            </li>
            <li><b>Layer GeoServer:</b> {{ $dataSpasial->qualified_layer_name }}</li>
        </ul>

        <div id="map"></div>

        <hr>

        <h5>File Terkait</h5>
        <ul>
            @foreach($dataSpasial->files as $file)
                <li>{{ $file->filename }} ({{ $file->file_role }})</li>
            @endforeach
        </ul>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/ol@v7.3.0/dist/ol.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const mapDiv = document.getElementById('map');

    // Paksa tinggi pasti ada
    mapDiv.style.height = "500px";

    const map = new ol.Map({
        target: 'map',
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM()
            })
        ],
        view: new ol.View({
            center: ol.proj.fromLonLat([106.8, -6.2]),
            zoom: 10
        })
    });

    const wmsLayer = new ol.layer.Tile({
        source: new ol.source.TileWMS({
            url: 'http://localhost:8080/geoserver/wms',
            params: {
                'LAYERS': '{{ $dataSpasial->qualified_layer_name }}',
                'TILED': true
            },
            serverType: 'geoserver'
        })
    });

    map.addLayer(wmsLayer);

    // 🔥 INI KUNCINYA
    setTimeout(function () {
        map.updateSize();
    }, 500);

});
</script>
@endpush

