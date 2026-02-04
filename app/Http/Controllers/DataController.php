<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpatialData;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class DataController extends Controller
{
    // DATATABLE (server-side)
     public function index()
    {
        return view('backend.data.index');
    }
    
    public function datatable(Request $request)
    {
        $query = SpatialData::with('producer')->select('data_spasial.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('producer_name', function($row){
                return $row->producer?->name ?? '-';
            })
            ->addColumn('status_publish_label', function($row){
                return $row->status_publish == 1 ? '<span class="badge bg-success">Published</span>' : '<span class="badge bg-secondary">Draft</span>';
            })
            ->addColumn('action', function($row){
                $btn = '<button class="btn btn-sm btn-info previewBtn" data-id="'.$row->id.'"><i class="mdi mdi-eye"></i></button> ';
                $btn .= '<button class="btn btn-sm btn-warning editBtn" data-id="'.$row->id.'"><i class="mdi mdi-pencil"></i></button> ';
                $btn .= '<button class="btn btn-sm btn-danger deleteBtn" data-id="'.$row->id.'"><i class="mdi mdi-delete"></i></button>';
                return $btn;
            })
            ->rawColumns(['status_publish_label','action'])
            ->make(true);
    }

    // AJAX - Preview existing data (returns JSON: layers[])
    public function ajaxPreview($id)
    {
        $data = SpatialData::findOrFail($id);
        $layers = $this->buildLayersFromModel($data);
        return response()->json(['layers' => $layers, 'data' => $data]);
    }

    // AJAX - Preview uploaded ZIP (during upload) -> convert and return layers (stores converted geojson into storage/public/temp/{uuid})
    public function ajaxUploadPreview(Request $request)
{
    // Validasi ZIP
    $request->validate([
        'file' => 'required|file|mimes:zip|max:204800'
    ]);

    $file = $request->file('file');
    $uuid = (string) Str::uuid();
    $tempDir = storage_path('app/public/temp/' . $uuid);

    if (!file_exists($tempDir)) {
        mkdir($tempDir, 0777, true);
    }

    $zip = new \ZipArchive;
    $layers = [];

    // ============================
    // 1. Extract ZIP
    // ============================
    if ($zip->open($file->getPathname()) === TRUE) {
        $zip->extractTo($tempDir);
        $zip->close();
    } else {
        return response()->json(['error' => 'ZIP gagal dibuka'], 422);
    }

    // ============================
    // 2. Cari file SHP aman (meskipun nama ada SPASI)
    // ============================
    $shpFiles = [];
    $rii = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($tempDir));

    foreach ($rii as $f) {
        if ($f->isDir()) continue;
        if (strtolower($f->getExtension()) === 'shp') {
            $shpFiles[] = $f->getPathname();
        }
    }

    if (empty($shpFiles)) {
        \Log::error("ZIP tidak berisi file SHP", ['folder' => $tempDir]);
        return response()->json([
            'error' => 'ZIP tidak berisi file SHP'
        ], 422);
    }

    // ============================
    // 3. Convert setiap SHP → GeoJSON
    // ============================
    foreach ($shpFiles as $shp) {

        $base = pathinfo($shp, PATHINFO_FILENAME);
        $geojsonFile = $tempDir . '/' . $base . '.geojson';

        // command mapshaper
        $cmd = "mapshaper " . escapeshellarg($shp)
             . " -o format=geojson " . escapeshellarg($geojsonFile);

        exec($cmd . " 2>&1", $output, $returnCode);

        if ($returnCode !== 0) {
            \Log::error("Mapshaper error", [
                'cmd'   => $cmd,
                'output'=> $output
            ]);
            continue;
        }

        if (!file_exists($geojsonFile)) {
            \Log::error("GeoJSON tidak terbentuk", [
                'file' => $geojsonFile
            ]);
            continue;
        }

        // baca geometry type
        $json = json_decode(file_get_contents($geojsonFile), true);
        $geom = $json['features'][0]['geometry']['type'] ?? 'Unknown';

        // siapkan URL untuk frontend
        $layers[] = [
            'name'      => $base,
            'type'      => 'geojson',
            'path'      => asset('storage/temp/' . $uuid . '/' . $base . '.geojson'),
            'geom_type' => $geom
        ];
    }

    return response()->json([
        'uuid'   => $uuid,
        'layers' => $layers
    ]);
}



    // STORE (AJAX)
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:geojson,zip,tif|max:20480',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $ext = strtolower($file->getClientOriginalExtension());

        // store file in storage/app/public/data-spasial
        $filename = time().'_'.Str::slug(pathinfo($originalName, PATHINFO_FILENAME)).'.'.$ext;
        $storePath = $file->storeAs('public/data-spasial', $filename); // returns path like public/data-spasial/...
        $publicPath = 'data-spasial/'.$filename; // relative to storage/app/public

        $uuid = (string) Str::uuid();
        $geom_type = null;
        $epsg = null;

        // detect types
        if ($ext === 'geojson') {
            $json = json_decode(file_get_contents($file->getPathname()), true);
            $geom_type = $json['features'][0]['geometry']['type'] ?? null;
            if (isset($json['crs']['properties']['name'])) {
                preg_match('/EPSG:(\d+)/', $json['crs']['properties']['name'], $m);
                $epsg = $m[1] ?? '4326';
            } else {
                $epsg = '4326';
            }
        }

        if ($ext === 'zip') {
            // extract first shp to temp and convert to read geom_type
            $tempDir = storage_path('app/public/temp/'.$uuid);
            if (!file_exists($tempDir)) mkdir($tempDir, 0755, true);

            $zip = new \ZipArchive;
            if ($zip->open($file->getPathname()) === TRUE) {
                $zip->extractTo($tempDir);
                $zip->close();

                $shpFiles = glob($tempDir.'/*.shp');
                if (count($shpFiles) > 0) {
                    $geojsonFile = $tempDir.'/preview.geojson';
                    $cmd = "mapshaper ".escapeshellarg($shpFiles[0])." -o format=geojson ".escapeshellarg($geojsonFile);
                    exec($cmd);
                    if (file_exists($geojsonFile)) {
                        $json = json_decode(file_get_contents($geojsonFile), true);
                        $geom_type = $json['features'][0]['geometry']['type'] ?? null;
                        $epsg = '4326';
                    }
                }
            }
        }

        if ($ext === 'tif') {
            $geom_type = 'Raster';
            $epsg = '4326';
        }

        $data = SpatialData::create([
            'uuid' => $uuid,
            'title' => $request->input('title') ?? $originalName,
            'description' => $request->input('description'),
            'producer_id' => auth()->id(),
            'file_path' => $publicPath,
            'geom_type' => $geom_type,
            'epsg' => $epsg,
            'created_by' => auth()->id()
        ]);

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    // UPDATE (AJAX) - partial update, file optional
    public function update(Request $request, $id)
    {
        $data = SpatialData::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:geojson,zip,tif|max:20480'
        ]);

        if ($request->hasFile('file')) {
            // delete old file if exists
            if ($data->file_path && Storage::disk('public')->exists($data->file_path)) {
                Storage::disk('public')->delete($data->file_path);
            }

            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = time().'_'.Str::slug(pathinfo($originalName, PATHINFO_FILENAME)).'.'.$ext;
            $file->storeAs('public/data-spasial', $filename);
            $publicPath = 'data-spasial/'.$filename;

            // detect
            $geom_type = null;
            $epsg = null;
            if ($ext === 'geojson') {
                $json = json_decode(file_get_contents($file->getPathname()), true);
                $geom_type = $json['features'][0]['geometry']['type'] ?? null;
                $epsg = '4326';
            } elseif ($ext === 'zip') {
                $tempDir = storage_path('app/public/temp/'.(string) Str::uuid());
                if (!file_exists($tempDir)) mkdir($tempDir, 0755, true);
                $zip = new \ZipArchive;
                if ($zip->open($file->getPathname()) === TRUE) {
                    $zip->extractTo($tempDir);
                    $zip->close();
                    $shpFiles = glob($tempDir.'/*.shp');
                    if (count($shpFiles) > 0) {
                        $geojsonFile = $tempDir.'/preview.geojson';
                        $cmd = "mapshaper ".escapeshellarg($shpFiles[0])." -o format=geojson ".escapeshellarg($geojsonFile);
                        exec($cmd);
                        if (file_exists($geojsonFile)) {
                            $json = json_decode(file_get_contents($geojsonFile), true);
                            $geom_type = $json['features'][0]['geometry']['type'] ?? null;
                            $epsg = '4326';
                        }
                    }
                }
            } elseif ($ext === 'tif') {
                $geom_type = 'Raster';
                $epsg = '4326';
            }

            $data->file_path = $publicPath;
            $data->geom_type = $geom_type;
            $data->epsg = $epsg;
        }

        if ($request->filled('title')) $data->title = $request->input('title');
        if ($request->filled('description')) $data->description = $request->input('description');
        $data->updated_by = auth()->id();
        $data->save();

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    // DELETE (AJAX)
    public function destroy($id)
    {
        $data = SpatialData::findOrFail($id);
        // delete stored file
        if ($data->file_path && Storage::disk('public')->exists($data->file_path)) {
            Storage::disk('public')->delete($data->file_path);
        }
        $data->delete();
        return response()->json(['status' => 'success']);
    }

    // helper: build layers array for preview from a SpatialData model
    private function buildLayersFromModel(SpatialData $data)
    {
        $layers = [];
        $fullPublicPath = storage_path('app/public/'.$data->file_path);

        if (str_ends_with($data->file_path, '.geojson')) {
            $layers[] = [
                'name' => $data->title,
                'type' => 'geojson',
                'path' => asset('storage/'.$data->file_path),
                'geom_type' => $data->geom_type
            ];
        }

        if (str_ends_with($data->file_path, '.zip')) {
            $tempDir = storage_path('app/public/temp/'.$data->uuid);
            if (!file_exists($tempDir)) mkdir($tempDir, 0755, true);

            // extract zip again to temp if not exists
            $zip = new \ZipArchive;
            $zipPath = storage_path('app/public/'.$data->file_path);
            if (file_exists($zipPath) && $zip->open($zipPath) === TRUE) {
                $zip->extractTo($tempDir);
                $zip->close();
                foreach (glob($tempDir.'/*.shp') as $shp) {
                    $base = pathinfo($shp, PATHINFO_FILENAME);
                    $geojsonFile = $tempDir.'/'.$base.'.geojson';
                    $cmd = "mapshaper ".escapeshellarg($shp)." -o format=geojson ".escapeshellarg($geojsonFile);
                    exec($cmd);
                    if (file_exists($geojsonFile)) {
                        $json = json_decode(file_get_contents($geojsonFile), true);
                        $geom_type = $json['features'][0]['geometry']['type'] ?? 'Unknown';
                        $layers[] = [
                            'name' => $base,
                            'type' => 'geojson',
                            'path' => asset('storage/temp/'.$data->uuid.'/'.$base.'.geojson'),
                            'geom_type' => $geom_type
                        ];
                    }
                }
            }
        }

        if (str_ends_with($data->file_path, '.tif')) {
            $layers[] = [
                'name' => $data->title,
                'type' => 'raster',
                'path' => asset('storage/'.$data->file_path),
                'geom_type' => 'Raster'
            ];
        }

        return $layers;
    }
}
