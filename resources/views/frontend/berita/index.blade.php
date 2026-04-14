@extends('frontend.layouts.app')

@section('title', 'Berita & Galeri Foto')

@section('content')
<div id="wrapper">
    <div class="content">
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a> <span>Berita & Galeri</span>
                </div>
            </div>
        </div>
        <section class="gray-bg small-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="section-title fl-wrap">
                            <h4>Informasi Terkini</h4>
                            <h2>Berita Publikasi</h2>
                        </div>
                    </div>
                </div>
                <div class="clearfix"></div>

                <div class="grid-item-holder gallery-items gisp fl-wrap">
                    @forelse($berita as $item)
                    <div class="gallery-item">
                        <div class="listing-item">
                            <article class="geodir-category-listing fl-wrap">
                                <div class="geodir-category-img fl-wrap">
                                    <a href="{{ route('berita.show', $item->slug) }}" class="geodir-category-img_item">
                                        <img src="{{ $item->gambar ? asset('uploads/berita/'.$item->gambar) : asset('frontend/images/all/1.jpg') }}" alt="" style="height: 250px; object-fit: cover;">
                                        <div class="overlay"></div>
                                    </a>
                                    <div class="geodir-category-location">
                                        <a href="#" class="single-map-item tolt"><i class="fas fa-calendar"></i> <span> {{ $item->created_at->format('d M Y') }}</span></a>
                                    </div>
                                    <ul class="list-single-opt_header_cat">
                                        <li><a href="#" class="cat-opt blue-bg">{{ $item->kategori->name ?? 'Berita' }}</a></li>
                                    </ul>
                                </div>
                                <div class="geodir-category-content fl-wrap">
                                    <h3 class="title-sin_item"><a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a></h3>
                                    <p>{!! Str::limit(strip_tags($item->konten), 100) !!}</p>
                                    <div class="geodir-category-footer fl-wrap">
                                        <a href="{{ route('berita.show', $item->slug) }}" class="gcf-company"><span>Baca <i class="fas fa-arrow-right"></i></span></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    @empty
                    <div class="gallery-item" style="width: 100%; text-align: center; padding: 50px 0;">
                        <p style="color: #888;">Belum ada berita yang diterbitkan.</p>
                    </div>
                    @endforelse
                </div>
                
                <div class="pagination-container fl-wrap mt-4" style="text-align: center;">
                    {{ $berita->links() }}
                </div>
            </div>
        </section>

        <section class="small-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="section-title fl-wrap">
                            <h4>Dokumentasi</h4>
                            <h2>Galeri Foto Kegiatan</h2>
                        </div>
                    </div>
                </div>
                
                <div class="clearfix"></div>
                
                <div class="list-carousel fl-wrap" style="margin-top: 20px;">
                    <div class="swiper-container" id="galeri-slider" style="padding-bottom: 40px;">
                        <div class="swiper-wrapper lightgallery">
                            @forelse($galeri as $foto)
                            <div class="swiper-slide">
                                <div class="gallery-item" style="width: 100%; padding: 0 10px;">
                                    <div class="grid-item-holder" style="border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                        <div class="box-item">
                                            <a href="{{ asset('uploads/galeri/'.$foto->gambar) }}" class="popup-image" title="{{ $foto->judul }}">
                                                <img src="{{ asset('uploads/galeri/'.$foto->gambar) }}" alt="{{ $foto->judul }}" style="height: 250px; width: 100%; object-fit: cover;">
                                                <div class="box-item-text">
                                                    <i class="fal fa-search"></i>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="geodir-category-content fl-wrap" style="padding: 15px; background: #fff; border-top: 1px solid #eee;">
                                            <h3 style="font-size: 15px; margin-bottom: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $foto->judul }}</h3>
                                            <span style="font-size: 12px; color: #999;"><i class="fas fa-tags"></i> {{ $foto->kategori->name ?? 'Galeri' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-md-12 text-center" style="padding: 50px 0;">
                                <p style="color: #888;">Belum ada foto dokumentasi yang diupload.</p>
                            </div>
                            @endforelse
                        </div>
                        
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                
            </div>
        </section>
        
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Cek jika template menggunakan library Swiper
        if (typeof Swiper !== 'undefined') {
            var galeriSwiper = new Swiper('#galeri-slider', {
                slidesPerView: 3, 
                spaceBetween: 10,
                loop: true,       // Mengulang dari awal
                autoplay: {
                    delay: 3000,  // <-- Ganti jadi 3000 (3 detik)
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    320: { slidesPerView: 1 }, 
                    768: { slidesPerView: 2 }, 
                    1024: { slidesPerView: 3 } 
                }
            });
        } 
        // Alternatif jika template Homeradar kamu menggunakan Slick Slider
        else if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
            jQuery('#galeri-slider .swiper-wrapper').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000, // <-- Ganti jadi 3000 (3 detik)
                infinite: true,      // <-- Ini fungsi loop di Slick
                arrows: false,
                dots: true,
                responsive: [
                    { breakpoint: 1024, settings: { slidesToShow: 3 } },
                    { breakpoint: 768, settings: { slidesToShow: 2 } },
                    { breakpoint: 480, settings: { slidesToShow: 1 } }
                ]
            });
        }
    });
</script>
@endsection