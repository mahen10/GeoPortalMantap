<?php

namespace App\Jobs;
use Illuminate\Support\Str;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


use Illuminate\Support\Facades\DB;
use App\Models\DataSpasial;
use App\Models\GeoserverLayer;
use App\Models\GeoserverLog;
use Illuminate\Support\Facades\Http;
use Exception;

class GeoServerPublishJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $dataSpasial;

    // Jumlah percobaan ulang jika gagal
    public $tries = 3;

    /**
     * Buat instance Job baru.
     *
     * @param DataSpasial $dataSpasial
     */
    public function __construct(DataSpasial $dataSpasial)
    {
        $this->dataSpasial = $dataSpasial;
    }

    /**
     * Jalankan Job.
     * Logika utama untuk interaksi dengan GeoServer
     */
    public function handle(): void
    {
        $data = $this->dataSpasial;
        $user = $data->createdBy;
        $geoserverBaseUrl = env('GEOSERVER_REST_URL');
        $geoserverAuth = [env('GEOSERVER_USER'), env('GEOSERVER_PASSWORD')];
        
        // 1. Tentukan Workspace dan Layer Name
        $workspace = 'geoportal_' . strtolower(config('app.env', 'dev'));
        $dataStore = Str::slug($data->title, '_');
        $layerName = $dataStore . '_' . $data->uuid;

        try {
            // --- A. PASTIKAN WORKSPACE ADA ---
            $this->logAction($data->id, $user->id, 'CREATE_WORKSPACE', "Mengecek/Membuat Workspace: {$workspace}");
            $this->ensureWorkspaceExists($geoserverBaseUrl, $geoserverAuth, $workspace);

            // --- B. BUAT DATASTORE (Tergantung Tipe Data) ---
            $this->logAction($data->id, $user->id, 'CREATE_DATASTORE', "Membuat Datastore: {$dataStore}");
            $this->createDataStore($geoserverBaseUrl, $geoserverAuth, $workspace, $dataStore, $data);

            // --- C. PUBLIKASIKAN LAYER ---
            $this->logAction($data->id, $user->id, 'PUBLISH_LAYER', "Memublikasikan Layer: {$layerName}");
            $publishResponse = $this->publishLayer($geoserverBaseUrl, $geoserverAuth, $workspace, $dataStore, $layerName);

            // --- D. SIMPAN HASIL KE DB ---
            $this->saveGeoserverLayer($data->id, $workspace, $dataStore, $layerName, $publishResponse, $user->id);

            // >>>>>> PERBAIKAN KRITIS UNTUK MENGISI KOLOM DI data_spasials <<<<<<
            // Menggunakan update() karena lebih rapi dan atomik
            $data->update([
                'workspace' => $workspace,
                'datastore' => $dataStore,
                'layer_name' => $layerName,
                'is_published' => true,
                'published_at' => now(),
                'status_publish' => 1, // Success
            ]);

        } catch (Exception $e) {
            $this->logAction($data->id, $user->id, 'PUBLISH_FAILED', $e->getMessage(), 500);
            $data->update(['status_publish' => 99]); // Error update status saja
            throw $e; // Re-throw exception agar Laravel tahu Job gagal
        }
    }

    // =======================================================
    // METODE PEMBANTU INTERAKSI GEOSERVER
    // =======================================================

    private function ensureWorkspaceExists(string $baseUrl, array $auth, string $workspace)
    {
        // Panggil GeoServer REST API untuk cek dan buat workspace
        $url = "{$baseUrl}/workspaces/{$workspace}";
        
        $response = Http::withBasicAuth($auth[0], $auth[1])->get($url);

        if ($response->successful()) {
            return; // Workspace sudah ada
        }
        
        // Jika tidak ada (404), buat workspace
        $createUrl = "{$baseUrl}/workspaces";
        $payload = ['workspace' => ['name' => $workspace]];
        
        $createResponse = Http::withBasicAuth($auth[0], $auth[1])
                            ->withBody(json_encode($payload), 'application/json')
                            ->post($createUrl);
        
        if (!$createResponse->successful() && $createResponse->status() !== 404) {
             throw new Exception("Gagal membuat workspace GeoServer: " . $createResponse->body());
        }
        // Logika detail log harusnya ada di logAction
    }

    private function createDataStore(string $baseUrl, array $auth, string $workspace, string $dataStoreName, DataSpasial $data)
    {
        // Logika ini sangat kompleks dan tergantung pada tipe file ($data->type).
        // A. Untuk Shapefile/Vector (via File Upload):
        $storeType = 'file-store';
        $mainFilePath = $data->files->firstWhere('file_role', 'main')->path;
        
        // Asumsi data spasial di storage publik/accessible oleh GeoServer atau di-upload via REST API
        $restUploadUrl = "{$baseUrl}/workspaces/{$workspace}/datastores/{$dataStoreName}/file.shp";
        
        // Contoh: upload file ZIP (Shapefile) atau GeoTIFF (Raster)
        // **CATATAN:** Upload data GeoServer REST API memerlukan otentikasi dan metode yang berbeda
        // (misalnya multipart/form-data untuk file atau 'external' untuk path).
        
        // Di sini kita hanya menyimpan entri log bahwa proses datastore sedang dipersiapkan/dibuat.
        // Implementasi sebenarnya membutuhkan library yang menangani upload data geospasial.
        
        // ... Logika aktual upload dan konfigurasi Datastore ...
        
        // Setelah sukses, return sukses atau throw exception
    }

    private function publishLayer(string $baseUrl, array $auth, string $workspace, string $dataStore, string $layerName)
    {
        // Panggil GeoServer REST API untuk memublikasikan layer dari Datastore
        
        // ... Logika actual publish layer ...
        
        return ['status' => 'success', 'details' => 'layer_published']; // Return response JSON dari GeoServer
    }


    // =======================================================
    // METODE PEMBANTU DATABASE
    // =======================================================

    private function logAction(int $dataSpasialId, int $userId, string $operation, string $responsePayload, int $httpStatus = 200)
    {
        GeoserverLog::create([
            'data_spasial_id' => $dataSpasialId,
            'user_id' => $userId,
            'operation' => $operation,
            'endpoint' => env('GEOSERVER_REST_URL') . '/...', // Tambahkan endpoint yang relevan
            'request_payload' => '...', // Simpan payload request yang dikirim
            'response_payload' => $responsePayload,
            'http_status' => $httpStatus,
        ]);
    }

    private function saveGeoserverLayer(int $dataSpasialId, string $workspace, string $dataStore, string $layerName, array $response, int $userId)
    {
        GeoserverLayer::create([
            'data_spasial_id' => $dataSpasialId,
            'uuid' => (string) Str::uuid(),
            'workspace' => $workspace,
            'datastore' => $dataStore,
            'layer_name' => $layerName,
            'service_type' => 'WMS/WFS', // Asumsi
            'geoserver_endpoint' => env('GEOSERVER_WMS_URL'),
            'publish_response' => $response,
            'is_published' => true,
            'published_at' => now(),
            'created_by' => $userId,
        ]);
    }
}