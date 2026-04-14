@extends('frontend.layouts.app')

@section('title', $berita->judul)

@section('content')
<div id="wrapper">
    <div class="content">
        <div class="breadcrumbs fw-breadcrumbs sp-brd fl-wrap">
            <div class="container">
                <div class="breadcrumbs-list">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('berita.index') }}">Berita</a>
                    <span>Detail</span>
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
                    
                    <div class="col-md-8">
                        <div class="post-container fl-wrap">
                            <article class="post-article">
                                <div class="list-single-main-media fl-wrap">
                                    <img src="{{ $berita->gambar ? asset('uploads/berita/'.$berita->gambar) : asset('frontend/images/all/1.jpg') }}" class="respimg" alt="{{ $berita->judul }}" style="width: 100%; border-radius: 10px; object-fit: cover; max-height: 450px;">
                                </div>
                                
                                <div class="list-single-main-item fl-wrap block_box">
                                    <h2 class="post-opt-title"><a href="#">{{ $berita->judul }}</a></h2>
                                    
                                    <div class="post-opt">
                                        <ul class="no-list-style">
                                            <li><i class="fal fa-calendar"></i> <span>{{ $berita->created_at->format('d M Y') }}</span></li>
                                            <li><i class="fal fa-tags"></i> <a href="#">{{ $berita->kategori->name ?? 'Uncategorized' }}</a></li>
                                        </ul>
                                    </div>
                                    <span class="fw-separator"></span>
                                    <div class="clearfix"></div>
                                    
                                    <div class="post-text-content" style="margin-top: 20px; line-height: 1.8;">
                                        {!! $berita->konten !!}
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="box-widget-wrap fl-wrap fixed-bar">
                            <div class="box-widget-item fl-wrap block_box">
                                <div class="box-widget-item-header">
                                    <h3>Baca Juga</h3>
                                </div>
                                <div class="box-widget">
                                    <div class="box-widget-content">
                                        <div class="widget-posts fl-wrap">
                                            <ul class="no-list-style">
                                                @foreach($beritaLainnya as $lain)
                                                <li>
                                                    <div class="widget-posts-img">
                                                        <a href="{{ route('berita.show', $lain->slug) }}">
                                                            <img src="{{ $lain->gambar ? asset('uploads/berita/'.$lain->gambar) : asset('frontend/images/all/1.jpg') }}" alt="" style="object-fit: cover; height: 100%;">
                                                        </a>
                                                    </div>
                                                    <div class="widget-posts-descr">
                                                        <h4><a href="{{ route('berita.show', $lain->slug) }}">{{ $lain->judul }}</a></h4>
                                                        <div class="geodir-category-location fl-wrap"><a href="#"><i class="fal fa-calendar"></i> {{ $lain->created_at->format('d M Y') }}</a></div>
                                                    </div>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>
        </section>
        </div>
</div>
@endsection