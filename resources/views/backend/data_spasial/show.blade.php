@extends('backend.layouts.app')

@section('title', 'Detail Data Spasial: ' . $dataSpasial->title)

@section('content')

    {{-- Judul dan Breadcrumb --}}
    <div class="row">
        <div class="col-12">
            <h4 class="mb-0 font-size-18">Detail Data Spasial: {{ $dataSpasial->title }}</h4>
            {{-- Tambahkan breadcrumb di sini --}}
        </div>
    </div>
    <hr>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pratinjau Peta OpenLayers</h5>
                    {{-- Ini adalah DIV tempat peta akan dirender --}}
                    <div id="map-container" style="width: 100%; height: 500px; border: 1px solid #ccc;"></div>
                    
                    <h5 class="mt-4">Informasi Metadata Utama</h5>
                    <p>UUID: <code>{{ $dataSpasial->uuid }}</code></p>
                    <p>Tipe Data: {{ $dataSpasial->type }}</p>
                    <p>Status Publikasi: {{ $dataSpasial->status_publish ? 'Published' : 'Draft' }}</p>
                    <p>Produser: {{ optional($dataSpasial->producer)->name ?? 'N/A' }}</p>

                    {{-- Anda bisa menampilkan relasi files, metadata, dll. di sini --}}
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
{{-- Tempatkan semua kode JS/OpenLayers Anda di sini --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v7.3.0/ol.css">
<script src="https://cdn.jsdelivr.net/npm/ol@v7.3.0/dist/ol.js"></script>

<script>
    // Gunakan operator null-coalescing (??) untuk menghindari error jika kolom null
    const WORKSPACE = '{{ $dataSpasial->workspace ?? "ganti_dengan_ws_default_anda" }}'; 
const LAYER_NAME = '{{ $dataSpasial->layer_name ?? "ganti_dengan_layer_default_anda" }}';
    // Sesuaikan URL GeoServer lokal Anda
    const GEOSERVER_URL = '{{ env("GEOSERVER_WMS_URL", "http://localhost:8080/geoserver/") }}'; 

    function initializeMap() {
        // ... (Logika OpenLayers sama seperti yang Anda berikan)
        const wmsLayer = new ol.layer.Tile({
            title: "Data Layer",
            source: new ol.source.TileWMS({
                url: GEOSERVER_URL,
                params: {
                    'LAYERS': WORKSPACE + ':' + LAYER_NAME,
                    'TILED': true
                },
                serverType: 'geoserver',
            })
        });

        const view = new ol.View({
            center: ol.proj.fromLonLat([118.0, -1.0]),
            zoom: 5
        });

        const map = new ol.Map({
            target: 'map-container',
            layers: [
                new ol.layer.Tile({
                    title: "OSM",
                    source: new ol.source.OSM()
                }),
                wmsLayer
            ],
            view: view
        });

        // Opsional: Zoom ke extent data spasial jika bbox tersedia
        // Pastikan Anda menangani kasus ketika $dataSpasial->bbox adalah NULL atau JSON kosong
        const bbox = @json($dataSpasial->bbox ?? []); // Menggunakan ?? [] untuk default array kosong
        
        if (bbox && bbox.length === 4) {
            try {
                const extent = ol.proj.transformExtent(bbox, 'EPSG:4326', 'EPSG:3857');
                view.fit(extent, map.getSize());
            } catch (e) {
                console.error("Gagal mentransformasi BBOX:", e);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', initializeMap);
</script>
@endpush