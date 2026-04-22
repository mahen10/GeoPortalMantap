<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Metadata;
use Yajra\DataTables\Facades\DataTables;

class MetadataFrontendController extends Controller
{
    // Page index
    public function index()
    {
        return view('frontend.metadata.index');
    }

    // Datatables
    public function datatable(Request $request)
    {
        // Hanya tampilkan metadata yang data spasialnya MASIH ADA dan sudah dipublish
        $query = Metadata::with([
                'dataSpasial.currentMetadata.identification'
            ])
            ->whereHas('dataSpasial')
            ->select('metadata.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($r) => $r->created_at->format('Y-m-d'))
            ->addColumn('title', function ($r) {
                return optional(optional($r->dataSpasial)->currentMetadata)->identification?->title 
                    ?? optional($r->dataSpasial)->title ?? '-';
            })
            ->addColumn('abstract', function ($r) {
                $abs = optional(optional($r->dataSpasial)->currentMetadata)->identification?->abstract ?? '-';
                return strlen($abs) > 80 ? substr($abs, 0, 80) . '...' : $abs;
            })
            ->addColumn('completeness', function ($r) {
                $comp = optional(optional($r->dataSpasial)->currentMetadata)->completeness ?? 0;
                return $comp . '%';
            })
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm" role="group">
                    <a href="'.route('frontend.metadata.show', $r->uuid).'" class="btn btn-info btn-sm text-white" style="background:#3270FC; border:none; padding:5px 10px; border-radius:4px;">
                        <i class="fal fa-file-alt"></i> Detail Metadata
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
        $metadata = Metadata::with([
            'dataSpasial.opd',
            'dataSpasial.currentMetadata.identification',
            'dataSpasial.currentMetadata.quality',
            'dataSpasial.currentMetadata.distribution',
            'dataSpasial.currentMetadata.contacts'
        ])
        ->where('uuid', $uuid)
        ->firstOrFail();

        return view('frontend.metadata.show', compact('metadata'));
    }
}
