<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Models\DataSpasial;
use App\Models\DataSpasialHistory;
use App\Models\SpatialFile; 
use App\Models\User; // Asumsi Model User ada
use ZipArchive;

class DataSpasialController extends Controller
{
    /**
     * Tampilkan halaman Indeks Data Spasial.
     */
    public function index()
    {
        // Gate::authorize('data_spasial.view');
        return view('backend.data_spasial.index'); 
    }

    /**
     * Tampilkan halaman detail Data Spasial.
     */
    public function show(DataSpasial $dataSpasial)
    {
        // Gate::authorize('data_spasial.view');
        
        $mainFile = $dataSpasial->files()->where('file_role', 'main')->first();
        $dataSpasial->load('files'); 

        return view('backend.data_spasial.show', compact('dataSpasial', 'mainFile'));
    }

    /**
     * Handle proses upload file spasial temporer dan analisis GDAL/OGR.
     */
    public function uploadFile(Request $request)
    {
        // Gate::authorize('data_spasial.create');

        // Validasi file: ZIP, TIFF, LAZ/LAS, GeoJSON/JSON, GPKG. Max 500MB (512000 KB).
    $allowed_extensions = [
        'zip', 'tiff', 'tif', 'laz', 'las', 'gpkg', 
        'geojson', 'json'
    ];
    $extension_list = implode(',', $allowed_extensions); // 'zip,tiff,tif,laz,las,gpkg,geojson,json'

    $request->validate([
        'file' => [
            'required',
            'file',
            'max:512000', // Max 500MB
            
            // HAPUS ATURAN 'MIMES' YANG KONFLIK
            // Gantikan dengan SATU ATURAN CUSTOM yang memeriksa SEMUA ekstensi
            'check_spatial_ext:' . $extension_list,
        ],
    ]);
    
    $file = $request->file('file');
    $originalFilename = $file->getClientOriginalName();
        $uniqueId = Str::uuid();
        $tempDir = 'temp_uploads/' . $uniqueId; 
        $extension = $file->getClientOriginalExtension();
        
        // 1. Simpan file ke disk sementara 'temp_uploads'
        $storedPath = $file->storeAs($tempDir, $originalFilename, 'temp_uploads');
        $fullPath = Storage::disk('temp_uploads')->path($storedPath);

        try {
            // 2. Analisis File (termasuk unzip, pencarian file utama, dan simulasi GDAL/OGR)
            $analysisResult = $this->analyzeSpatialFile($fullPath, $extension);
            
            if (!$analysisResult['success']) {
                throw new \Exception($analysisResult['message']);
            }

            // 3. Buat entri DataSpasial (Status: Draft)
            $dataSpasial = DataSpasial::create([
                'uuid'              => $uniqueId,
                'title'             => pathinfo($originalFilename, PATHINFO_FILENAME),
                'description'       => 'Draft data hasil unggahan: ' . $originalFilename,
                'producer_id'       => auth()->id(),
                'type'              => $analysisResult['type'],
                'spatial_format'    => $analysisResult['format'],
                'storage_path'      => $tempDir, 
                'file_size'         => $file->getSize(),
                'geom_type'         => $analysisResult['geom_type'],
                'srs'               => $analysisResult['srs'],
                'bbox'              => $analysisResult['bbox'],
                'status_verifikasi' => 0, // 0 = Draft
                'created_by'        => auth()->id(),
            ]);

            // 4. CATAT FILE KE TABEL spatial_files
            $disk = Storage::disk('temp_uploads');
            // Jika bukan ZIP, gunakan path file tunggal. Jika ZIP, gunakan semua yang diekstrak.
            $allFiles = (strtolower($extension) === 'zip') 
                        ? $disk->allFiles($tempDir) 
                        : [$storedPath]; // Hanya path file tunggal yang diunggah

            $mainFilePath = $analysisResult['main_file_path'] ?? null; 

            foreach ($allFiles as $filePath) {
                $filename = basename($filePath);
                $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                $fullDiskPath = $disk->path($filePath); 

                // Tentukan role file
                $role = 'sidecar';
                if ($mainFilePath && $fullDiskPath === $mainFilePath) {
                    $role = 'main'; 
                } elseif (strtolower($extension) !== 'zip' && $filePath === $storedPath) {
                    // Jika file tunggal (TIFF/JSON/LAZ), file yang diunggah adalah main file
                    $role = 'main';
                }

                SpatialFile::create([
                    'data_spasial_id' => $dataSpasial->id,
                    'filename'        => $filename,
                    'extension'       => $fileExtension,
                    'file_role'       => $role,
                    'path'            => $filePath, 
                    'size'            => file_exists($fullDiskPath) ? filesize($fullDiskPath) : 0,
                    'mime_type'       => $disk->mimeType($filePath),
                    'uploaded_by'     => auth()->id(),
                ]);
            }

            // 5. Catat History
            DataSpasialHistory::create([
                'data_spasial_id'       => $dataSpasial->id,
                'action'                => 'UPLOAD_DRAFT',
                'user_id'               => auth()->id(),
                'new_status_verifikasi' => 0,
                'note'                  => 'File ' . $originalFilename . ' berhasil diunggah dan dianalisis awal.',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File berhasil diunggah dan dianalisis. Silakan lengkapi metadata.',
                'data'    => $dataSpasial
            ], 200);

        } catch (\Exception $e) {
            // Jika terjadi kesalahan, hapus file dan folder sementara
            if (Storage::disk('temp_uploads')->exists($tempDir)) {
                 Storage::disk('temp_uploads')->deleteDirectory($tempDir);
            }
           
            return response()->json([
                'success' => false,
                'message' => 'Gagal menganalisis file: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Route Khusus: Menghasilkan GeoJSON untuk Preview Peta OpenLayers.
     */
    public function getLayerPreview(DataSpasial $dataSpasial)
    {
        // Gate::authorize('data_spasial.view');
        
        
        $mainFile = $dataSpasial->files()->where('file_role', 'main')->first();

        if (!$mainFile) {
            return response()->json(['error' => 'File spasial utama tidak ditemukan.'], 404);
        }

        $fullPath = Storage::disk('temp_uploads')->path($mainFile->path);

        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File fisik tidak ditemukan di server.'], 404);
        }
        
 
 // app/Http/Controllers/Backend/DataSpasialController.php, di fungsi getLayerPreview()

if ($dataSpasial->type === 'vector') {
    $ogrPath = "/usr/bin/ogr2ogr"; 
    $targetSrs = 'EPSG:4326';
    
    // Perintah: Reproject ke 4326 dan alihkan error (stderr) ke output (stdout)
    // $command tetap sama: menangkap semua output log dan data ke $geoJsonOutput
   $command = "$ogrPath -f GeoJSON /vsistdout/ " . escapeshellarg($fullPath) . " -t_srs $targetSrs -lco COORDINATE_PRECISION=5 -limit 100 2>&1"; 
    
    $geoJsonOutput = shell_exec($command);

    // --- LOGIKA PEMBERSIHAN OUTPUT BARU ---
    
    // 1. Cari posisi karakter '{' pertama, yang menandakan awal GeoJSON.
    $jsonStartPos = strpos($geoJsonOutput, '{');
    
    if ($jsonStartPos === false) {
        // Jika '{' tidak ditemukan sama sekali, berarti GDAL gagal mengkonversi.
         return response()->json([
             'error' => 'Gagal konversi GeoJSON. Log GDAL tidak mengandung karakter awal JSON ({).',
             'log' => Str::limit($geoJsonOutput, 500)
         ], 500);
    }
    
    // 2. Potong string dari posisi '{' pertama.
    $cleanGeoJsonOutput = substr($geoJsonOutput, $jsonStartPos);
    
    // 3. Cek jika output yang bersih valid (Gunakan output yang sudah bersih untuk decode)
    json_decode($cleanGeoJsonOutput);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        // Jika masih gagal setelah dibersihkan, ada masalah serius pada struktur JSON-nya.
        return response()->json([
            'error' => 'Output GDAL memiliki format JSON yang rusak, bahkan setelah dibersihkan.',
            'log' => 'Error: ' . json_last_error_msg()
        ], 500);
    }

    // Kembalikan GeoJSON yang sudah bersih
    return response($cleanGeoJsonOutput)->header('Content-Type', 'application/json');
}
        elseif ($dataSpasial->type === 'raster') {
            return response()->json(['error' => 'Raster data memerlukan pemrosesan tiling untuk preview web.'], 501);
        }

        return response()->json(['error' => 'Tipe data tidak didukung untuk preview langsung.'], 501);
    }
    
    /**
     * Ambil data untuk DataTables.
     */
    public function datatable()
    {
        // Pastikan relasi producer dan kugiUnsur ada di Model DataSpasial
        $data = DataSpasial::with(['producer', 'kugiUnsur'])
            ->latest('id')
            ->get();

        return DataTables::of($data)
            ->addIndexColumn()
            // Perlu penanganan null, pastikan relasi dimuat atau gunakan null coalescing
            ->addColumn('producer_name', fn($row) => $row->producer->name ?? '-') 
->addColumn('kugi_name', fn($row) => $row->kugi_unsur_id ?? '-')
            ->addColumn('status', fn($row) => $this->formatStatus($row))
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('backend.data_spasial.show', $row->id).'" class="btn btn-info btn-sm viewBtn"><i class="mdi mdi-eye"></i> Detail</a> ';
                if ($row->status_verifikasi == 0) {
                     $btn .= '<button class="btn btn-warning btn-sm editBtn ms-1" data-id="'.$row->id.'"><i class="mdi mdi-pencil"></i> Edit Metadata</button>';
                }
                return $btn;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
    
    // --- FUNGSI HELPER SPASIAL ---
    
    /**
     * FUNGSI KRITIS: Analisis File Spasial. 
     */
    private function analyzeSpatialFile(string $fullPath, string $extension): array
    {
        $output = [
            'success' => false, 'message' => 'Format file tidak didukung atau analisis GDAL gagal.', 
            'type' => 'other', 'format' => strtoupper($extension), 'geom_type' => null, 
            'srs' => 'EPSG:4326', 'bbox' => [0, 0, 0, 0], 'main_file_path' => $fullPath
        ];

        $extractedPath = dirname($fullPath);
        $mainFile = $fullPath;
        $extLower = strtolower($extension);

        // 1. UNZIP FILE (Jika ZIP)
        if ($extLower === 'zip') {
            $zip = new ZipArchive;
            if ($zip->open($fullPath) === TRUE) {
                $zip->extractTo($extractedPath);
                $zip->close();
                
                $mainFileResult = $this->findMainSpatialFile(new \SplFileInfo($extractedPath));
                
                if ($mainFileResult['path']) {
                    $mainFile = $mainFileResult['path'];
                    $output['type'] = $mainFileResult['type'];
                    $output['format'] = $mainFileResult['format'];
                } else {
                    $output['message'] = "ZIP berhasil dibuka, tetapi tidak ditemukan file spasial utama (misal: .shp, .geojson, .tif) di dalamnya.";
                    return $output;
                }
            } else {
                $output['message'] = "Gagal membuka atau mengekstrak file ZIP.";
                return $output;
            }
        } else {
            // File non-ZIP (GeoTIFF, LAZ, GeoJSON, GPKG)
            if (in_array($extLower, ['tif', 'tiff'])) {
                $output['type'] = 'raster';
                $output['format'] = 'GeoTIFF';
            } elseif (in_array($extLower, ['las', 'laz'])) {
                $output['type'] = 'lidar';
                $output['format'] = 'LAS/LAZ';
            } elseif (in_array($extLower, ['geojson', 'json', 'gpkg'])) {
                $output['type'] = 'vector';
                $output['format'] = strtoupper($extLower);
            } else {
                 $output['message'] = "Ekstensi file tunggal $extension tidak didukung.";
                 return $output;
            }
        }

        // --- SIMULASI HASIL GDAL/OGR ---
        $output['success'] = true; 
        $output['main_file_path'] = $mainFile; 

        if ($output['type'] === 'vector') {
            $output['geom_type'] = ($output['format'] == 'GPKG' || $output['format'] == 'GEOJSON') ? 'Mixed' : 'Polygon'; // Default Polygon untuk simulasi SHP
            $output['srs'] = 'EPSG:4326';
            $output['bbox'] = [106.82, -6.17, 107.00, -6.00]; 

        } elseif ($output['type'] === 'raster') {
            $output['geom_type'] = null; 
            $output['srs'] = 'EPSG:32748'; 
            $output['bbox'] = [400000, 9100000, 401000, 9101000];
        } elseif ($output['type'] === 'lidar') {
            $output['geom_type'] = 'Point'; 
            $output['srs'] = 'EPSG:4978'; 
        }
        
        return $output;
    }
    
    /**
     * Helper: Mencari file spasial utama secara rekursif di dalam direktori
     */
    private function findMainSpatialFile(\SplFileInfo $dir): array
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir->getPathname(), \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $path = $file->getPathname();
                $extension = strtolower($file->getExtension());

                if ($extension === 'shp') {
                    return ['path' => $path, 'type' => 'vector', 'format' => 'SHP'];
                }
                if ($extension === 'geojson' || $extension === 'json' || $extension === 'gpkg') {
                    return ['path' => $path, 'type' => 'vector', 'format' => strtoupper($extension)];
                }
                if ($extension === 'tif' || $extension === 'tiff') {
                    return ['path' => $path, 'type' => 'raster', 'format' => 'GeoTIFF'];
                }
                if ($extension === 'laz' || $extension === 'las') {
                    return ['path' => $path, 'type' => 'lidar', 'format' => 'LAS/LAZ'];
                }
            }
        }

        return ['path' => null, 'type' => null, 'format' => null];
    }

    /**
     * SIMULASI: Menghasilkan GeoJSON dummy untuk preview
     */
    private function simulateGeoJsonOutput(string $geomType = 'Polygon'): string
    {
        $coordinates = [];

        if (str_contains(strtolower($geomType), 'polygon')) {
            $coordinates = [[[106.85, -6.15], [106.90, -6.15], [106.90, -6.20], [106.85, -6.20], [106.85, -6.15]]];
            $geomType = 'Polygon';
        } elseif (str_contains(strtolower($geomType), 'line')) {
            $coordinates = [[106.80, -6.10], [106.95, -6.25]];
            $geomType = 'LineString';
        } elseif (str_contains(strtolower($geomType), 'point')) {
            $coordinates = [106.87, -6.17];
            $geomType = 'Point';
        } else {
             // Default ke Polygon jika tidak terdeteksi
             $coordinates = [[[106.85, -6.15], [106.90, -6.15], [106.90, -6.20], [106.85, -6.20], [106.85, -6.15]]];
             $geomType = 'Polygon';
        }


        return json_encode([
            'type' => 'FeatureCollection',
            'features' => [
                [
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => $geomType,
                        'coordinates' => $coordinates
                    ],
                    'properties' => ['name' => 'Data Preview']
                ]
            ]
        ]);
    }
    
    /**
     * Format tampilan status verifikasi
     */
    private function formatStatus(DataSpasial $dataSpasial): string
    {
        $map = [
            0 => ['color' => 'secondary', 'text' => 'Draft'],
            1 => ['color' => 'warning', 'text' => 'Pending Verifikasi'],
            2 => ['color' => 'success', 'text' => 'Terverifikasi'],
            3 => ['color' => 'danger', 'text' => 'Ditolak'],
        ];
        $status = $map[$dataSpasial->status_verifikasi] ?? ['color' => 'dark', 'text' => 'Status Tidak Diketahui'];
        return '<span class="badge bg-'.$status['color'].'">'.$status['text'].'</span>';
    }

    // Fungsi resource lainnya (dibiarkan kosong)
    public function store(Request $request) { /* ... */ }
    public function edit(DataSpasial $dataSpasial) { /* ... */ }
    public function update(Request $request, DataSpasial $dataSpasial) { /* ... */ }
    public function destroy(DataSpasial $dataSpasial) { /* ... */ }
}