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

                            {{-- ── DESKRIPSI ── --}}
                            <h4 style="margin-top: 20px; font-weight: bold;">Deskripsi Peta:</h4>
                            <p style="line-height: 1.8; color: #555; text-align: justify;">
                                @if(!empty($katalog->description))
                                    {{ $katalog->description }}
                                @else
                                    @php $ds = $katalog->dataSpasial; @endphp
                                    Data peta geospasial
                                    @if($ds?->geom_type) bertipe <strong>{{ $ds->geom_type }}</strong>@endif
                                    @if($ds?->spatial_format) dalam format <strong>{{ strtoupper($ds->spatial_format) }}</strong>@endif
                                    @if($ds?->srs) dengan sistem koordinat <strong>{{ $ds->srs }}</strong>@endif.
                                    @if($featureCount > 0)
                                        Terdiri dari <strong>{{ number_format($featureCount) }} fitur/record</strong> spasial.
                                    @endif
                                    Klik pada area peta untuk melihat informasi detail setiap wilayah.
                                @endif
                            </p>

                            {{-- ── ATRIBUT DATA SHAPEFILE ── --}}
                            @if(!empty($columnSamples))
                            <div style="margin-top: 25px;">
                                <h4 style="font-weight: bold; margin-bottom: 15px;">
                                    <i class="fal fa-table" style="color:#3270FC; margin-right:8px;"></i>
                                    Atribut Data Shapefile
                                    @if($featureCount > 0)
                                        <span style="font-size:13px; font-weight:normal; color:#888; margin-left:8px;">
                                            ({{ number_format($featureCount) }} record)
                                        </span>
                                    @endif
                                </h4>

                                <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap:14px;">
                                    @foreach($columnSamples as $colName => $values)
                                    <div style="background:#f8faff; border:1px solid #e3eaff; border-radius:10px; padding:14px;">
                                        <div style="font-weight:600; color:#3270FC; font-size:13px; text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px;">
                                            <i class="fal fa-columns" style="margin-right:5px;"></i>{{ $colName }}
                                        </div>

                                        @if(is_array($values) && isset($values['type']) && $values['type'] === 'numeric')
                                            {{-- Kolom numerik --}}
                                            <div style="font-size:12px; color:#666;">
                                                <span style="display:inline-block; background:#fff3cd; color:#856404; padding:2px 8px; border-radius:12px; margin:2px;">
                                                    Min: {{ $values['min'] }}
                                                </span>
                                                <span style="display:inline-block; background:#d1ecf1; color:#0c5460; padding:2px 8px; border-radius:12px; margin:2px;">
                                                    Max: {{ $values['max'] }}
                                                </span>
                                            </div>
                                        @else
                                            {{-- Kolom teks: tampilkan nilai unik sebagai badge --}}
                                            <div style="font-size:12px; line-height:1.8;">
                                                @foreach(array_slice($values, 0, 8) as $val)
                                                    <span style="display:inline-block; background:#eaf0ff; color:#3270FC; padding:2px 10px; border-radius:12px; margin:2px 2px 2px 0; font-size:11px;">
                                                        {{ $val }}
                                                    </span>
                                                @endforeach
                                                @if(count($values) > 8)
                                                    <span style="color:#aaa; font-size:11px; display:block; margin-top:4px;">
                                                        +{{ count($values) - 8 }} lainnya...
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <h4 style="margin-top: 30px; font-weight: bold; margin-bottom: 15px;">Pratinjau Peta</h4>
                            <!-- Map Container -->
                            <div style="position: relative;">
                                <div id="map-preview" style="height: 500px; width: 100%; border-radius:8px; border:1px solid #cdd4df; z-index: 1;"></div>
                                <div style="position:absolute; bottom:10px; left:50%; transform:translateX(-50%); background:rgba(0,0,0,0.55); color:#fff; font-size:12px; padding:5px 12px; border-radius:20px; z-index:10; pointer-events:none;">
                                    🖱️ Klik pada wilayah untuk melihat informasi detail
                                </div>
                            </div>

                            <!-- MapLibre CSS -->
                            <link rel="stylesheet" href="/frontend/maplibre-gl.css" />
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="box-widget-wrap fl-wrap" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <h3 style="font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #3270FC; padding-bottom: 10px; font-weight:bold;">Informasi Spasial</h3>
                            @php $ds = $katalog->dataSpasial; @endphp
                            <ul class="no-list-style" style="line-height: 2;">
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-file-code" style="margin-right:8px; color:#3270FC;"></i> Format Spasial:</strong> <br>
                                    <span style="color: #666; margin-left:25px;">{{ optional($ds)->spatial_format ? strtoupper($ds->spatial_format) : '-' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-draw-polygon" style="margin-right:8px; color:#3270FC;"></i> Tipe Geometri:</strong> <br>
                                    <span style="color: #666; margin-left:25px;">{{ optional($ds)->geom_type ?? '-' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-globe" style="margin-right:8px; color:#3270FC;"></i> Sistem Koordinat:</strong> <br>
                                    <span style="color: #666; margin-left:25px;">{{ optional($ds)->srs ?? $katalog->coordinate_system ?? 'EPSG:4326' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-server" style="margin-right:8px; color:#3270FC;"></i> Tipe Layanan (OGC):</strong> <br>
                                    <span style="color: #666; margin-left:25px;">{{ $katalog->service_type ?? 'WMS' }}</span>
                                </li>
                                @if(!empty(optional($ds)->bbox) && count($ds->bbox) === 4)
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-map-marker-alt" style="margin-right:8px; color:#3270FC;"></i> Batas Wilayah (BBOX):</strong> <br>
                                    <span style="color: #666; margin-left:25px; font-size:12px; font-family:monospace;">
                                        MinX: {{ number_format($ds->bbox[0], 5) }}<br>
                                        MinY: {{ number_format($ds->bbox[1], 5) }}<br>
                                        MaxX: {{ number_format($ds->bbox[2], 5) }}<br>
                                        MaxY: {{ number_format($ds->bbox[3], 5) }}
                                    </span>
                                </li>
                                @endif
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
<script src="/frontend/maplibre-gl.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        try {
            // Initialize the MapLibre map using a highly robust inline OSM style
            var map = new maplibregl.Map({
                container: 'map-preview',
                style: {
                    'version': 8,
                    'sources': {
                        'osm': {
                            'type': 'raster',
                            'tiles': [
                                'https://tile.openstreetmap.org/{z}/{x}/{y}.png'
                            ],
                            'tileSize': 256,
                            'attribution': '&copy; OpenStreetMap Contributors'
                        }
                    },
                    'layers': [
                        {
                            'id': 'osm-layer',
                            'type': 'raster',
                            'source': 'osm',
                            'minzoom': 0,
                            'maxzoom': 19
                        }
                    ]
                },
                center: [101.447779, 0.507068], // Lng, Lat for Riau
                zoom: 6,
                pitch: 45, // 3D look
                bearing: -15, // Slight rotation for a dynamic feel
                antialias: true
            });

            // Add Navigation Controls (Zoom & Rotation)
            map.addControl(new maplibregl.NavigationControl({
                visualizePitch: true
            }), 'top-right');
            map.addControl(new maplibregl.FullscreenControl(), 'top-right');

            // WMS Layer Configuration
            var workspace = '{{ $katalog->workspace ?? optional($katalog->dataSpasial)->workspace ?? config("services.geoserver.workspace", "cite") }}';
            var layerName = '{{ $katalog->layer_name ?? optional($katalog->dataSpasial)->layer_name ?? "" }}';
            var geoserverUrl = '{{ rtrim(config("services.geoserver.url", "http://127.0.0.1:8080/geoserver"), "/") }}';
            
            map.on('load', function() {
                if (layerName && layerName !== '-' && layerName !== '') {
                    var fullLayerName = layerName.includes(':') ? layerName : (workspace + ':' + layerName);
                    
                    // Gunakan Laravel proxy untuk bypass CORS GeoServer
                    var wmsUrl = '/wms-proxy?bbox={bbox-epsg-3857}&format=image/png&service=WMS&version=1.1.1&request=GetMap&srs=EPSG:3857&transparent=true&width=256&height=256&layers=' + fullLayerName;

                    // Tambahkan raster source dengan tile size 256
                    map.addSource('wms-source', {
                        'type': 'raster',
                        'tiles': [wmsUrl],
                        'tileSize': 256
                    });

                    // Tambahkan layer di atas basemap
                    map.addLayer({
                        'id': 'wms-layer',
                        'type': 'raster',
                        'source': 'wms-source',
                        'paint': {
                            'raster-opacity': 0.85
                        }
                    });

                    // =============================================
                    // AUTO-ZOOM ke wilayah layer
                    // Strategi: coba bbox dari DB dulu, fallback ke
                    //           WMS GetCapabilities dari GeoServer
                    // =============================================
                    @php
                        $bboxDb = null;
                        if (!empty($katalog->dataSpasial->bbox) && is_array($katalog->dataSpasial->bbox) && count($katalog->dataSpasial->bbox) == 4) {
                            $bboxDb = $katalog->dataSpasial->bbox;
                        } elseif (!empty($katalog->spatial_extent['bbox']) && count($katalog->spatial_extent['bbox']) == 4) {
                            $bboxDb = $katalog->spatial_extent['bbox'];
                        }
                    @endphp

                    var dbBbox = {!! json_encode($bboxDb) !!};  // null jika tidak ada di DB

                    function zoomToLayerBounds(bboxArr) {
                        if (!bboxArr || bboxArr.length < 4) return;
                        var minX = parseFloat(bboxArr[0]), minY = parseFloat(bboxArr[1]);
                        var maxX = parseFloat(bboxArr[2]), maxY = parseFloat(bboxArr[3]);
                        if (isNaN(minX) || isNaN(minY) || isNaN(maxX) || isNaN(maxY)) return;
                        // Pastikan koordinat dalam range geografis yang wajar
                        if (Math.abs(minX) > 180 || Math.abs(maxX) > 180) return;
                        map.fitBounds([[minX, minY], [maxX, maxY]], {
                            padding: 80, duration: 2500, pitch: 30, bearing: 0, essential: true
                        });
                    }

                    if (dbBbox && dbBbox.length === 4) {
                        // Pakai bbox dari database
                        setTimeout(() => zoomToLayerBounds(dbBbox), 800);
                    } else {
                        // Fallback: ambil bounds dari GeoServer via WMS GetCapabilities proxy
                        var capsUrl = '/wms-proxy?SERVICE=WMS&VERSION=1.1.1&REQUEST=GetCapabilities';
                        fetch(capsUrl)
                            .then(r => r.text())
                            .then(xmlText => {
                                var parser = new DOMParser();
                                var xmlDoc = parser.parseFromString(xmlText, 'text/xml');
                                var layers = xmlDoc.querySelectorAll('Layer > Layer');
                                var found = false;
                                var plainLayer = fullLayerName.split(':').pop();
                                layers.forEach(function(lyr) {
                                    if (found) return;
                                    var nameEl = lyr.querySelector('Name');
                                    if (!nameEl) return;
                                    var name = nameEl.textContent.trim();
                                    if (name === fullLayerName || name === plainLayer) {
                                        // Coba LatLonBoundingBox
                                        var bb = lyr.querySelector('LatLonBoundingBox');
                                        if (!bb) bb = lyr.querySelector('BoundingBox');
                                        if (bb) {
                                            var minx = parseFloat(bb.getAttribute('minx'));
                                            var miny = parseFloat(bb.getAttribute('miny'));
                                            var maxx = parseFloat(bb.getAttribute('maxx'));
                                            var maxy = parseFloat(bb.getAttribute('maxy'));
                                            found = true;
                                            setTimeout(() => zoomToLayerBounds([minx, miny, maxx, maxy]), 800);
                                        }
                                    }
                                });
                            })
                            .catch(e => console.warn('GetCapabilities gagal:', e));
                    }

                    // =============================================
                    // KLIK PETA → POPUP INFO WILAYAH
                    // (WMS GetFeatureInfo)
                    // =============================================
                    var popup = new maplibregl.Popup({ closeButton: true, maxWidth: '380px' });

                    map.on('click', function(e) {
                        var lngLat = e.lngLat;
                        var size   = map.getCanvas().getBoundingClientRect();

                        // Hitung pixel x,y untuk GetFeatureInfo
                        var px = e.point.x;
                        var py = e.point.y;
                        var W  = Math.round(size.width);
                        var H  = Math.round(size.height);

                        // Ambil BBOX area yang sedang ditampilkan di layar
                        var bounds  = map.getBounds();
                        var bboxStr = bounds.getWest() + ',' + bounds.getSouth() + ',' +
                                      bounds.getEast() + ',' + bounds.getNorth();

                        var featureInfoUrl = '/wms-proxy?' +
                            'SERVICE=WMS&VERSION=1.1.1&REQUEST=GetFeatureInfo' +
                            '&LAYERS=' + encodeURIComponent(fullLayerName) +
                            '&QUERY_LAYERS=' + encodeURIComponent(fullLayerName) +
                            '&INFO_FORMAT=application/json' +
                            '&FEATURE_COUNT=1' +
                            '&SRS=EPSG:4326' +
                            '&BBOX=' + bboxStr +
                            '&WIDTH=' + W + '&HEIGHT=' + H +
                            '&X=' + Math.round(px) + '&Y=' + Math.round(py);

                        // Tampilkan loading
                        popup.setLngLat(lngLat)
                            .setHTML('<div style="padding:12px; font-family:sans-serif;"><i>Memuat info...</i></div>')
                            .addTo(map);

                        fetch(featureInfoUrl)
                            .then(r => r.json())
                            .then(data => {
                                if (!data.features || data.features.length === 0) {
                                    popup.setHTML('<div style="padding:12px; font-family:sans-serif; color:#888;">Tidak ada data di titik ini.</div>');
                                    return;
                                }
                                var props = data.features[0].properties;
                                var html  = '<div style="padding:12px; font-family:sans-serif; max-height:300px; overflow-y:auto;">';
                                html += '<h6 style="margin:0 0 8px; color:#2563eb; border-bottom:1px solid #e5e7eb; padding-bottom:6px;">📍 Informasi Wilayah</h6>';
                                html += '<table style="width:100%; font-size:13px; border-collapse:collapse;">';
                                for (var key in props) {
                                    if (key === 'wkb_geometry' || key === 'ogc_fid') continue;
                                    var val = props[key] !== null ? props[key] : '-';
                                    html += '<tr><td style="padding:3px 6px; color:#6b7280; white-space:nowrap;">' + key + '</td>';
                                    html += '<td style="padding:3px 6px; font-weight:500;">: ' + val + '</td></tr>';
                                }
                                html += '</table></div>';
                                popup.setHTML(html);
                            })
                            .catch(() => {
                                popup.setHTML('<div style="padding:12px; color:orange;">Gagal memuat info fitur.</div>');
                            });
                    });

                    // Ubah cursor saat hover di atas layer
                    map.on('mousemove', function() { map.getCanvas().style.cursor = 'crosshair'; });

                } else {
                    console.warn("Layer name is missing or empty.");
                    new maplibregl.Popup()
                        .setLngLat([101.447779, 0.507068])
                        .setHTML("<div style='padding: 10px; font-family: sans-serif;'><b>Info:</b><br>Tidak ada layer spasial yang aktif.</div>")
                        .addTo(map);
                }
            });

            // Handle WMS loading errors gracefully
            map.on('error', function(e) {
                if (e && e.sourceId === 'wms-source') {
                    console.warn("Gagal memuat layer WMS GeoServer. Pastikan GeoServer sudah diizinkan CORS.");
                }
            });

        } catch (error) {
            console.error("MapLibre Initialization Error:", error);
            document.getElementById('map-preview').innerHTML = "<div style='padding:20px; color:red; font-weight:bold;'>Gagal memuat peta:<br><br>" + error.message + "</div>";
        }
    });
</script>
@endpush
