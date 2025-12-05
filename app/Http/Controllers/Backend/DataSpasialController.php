<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use App\Models\DataSpasial;
use App\Models\SpatialFile;
use App\Models\User; // Asumsi Model User ada
use App\Jobs\GeoServerPublishJob; // Job yang sudah kita buat
use Exception;
use App\Http\Controllers\Backend\DataSpasialController;

class DataSpasialController extends Controller
{
    /**
     * Tampilkan halaman index data spasial.
     */
    public function index()
    {
        return view('backend.data_spasial.index');
    }

    /**
     * Ambil data untuk DataTables.
     */
    public function datatable()
    {
        $dataSpasials = DataSpasial::with('createdBy')->latest()->get();

        return DataTables::of($dataSpasials)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                // Sederhana, Anda bisa membuat helper atau enum untuk ini
                if ($row->is_published) {
                    return '<span class="badge bg-success">Published</span>';
                }
                if ($row->status_verifikasi == 0) {
                    return '<span class="badge bg-warning">Draft/Pending</span>';
                }
                if ($row->status_verifikasi == 1 && $row->status_validasi == 0) {
                    return '<span class="badge bg-info">Verified, Need Validation</span>';
                }
                return '<span class="badge bg-secondary">Draft</span>';
            })
            ->addColumn('producer', fn($row) => optional($row->producer)->name ?? 'N/A')
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('backend.data_spasial.show', $row->id).'" class="btn btn-sm btn-info me-1"><i class="mdi mdi-eye"></i> Detail</a>';
                $btn .= '<button data-id="'.$row->id.'" class="btn btn-sm btn-danger deleteBtn"><i class="mdi mdi-trash-can"></i> Hapus</button>';
                return $btn;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    /**
     * Store (Upload) data spasial baru.
     */
    public function store(Request $request)
    {
        // 1. VALIDASI DATA
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => ['required', Rule::in(['vector', 'raster', 'tile', 'service', 'stac', 'lidar', 'satellite', 'other'])],
            // File validation: Array wajib ada dan setiap elemen harus berupa file
            'spatial_files' => 'required|array|min:1',
            'spatial_files.*' => 'file|max:500000', // Maks 500MB per file
        ]);

        $current_user = auth()->user();
        $disk = 'geodata'; // Ganti dengan disk yang spesifik untuk data spasial (misal: S3 atau disk lokal khusus)

        try {
            DB::beginTransaction();

            // 2. SIMPAN DATA SPASIAL UTAMA
            $dataSpasial = new DataSpasial();
            $dataSpasial->uuid = (string) Str::uuid();
            $dataSpasial->title = $request->input('title');
            $dataSpasial->description = $request->input('description');
            $dataSpasial->type = $request->input('type');

            // Relasi ke User
            $dataSpasial->producer_id = $current_user->id;
            $dataSpasial->created_by = $current_user->id;
            
            // Simpan model DataSpasial
            $dataSpasial->save(); 

            $totalFileSize = 0;
            $storagePath = 'data_spasial/' . $dataSpasial->uuid;

            // 3. & 4. SIMPAN FILE KE STORAGE DAN ENTRI SpatialFile
            foreach ($request->file('spatial_files') as $file) {
                // Simpan file ke storage
                $filename = $file->getClientOriginalName();
                // Menggunakan putFileAs untuk mempertahankan nama file asli
                $path = Storage::disk($disk)->putFileAs($storagePath, $file, $filename);

                // Buat entri di SpatialFile
                $spatialFile = new SpatialFile();
                $spatialFile->data_spasial_id = $dataSpasial->id;
                $spatialFile->filename = $filename;
                $spatialFile->extension = $file->getClientOriginalExtension();
                $spatialFile->path = $path;
                $spatialFile->size = $file->getSize();
                $spatialFile->mime_type = $file->getMimeType();
                $spatialFile->uploaded_by = $current_user->id;
                $spatialFile->save();

                $totalFileSize += $file->getSize();
            }

            // Update kolom storage info di DataSpasial
            $dataSpasial->storage_path = $storagePath;
            $dataSpasial->file_size = $totalFileSize;
            $dataSpasial->save(); // Simpan lagi setelah update path dan size

            DB::commit(); // Transaksi database sukses!

            // 5. DISPATCH JOB GEOSERVER (Asynchronous)
            // Job ini akan memproses file, mengekstrak bbox/SRS, dan memublikasikan ke GeoServer
            GeoServerPublishJob::dispatch($dataSpasial);

            return response()->json([
                'message' => 'Data spasial berhasil diunggah. Proses publikasi GeoServer telah dimulai.',
                'data_spasial_id' => $dataSpasial->id
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            // Coba hapus direktori yang sudah terunggah jika ada kegagalan DB
            if (isset($storagePath)) {
                 Storage::disk($disk)->deleteDirectory($storagePath);
            }

            // Log error
            \Log::error("GeoSpatial Upload Failed: " . $e->getMessage(), ['file_path' => $storagePath ?? 'N/A']);

            return response()->json(['message' => 'Gagal mengunggah data spasial. Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Tampilkan detail data spasial.
     */
    public function show(DataSpasial $dataSpasial)
    {
        // Muat semua relasi penting
        $dataSpasial->load(['files', 'metadata', 'geoserverLayers', 'rasterProperties', 'producer', 'createdBy']);
        
        // Di sini Anda akan me-return view yang menampilkan detail data dan map OpenLayers
        return view('backend.data_spasial.show', compact('dataSpasial'));
    }

    /**
     * Hapus data spasial dan semua file/relasinya.
     */
    public function destroy(DataSpasial $dataSpasial)
    {
        $disk = 'geodata'; 
        
        try {
            DB::beginTransaction();

            // Opsional: Panggil service untuk menghapus layer dari GeoServer di sini

            // Hapus semua file dari storage
            if ($dataSpasial->storage_path) {
                Storage::disk($disk)->deleteDirectory($dataSpasial->storage_path);
            }

            // Hapus entri DataSpasial (Soft Delete akan digunakan)
            // Relasi cascadeOnDelete di migrasi akan menangani tabel SpatialFile, Metadata, dll.
            $dataSpasial->delete(); 

            DB::commit();

            return response()->json(['message' => 'Data spasial dan semua file berhasil dihapus.'], 200);

        } catch (Exception $e) {
            DB::rollBack();
            \Log::error("GeoSpatial Delete Failed: " . $e->getMessage());
            return response()->json(['message' => 'Gagal menghapus data spasial.'], 500);
        }
    }
}