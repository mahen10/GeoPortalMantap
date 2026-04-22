@extends('frontend.layouts.app')

@section('title', 'Detail Katalog Peta - ' . $katalog->title)

@section('content')
<div id="wrapper">
    <div class="content">
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('katalog.index') }}">Katalog Peta</a>
                    <span>Detail Peta</span>
                </div>
            </div>
        </div>

        <section class="gray-bg small-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="list-single-main-item fl-wrap block_box" style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <h2 style="font-size: 24px; color: #333; margin-bottom: 15px;">{{ $katalog->title }}</h2>
                            <div style="margin-bottom: 20px; color:#888;">
                                <i class="fal fa-calendar-alt"></i> Dipublikasi pada: {{ $katalog->created_at->format('d M Y') }} 
                                &nbsp;|&nbsp; 
                                <i class="fal fa-building"></i> Instansi: {{ $katalog->publisher }}
                            </div>
                            <hr>
                            <h4 style="margin-top: 20px; font-weight: bold;">Deskripsi Peta:</h4>
                            <p style="line-height: 1.8; color: #555; text-align: justify;">
                                {{ $katalog->description ?? 'Tidak ada deskripsi yang tersedia untuk peta ini.' }}
                            </p>
                            
                            <h4 style="margin-top: 30px; font-weight: bold; margin-bottom: 15px;">Pratinjau Peta</h4>
                            <!-- Map Container -->
                            <div id="map-preview" style="height: 450px; width: 100%; border-radius:8px; border:1px solid #cdd4df; z-index: 1;"></div>
                            
                            <!-- Leaflet CSS -->
                            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="box-widget-wrap fl-wrap" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <h3 style="font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #3270FC; padding-bottom: 10px; font-weight:bold;">Informasi Spasial</h3>
                            <ul class="no-list-style" style="line-height: 2;">
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-file-code" style="margin-right:8px; color:#3270FC;"></i> Format Spasial:</strong> <br>
                                    <span style="color: #666; margin-left:25px;">{{ optional($katalog->dataSpasial)->spatial_format ?? '-' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-globe" style="margin-right:8px; color:#3270FC;"></i> Sistem Koordinat:</strong> <br>
                                    <span style="color: #666; margin-left:25px;">{{ $katalog->coordinate_system ?? 'EPSG:4326' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-server" style="margin-right:8px; color:#3270FC;"></i> Tipe Layanan (OGC):</strong> <br>
                                    <span style="color: #666; margin-left:25px;">{{ $katalog->service_type ?? 'WMS' }}</span>
                                </li>
                                <li>
                                    <strong style="color: #444;"><i class="fal fa-tags" style="margin-right:8px; color:#3270FC;"></i> Tags:</strong> <br>
                                    <div style="margin-left:25px; margin-top:5px;">
                                        @if($katalog->tags && is_array($katalog->tags))
                                            @foreach($katalog->tags as $tag)
                                                <span style="display:inline-block; background:#eaf0ff; color:#3270FC; padding:3px 10px; border-radius:20px; font-size:12px; margin-right:5px; margin-bottom:5px;">{{ $tag }}</span>
                                            @endforeach
                                        @else
                                            <span style="color: #999;">-</span>
                                        @endif
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize the map and set default view to Riau / Indonesia
        var map = L.map('map-preview').setView([0.507068, 101.447779], 7); // Center roughly on Riau province

        // Add OpenStreetMap tile layer as basemap
        var osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}',{
            maxZoom: 20,
            subdomains:['mt0','mt1','mt2','mt3'],
            attribution: 'Google Satellite'
        });

        var baseMaps = {
            "OpenStreetMap": osmLayer,
            "Google Satellite": googleSat
        };

        var overlayMaps = {};

        // WMS Layer Configuration
        var workspace = '{{ $katalog->workspace ?? optional($katalog->dataSpasial)->workspace ?? config("services.geoserver.workspace", "cite") }}';
        var layerName = '{{ $katalog->layer_name ?? optional($katalog->dataSpasial)->layer_name ?? "" }}';
        var geoserverUrl = '{{ rtrim(config("services.geoserver.url", "http://127.0.0.1:8080/geoserver"), "/") }}';
        
        // Ensure layer is not empty
        if (layerName && layerName !== '-' && layerName !== '') {
            var fullLayerName = layerName.includes(':') ? layerName : (workspace + ':' + layerName);
            
            var wmsLayer = L.tileLayer.wms(geoserverUrl + '/wms', {
                layers: fullLayerName,
                format: 'image/png',
                transparent: true,
                version: '1.1.0',
                attribution: "GeoServer"
            });

            wmsLayer.addTo(map);
            overlayMaps["{{ $katalog->title }}"] = wmsLayer;

            @if($katalog->spatial_extent && isset($katalog->spatial_extent['bbox']))
                try {
                    var bbox = {!! json_encode($katalog->spatial_extent['bbox']) !!};
                    if(bbox && bbox.length == 4) {
                        // bbox format typically [minX, minY, maxX, maxY]
                        var bounds = [[bbox[1], bbox[0]], [bbox[3], bbox[2]]];
                        map.fitBounds(bounds);
                    }
                } catch(e) {
                    console.error("Error parsing bbox", e);
                }
            @endif
        } else {
            console.warn("Layer name is missing or empty.");
            L.popup()
                .setLatLng([0.507068, 101.447779])
                .setContent("<b>Info:</b><br>Tidak ada layer spasial yang aktif untuk katalog ini.")
                .openOn(map);
        }

        L.control.layers(baseMaps, overlayMaps).addTo(map);
    });
</script>
@endpush
