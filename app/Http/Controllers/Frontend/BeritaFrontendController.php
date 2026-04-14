<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\AlbumFoto; // Tambahkan model AlbumFoto
use Illuminate\Http\Request;

class BeritaFrontendController extends Controller
{
    public function index()
    {
        // 1. Ambil 6 Berita Terbaru
        $berita = Berita::with('kategori')
                    ->where('status_publish', 'publish')
                    ->latest()
                    ->paginate(6); 
        
        // 2. Ambil 8 Foto Galeri Terbaru
        $galeri = AlbumFoto::with('kategori')
                    ->latest()
                    ->take(8)
                    ->get();
                    
        // Kirim $berita dan $galeri ke tampilan
        return view('frontend.berita.index', compact('berita', 'galeri'));
    }

    public function show($slug)
    {
        $berita = Berita::with('kategori')
                    ->where('slug', $slug)
                    ->where('status_publish', 'publish')
                    ->firstOrFail();

        $beritaLainnya = Berita::where('slug', '!=', $slug)
                    ->where('status_publish', 'publish')
                    ->latest()
                    ->limit(3)
                    ->get();

        return view('frontend.berita.show', compact('berita', 'beritaLainnya'));
    }
}