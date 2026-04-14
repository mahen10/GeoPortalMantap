@extends('frontend.layouts.app')

@section('title', 'Profil & Tautan Pemerintahan')

@section('content')
<div id="wrapper">
    <div class="content">
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a> <span>Profil</span>
                </div>
                <div class="share-holder hid-share">
                    <a href="#" class="share-btn showshare sfcs"><i class="fas fa-share-alt"></i> Share </a>
                    <div class="share-container isShare"></div>
                </div>
            </div>
        </div>
<section class="gray-bg small-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-title fl-wrap text-center">
                            <h4>Tentang Kami</h4>
                            <h2>Geoportal Provinsi Riau</h2>
                        </div>
                    </div>
                </div>
                
                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-7">
                        <div class="post-text-content" style="font-size: 15px; line-height: 1.8; color: #666;">
                            <p style="text-align: justify; margin-bottom: 15px;">
                                <strong>Geoportal Provinsi Riau</strong> adalah simpul jaringan terintegrasi yang berfungsi sebagai gerbang utama pelaksana <strong>Kebijakan Satu Peta (One Map Policy)</strong> dan <strong>Satu Data Indonesia</strong> di lingkungan Pemerintah Provinsi Riau. Platform ini dikelola langsung oleh Dinas Komunikasi, Informatika, dan Statistik (Diskominfotik) selaku Walidata Daerah.
                            </p>
                            <p style="text-align: justify; margin-bottom: 15px;">
                                Sistem ini dirancang untuk memfasilitasi pengumpulan, pengelolaan, penyebarluasan, dan berbagi pakai <strong>Informasi Geospasial Dasar (IGD)</strong> serta <strong>Informasi Geospasial Tematik (IGT)</strong> antar Organisasi Perangkat Daerah (OPD), akademisi, sektor swasta, dan masyarakat luas secara transparan dan akuntabel.
                            </p>
                            <p style="text-align: justify;">
                                Dengan mengedepankan prinsip interoperabilitas, Geoportal Riau memastikan setiap data spasial yang dipublikasikan telah melalui proses verifikasi dan validasi metadata yang ketat. Hal ini bertujuan agar data keruangan tersebut dapat dijadikan acuan resmi <i>(Single Source of Truth)</i> dalam pengambilan keputusan, perencanaan, pelaksanaan, serta evaluasi pembangunan daerah.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="box-widget-wrap fl-wrap" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                            <h3 style="font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #3270FC; padding-bottom: 10px; display: inline-block; font-weight: bold;">Fungsi & Layanan Utama</h3>
                            <ul class="no-list-style" style="margin-top: 10px;">
                                <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                                    <i class="fal fa-map" style="color: #3270FC; font-size: 20px; margin-right: 15px; margin-top: 3px;"></i>
                                    <div>
                                        <strong style="color: #333; font-size: 14px;">Katalog Data Spasial</strong><br>
                                        <span style="font-size: 13px; color: #777;">Akses terpusat ke ratusan dataset peta tematik sektoral dari berbagai instansi.</span>
                                    </div>
                                </li>
                                <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                                    <i class="fal fa-server" style="color: #3270FC; font-size: 20px; margin-right: 15px; margin-top: 3px;"></i>
                                    <div>
                                        <strong style="color: #333; font-size: 14px;">Layanan Interoperabilitas (WMS/WFS)</strong><br>
                                        <span style="font-size: 13px; color: #777;">Integrasi data spasial secara <i>real-time</i> via API standar OGC (Open Geospatial Consortium).</span>
                                    </div>
                                </li>
                                <li style="margin-bottom: 15px; display: flex; align-items: flex-start;">
                                    <i class="fal fa-file-search" style="color: #3270FC; font-size: 20px; margin-right: 15px; margin-top: 3px;"></i>
                                    <div>
                                        <strong style="color: #333; font-size: 14px;">Clearinghouse Metadata</strong><br>
                                        <span style="font-size: 13px; color: #777;">Penyediaan informasi terstruktur mengenai detail asal-usul, kualitas, dan legalitas data.</span>
                                    </div>
                                </li>
                                <li style="display: flex; align-items: flex-start;">
                                    <i class="fal fa-book-gavel" style="color: #3270FC; font-size: 20px; margin-right: 15px; margin-top: 3px;"></i>
                                    <div>
                                        <strong style="color: #333; font-size: 14px;">JDIH Geospasial</strong><br>
                                        <span style="font-size: 13px; color: #777;">Pusat informasi dokumen hukum dan perundang-undangan terkait tata ruang daerah.</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="small-padding">
            <div class="container">
                <div class="section-title fl-wrap text-center">
                    <h4>Tautan Terkait</h4>
                    <h2>Jaringan Pemerintahan</h2>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="list-single-main-item fl-wrap block_box" style="text-align: center; padding: 30px 20px; min-height: 250px;">
                            <i class="fal fa-landmark" style="font-size: 40px; color: #3270FC; margin-bottom: 20px;"></i>
                            <h3 style="font-size: 18px; margin-bottom: 10px;">Pemerintah Provinsi Riau</h3>
                            <p style="color: #888; font-size: 13px; margin-bottom: 20px;">Portal resmi informasi pemerintahan dan pelayanan publik Provinsi Riau.</p>
                            <a href="https://riau.go.id" target="_blank" class="btn color-bg" style="padding: 10px 20px; color: #fff;">Kunjungi Web <i class="fas fa-external-link-alt" style="margin-left: 5px;"></i></a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="list-single-main-item fl-wrap block_box" style="text-align: center; padding: 30px 20px; min-height: 250px;">
                            <i class="fal fa-map-marked-alt" style="font-size: 40px; color: #3270FC; margin-bottom: 20px;"></i>
                            <h3 style="font-size: 18px; margin-bottom: 10px;">Badan Informasi Geospasial</h3>
                            <p style="color: #888; font-size: 13px; margin-bottom: 20px;">Lembaga pemerintah nonkementerian yang bertugas di bidang informasi geospasial.</p>
                            <a href="https://big.go.id" target="_blank" class="btn color-bg" style="padding: 10px 20px; color: #fff;">Kunjungi Web <i class="fas fa-external-link-alt" style="margin-left: 5px;"></i></a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="list-single-main-item fl-wrap block_box" style="text-align: center; padding: 30px 20px; min-height: 250px;">
                            <i class="fal fa-globe-asia" style="font-size: 40px; color: #3270FC; margin-bottom: 20px;"></i>
                            <h3 style="font-size: 18px; margin-bottom: 10px;">Jaringan Geospasial Nasional</h3>
                            <p style="color: #888; font-size: 13px; margin-bottom: 20px;">Portal Geospasial Nasional (Ina-Geoportal) untuk akses peta seluruh Indonesia.</p>
                            <a href="https://tanahair.indonesia.go.id" target="_blank" class="btn color-bg" style="padding: 10px 20px; color: #fff;">Kunjungi Web <i class="fas fa-external-link-alt" style="margin-left: 5px;"></i></a>
                        </div>
                    </div>
                </div>

                <div class="row" style="margin-top: 20px;">
                    <div class="col-md-4">
                        <div class="list-single-main-item fl-wrap block_box" style="text-align: center; padding: 30px 20px; min-height: 250px;">
                            <i class="fal fa-network-wired" style="font-size: 40px; color: #3270FC; margin-bottom: 20px;"></i>
                            <h3 style="font-size: 18px; margin-bottom: 10px;">Diskominfotik Riau</h3>
                            <p style="color: #888; font-size: 13px; margin-bottom: 20px;">Dinas Komunikasi, Informatika, dan Statistik (Walidata) Provinsi Riau.</p>
                            <a href="https://diskominfotik.riau.go.id" target="_blank" class="btn color-bg" style="padding: 10px 20px; color: #fff;">Kunjungi Web <i class="fas fa-external-link-alt" style="margin-left: 5px;"></i></a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="list-single-main-item fl-wrap block_box" style="text-align: center; padding: 30px 20px; min-height: 250px;">
                            <i class="fal fa-chart-line" style="font-size: 40px; color: #3270FC; margin-bottom: 20px;"></i>
                            <h3 style="font-size: 18px; margin-bottom: 10px;">Bappedalitbang Riau</h3>
                            <p style="color: #888; font-size: 13px; margin-bottom: 20px;">Badan Perencanaan Pembangunan Daerah, Penelitian dan Pengembangan.</p>
                            <a href="https://bappedalitbang.riau.go.id" target="_blank" class="btn color-bg" style="padding: 10px 20px; color: #fff;">Kunjungi Web <i class="fas fa-external-link-alt" style="margin-left: 5px;"></i></a>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="list-single-main-item fl-wrap block_box" style="text-align: center; padding: 30px 20px; min-height: 250px;">
                            <i class="fal fa-database" style="font-size: 40px; color: #3270FC; margin-bottom: 20px;"></i>
                            <h3 style="font-size: 18px; margin-bottom: 10px;">Satu Data Indonesia</h3>
                            <p style="color: #888; font-size: 13px; margin-bottom: 20px;">Portal kebijakan tata kelola data pemerintah untuk menghasilkan data yang akurat.</p>
                            <a href="https://data.go.id" target="_blank" class="btn color-bg" style="padding: 10px 20px; color: #fff;">Kunjungi Web <i class="fas fa-external-link-alt" style="margin-left: 5px;"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        </div>
</div>
@endsection