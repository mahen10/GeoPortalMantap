<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Jdih;
use Illuminate\Http\Request;

class JdihFrontendController extends Controller
{
    public function index()
    {
        // Mengambil data JDIH, diurutkan dari tahun terbaru, dan dibuat pagination (10 per halaman)
        $jdih = Jdih::orderBy('tahun', 'desc')
                    ->orderBy('id', 'desc')
                    ->paginate(10);

        return view('frontend.jdih.index', compact('jdih'));
    }
}