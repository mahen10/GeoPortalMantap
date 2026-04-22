@extends('frontend.layouts.app')

@section('title', 'Detail Metadata - Geoportal')

@section('content')
<div id="wrapper">
    <div class="content">
        <!-- breadcrumbs -->
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('frontend.metadata.index') }}">Katalog Metadata</a>
                    <span>Detail Metadata</span>
                </div>
            </div>
        </div>
        <!-- breadcrumbs end -->

        @php
            $ds = $metadata->dataSpasial;
            $rec = $ds?->currentMetadata;
            $ident = $rec?->identification;
            $quality = $rec?->quality;
            $dist = $rec?->distribution;
            $contact = $rec?->contacts?->first();
            
            $title = $ident?->title ?? $ds?->title ?? 'Tidak Ada Judul';
        @endphp

        <section class="gray-bg small-padding">
            <div class="container">
                <div class="row">
                    <!-- Left Side: Main Detail -->
                    <div class="col-md-8">
                        <div class="list-single-main-item fl-wrap block_box" style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            
                            <h2 style="font-size: 24px; color: #333; margin-bottom: 10px;">{{ $title }}</h2>
                            <div style="margin-bottom: 20px; color:#888;">
                                <i class="fal fa-calendar-alt"></i> Dipublikasi pada: {{ $metadata->created_at->format('d M Y') }}
                                &nbsp;|&nbsp; 
                                <i class="fal fa-building"></i> Instansi: {{ $contact?->organization ?? $ds?->opd?->name ?? '-' }}
                                &nbsp;|&nbsp;
                                <i class="fal fa-check-circle text-success"></i> Kelengkapan: {{ $rec?->completeness ?? 0 }}%
                            </div>
                            <hr>

                            <h4 style="margin-top: 20px; font-weight: bold; color: #3270FC;"><i class="fal fa-info-circle me-2"></i> Identifikasi (Identification)</h4>
                            <div style="background: #f8faff; padding: 15px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #3270FC;">
                                <strong>Abstrak / Deskripsi:</strong>
                                <p style="line-height: 1.8; color: #555; text-align: justify; margin-top: 5px;">
                                    {{ $ident?->abstract ?? 'Belum ada abstrak/deskripsi metadata.' }}
                                </p>
                                
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <strong>Tujuan (Purpose):</strong>
                                        <p class="text-muted">{{ $ident?->purpose ?? '-' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Kategori Topik:</strong>
                                        <p class="text-muted">{{ $ident?->topic_category ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            <h4 style="margin-top: 30px; font-weight: bold; color: #3270FC;"><i class="fal fa-shield-check me-2"></i> Kualitas Data (Quality)</h4>
                            <div style="background: #f8faff; padding: 15px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #3270FC;">
                                <strong>Riwayat (Lineage):</strong>
                                <p style="color: #555;">{{ $quality?->lineage ?? '-' }}</p>
                                
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <strong>Akurasi Horizontal:</strong>
                                        <p class="text-muted">{{ $quality?->accuracy_horizontal ?? '-' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Akurasi Vertikal:</strong>
                                        <p class="text-muted">{{ $quality?->accuracy_vertical ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Right Side: Sidebar Info -->
                    <div class="col-md-4">
                        
                        <!-- Peta / Data Spasial link -->
                        <div class="box-widget-wrap fl-wrap mb-4" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center;">
                            <h3 style="font-size: 18px; margin-bottom: 15px; font-weight:bold;">Lihat Peta Spasial</h3>
                            <p class="text-muted mb-3" style="font-size: 13px;">Metadata ini terhubung dengan data geospasial pada Katalog Peta.</p>
                            @if($ds && $katalog = \App\Models\KatalogData::where('data_spasial_id', $ds->id)->first())
                                <a href="{{ route('katalog.show', $katalog->uuid) }}" class="btn btn-primary w-100" style="border-radius: 6px;">
                                    <i class="fal fa-map-marked-alt"></i> Buka Katalog Peta
                                </a>
                            @else
                                <button class="btn btn-secondary w-100" disabled style="border-radius: 6px;">
                                    Peta Belum Tersedia di Katalog
                                </button>
                            @endif
                        </div>

                        <!-- Distribusi -->
                        <div class="box-widget-wrap fl-wrap mb-4" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <h3 style="font-size: 16px; margin-bottom: 15px; border-bottom: 2px solid #3270FC; padding-bottom: 10px; font-weight:bold;">Distribusi & Lisensi</h3>
                            <ul class="no-list-style" style="line-height: 2;">
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;">Format:</strong> <br>
                                    <span style="color: #666;">{{ $dist?->distribution_format ?? $ds?->spatial_format ?? '-' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;">Lisensi:</strong> <br>
                                    <span style="color: #666;">{{ $dist?->license ?? '-' }}</span>
                                </li>
                                <li>
                                    <strong style="color: #444;">Batasan Akses:</strong> <br>
                                    <span style="color: #666;">{{ $dist?->access_constraints ?? '-' }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Kontak -->
                        <div class="box-widget-wrap fl-wrap mb-4" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <h3 style="font-size: 16px; margin-bottom: 15px; border-bottom: 2px solid #3270FC; padding-bottom: 10px; font-weight:bold;">Kontak Produsen</h3>
                            <ul class="no-list-style" style="line-height: 2;">
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-building me-2"></i> Organisasi:</strong> <br>
                                    <span style="color: #666;">{{ $contact?->organization ?? $ds?->opd?->name ?? '-' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-user me-2"></i> Nama Kontak:</strong> <br>
                                    <span style="color: #666;">{{ $contact?->individual_name ?? '-' }}</span>
                                </li>
                                <li style="border-bottom: 1px dashed #eee; padding-bottom:10px; margin-bottom:10px;">
                                    <strong style="color: #444;"><i class="fal fa-envelope me-2"></i> Email:</strong> <br>
                                    <span style="color: #666;">{{ $contact?->email ?? '-' }}</span>
                                </li>
                                <li>
                                    <strong style="color: #444;"><i class="fal fa-phone me-2"></i> Telepon:</strong> <br>
                                    <span style="color: #666;">{{ $contact?->phone ?? '-' }}</span>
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
