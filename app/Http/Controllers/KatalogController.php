<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KatalogData;
use App\Models\DataSpasial;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

// Helper: buat deskripsi otomatis dari data spasial
if (!function_exists('buildAutoDescription')) {
    function buildAutoDescription(DataSpasial $ds): string
    {
        $parts = [];

        if ($ds->title)          $parts[] = "Data peta: {$ds->title}.";
        if ($ds->geom_type)      $parts[] = "Tipe geometri: {$ds->geom_type}.";
        if ($ds->spatial_format) $parts[] = "Format: " . strtoupper($ds->spatial_format) . ".";
        if ($ds->srs)            $parts[] = "Sistem koordinat: {$ds->srs}.";

        if (!empty($ds->bbox) && count($ds->bbox) === 4) {
            $b = $ds->bbox;
            $parts[] = sprintf(
                "Batas wilayah (BBOX): MinX=%.5f, MinY=%.5f, MaxX=%.5f, MaxY=%.5f.",
                $b[0], $b[1], $b[2], $b[3]
            );
        }

        if ($ds->layer_name)  $parts[] = "Layer GeoServer: {$ds->layer_name}.";
        if ($ds->description) $parts[] = $ds->description;

        return implode(' ', $parts) ?: 'Data spasial geoportal.';
    }
}

class KatalogController extends Controller
{
    // Page index
    public function index()
    {
        // Get all spatial data for dropdown in form
        $dataSpasial = DataSpasial::latest()->get();
        return view('backend.katalog.index', compact('dataSpasial'));
    }

    // Datatables
    public function datatable(Request $request)
    {
        $query = KatalogData::with(['dataSpasial'])->select('katalog_data.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($r) => $r->created_at->format('Y-m-d'))
            ->editColumn('description', function ($r) {
                // Jika description tersimpan, tampilkan itu
                if (!empty($r->description)) {
                    $d = $r->description;
                    return strlen($d) > 80 ? substr($d, 0, 80) . '...' : $d;
                }

                // Fallback: susun dari data spasial
                $ds = $r->dataSpasial;
                if (!$ds) return '-';

                $parts = [];
                if ($ds->geom_type)      $parts[] = "Geometri: {$ds->geom_type}";
                if ($ds->spatial_format) $parts[] = "Format: " . strtoupper($ds->spatial_format);
                if ($ds->srs)            $parts[] = "SRS: {$ds->srs}";
                if (!empty($ds->bbox) && count($ds->bbox) === 4) {
                    $b = $ds->bbox;
                    $parts[] = sprintf("BBOX: [%.3f, %.3f, %.3f, %.3f]", $b[0], $b[1], $b[2], $b[3]);
                }

                $text = implode(' | ', $parts);
                return $text ?: '-';
            })
            ->addColumn('status', function($r){
                if($r->status_publish == 1){
                    return '<span class="badge bg-success">Publish</span>';
                }
                return '<span class="badge bg-warning text-dark">Draft</span>';
            })
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm" role="group">
                    <button class="btn btn-warning editBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i> Ubah
                    </button>
                    <button class="btn btn-danger deleteBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i> Hapus
                    </button>
                </div>
                ';
            })
            ->rawColumns(['action', 'status', 'description'])
            ->make(true);

    }

    public function store(Request $request)
    {
        $request->validate([
            'data_spasial_id' => 'required|exists:data_spasials,id',
            'title'           => 'required|string|max:255',
            'publisher'       => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'status_publish'  => 'required|in:0,1'
        ]);

        $ds = DataSpasial::with('opd')->findOrFail($request->data_spasial_id);

        $metadata = \App\Models\Metadata::firstOrCreate(
            ['data_spasial_id' => $ds->id],
            ['uuid' => Str::uuid(), 'created_by' => auth()->id()]
        );

        // Auto-generate deskripsi jika dikosongkan
        $description = $request->description ?: buildAutoDescription($ds);

        KatalogData::create([
            'uuid'           => Str::uuid(),
            'data_spasial_id'=> $ds->id,
            'metadata_id'    => $metadata->id,
            'title'          => $request->title,
            'publisher'      => ($request->publisher ?: ($ds->opd ? $ds->opd->name : null)),
            'description'    => $description,
            'layer_name'     => $ds->layer_name,
            'workspace'      => $ds->workspace,
            'status_publish' => $request->status_publish,
            'created_by'     => auth()->id()
        ]);

        return response()->json(['message' => 'Katalog berhasil dibuat']);
    }

    public function show($id)
    {
        $katalog = KatalogData::findOrFail($id);
        return response()->json($katalog);
    }

    public function update(Request $request, $id)
    {
        $katalog = KatalogData::findOrFail($id);

        $request->validate([
            'data_spasial_id' => 'required|exists:data_spasials,id',
            'title'           => 'required|string|max:255',
            'publisher'       => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'status_publish'  => 'required|in:0,1'
        ]);

        $ds = DataSpasial::with('opd')->findOrFail($request->data_spasial_id);

        $metadata = \App\Models\Metadata::firstOrCreate(
            ['data_spasial_id' => $ds->id],
            ['uuid' => Str::uuid(), 'created_by' => auth()->id()]
        );

        // Auto-generate deskripsi jika dikosongkan
        $description = $request->description ?: buildAutoDescription($ds);

        $katalog->update([
            'data_spasial_id'=> $ds->id,
            'metadata_id'    => $metadata->id,
            'title'          => $request->title,
            'publisher'      => ($request->publisher ?: ($ds->opd ? $ds->opd->name : null)),
            'description'    => $description,
            'layer_name'     => $ds->layer_name,
            'workspace'      => $ds->workspace,
            'status_publish' => $request->status_publish
        ]);

        return response()->json(['message' => 'Katalog berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $katalog = KatalogData::findOrFail($id);
        $katalog->delete();

        return response()->json(['message' => 'Katalog berhasil dihapus']);
    }
}
