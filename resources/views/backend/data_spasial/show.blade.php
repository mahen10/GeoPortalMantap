@extends('backend.layouts.app')

@section('title', 'Detail Data Spasial: ' . $dataSpasial->title)

@section('content')

    {{-- Masukkan CSS OpenLayers --}}
    @push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v7.3.0/ol.css">
    <style>
        #map {
            width: 100%;
            height: 500px;
            border: 1px solid #ccc;
        }
    </style>
    @endpush

    <div class="row">
        {{-- ... Header, Breadcrumb ... --}}
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Preview Data Layer (Draft)</h5>
                </div>
                <div class="card-body">
    @if ($dataSpasial->type === 'vector' && $mainFile)
        <div id="map" style="width: 100%; height: 500px;"></div>
    @else
        @endif
</div>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Detail dan Metadata Teknis</h5>
                </div>
                <div class="card-body">
                    {{-- Tampilkan detail dataSpasial dan file --}}
                    <ul>
                        <li>**Judul:** {{ $dataSpasial->title }}</li>
                        <li>**Tipe Data:** {{ $dataSpasial->type }}</li>
                        <li>**Sistem Referensi (SRS):** {{ $dataSpasial->srs }}</li>
                        <li>**BBOX:** {{ implode(', ', $dataSpasial->bbox) }}</li>
                        <li>**File Utama:** {{ $mainFile->filename ?? 'N/A' }}</li>
                    </ul>
                    {{-- Tampilkan daftar SpatialFile --}}
                    <h6>Daftar File Terkait ({{ $dataSpasial->files->count() }})</h6>
                    <ul>
                        @foreach ($dataSpasial->files as $file)
                            <li>{{ $file->filename }} (Role: {{ $file->file_role }})</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/ol@v7.3.0/dist/ol.js"></script>
<script>
$(document).ready(function() {
    
    // Hanya inisialisasi peta jika data adalah vektor dan file utama ada
    if ($('#map').length) {
        
        // 1. Inisialisasi Peta Dasar (OpenStreetMap)
        const map = new ol.Map({
            target: 'map',
            layers: [
                new ol.layer.Tile({
                    source: new ol.source.OSM()
                })
            ],
            view: new ol.View({
                center: ol.proj.fromLonLat([106.8, -6.2]), // Contoh koordinat Jakarta
                zoom: 10
            })
        });

        // 2. Load Data GeoJSON dari Endpoint Laravel
        const geoJsonSource = new ol.source.Vector({
            url: "{{ route('backend.data_spasial.preview', $dataSpasial->id) }}",
            format: new ol.format.GeoJSON(),
            // Penting: Pastikan data GeoJSON yang dikembalikan dalam EPSG:4326
        });
        
        const vectorLayer = new ol.layer.Vector({
            source: geoJsonSource,
            style: new ol.style.Style({
                stroke: new ol.style.Stroke({
                    color: 'rgba(255, 0, 0, 0.7)',
                    width: 3
                }),
                fill: new ol.style.Fill({
                    color: 'rgba(255, 0, 0, 0.1)'
                })
            })
        });

        map.addLayer(vectorLayer);
        
        // 3. Zoom ke Ekstensi Layer (BBOX) setelah data dimuat
        geoJsonSource.on('addfeature', function() {
            if (geoJsonSource.getFeatures().length > 0) {
                 const extent = geoJsonSource.getExtent();
                 map.getView().fit(extent, { padding: [50, 50, 50, 50], duration: 1000 });
            }
        });
    }
});
</script>
@endpush