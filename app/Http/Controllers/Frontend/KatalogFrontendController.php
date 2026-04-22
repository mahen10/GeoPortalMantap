<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KatalogData;
use Yajra\DataTables\Facades\DataTables;

class KatalogFrontendController extends Controller
{
    // Page index
    public function index()
    {
        return view('frontend.katalog.index');
    }

    // Datatables
    public function datatable(Request $request)
    {
        $query = KatalogData::with(['dataSpasial', 'metadata'])
                            ->where('status_publish', 1)
                            ->select('katalog_data.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($r) => $r->created_at->format('Y-m-d'))
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm" role="group">
                    <a href="'.route('katalog.show', $r->uuid).'" class="btn btn-info btn-sm text-white" style="background:#3270FC; border:none; padding:5px 10px; border-radius:4px;">
                        <i class="fal fa-map"></i> Lihat Peta
                    </a>
                </div>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Show details
    public function show($uuid)
    {
        $katalog = KatalogData::with(['dataSpasial', 'metadata', 'ogcService'])
                    ->where('uuid', $uuid)
                    ->firstOrFail();

        return view('frontend.katalog.show', compact('katalog'));
    }
}
