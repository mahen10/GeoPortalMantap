@extends('frontend.layouts.app')

@section('title', 'JDIH - Produk Hukum')

@section('content')
<div id="wrapper">
    <div class="content">
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a> <span>JDIH</span>
                </div>
            </div>
        </div>
        <section class="gray-bg small-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="section-title fl-wrap">
                            <h4>Dokumen & Peraturan</h4>
                            <h2>Jaringan Dokumentasi dan Informasi Hukum</h2>
                        </div>
                    </div>
                </div>
                
                <div class="clearfix"></div>
                
                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-12">
                        <div class="list-single-main-item fl-wrap block_box" style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                            
                            <div class="table-responsive">
                                <table class="table table-hover table-striped" style="width: 100%; text-align: left;">
                                    <thead style="background-color: #3270FC; color: #fff;">
                                        <tr>
                                            <th style="padding: 15px; width: 5%;">No</th>
                                            <th style="padding: 15px; width: 25%;">Jenis Produk Hukum</th>
                                            <th style="padding: 15px; width: 15%;">Nomor</th>
                                            <th style="padding: 15px; width: 10%;">Tahun</th>
                                            <th style="padding: 15px; width: 30%;">Tentang</th>
                                            <th style="padding: 15px; width: 15%; text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($jdih as $index => $item)
                                        <tr>
                                            <td style="padding: 15px;">{{ $jdih->firstItem() + $index }}</td>
                                            <td style="padding: 15px;">{{ $item->jenis_produk_hukum }}</td>
                                            <td style="padding: 15px;">{{ $item->nomor_peraturan }}</td>
                                            <td style="padding: 15px;">{{ $item->tahun }}</td>
                                            <td style="padding: 15px;">{{ $item->tentang }}</td>
                                            <td style="padding: 15px; text-align: center;">
                                                @if($item->file)
                                                    <a href="{{ asset('uploads/jdih/'.$item->file) }}" target="_blank" class="btn color-bg btn-sm" style="color: #fff; padding: 8px 15px; border-radius: 4px; font-size: 12px;">
                                                        <i class="fas fa-download" style="margin-right: 5px;"></i> Unduh
                                                    </a>
                                                @else
                                                    <span class="badge bg-secondary">File tidak tersedia</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" style="padding: 30px; text-align: center; color: #888;">Belum ada dokumen produk hukum yang diunggah.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="pagination-container fl-wrap mt-4" style="text-align: center;">
                                {{ $jdih->links() }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection