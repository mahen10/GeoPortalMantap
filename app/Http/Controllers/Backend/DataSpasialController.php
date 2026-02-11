<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataSpasial;
use App\Models\SpatialFile;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use ZipArchive;


class DataSpasialController extends Controller
{
    public function index()
    {
        return view('backend.data_spasial.index');
    }

  public function datatable()
{
    return datatables()
        ->of(DataSpasial::latest())
        ->addIndexColumn()

        ->addColumn('preview', function ($r) {

            $baseUrl = rtrim(config('services.geoserver.url'), '/');

            return "
                <button class='btn btn-sm btn-primary btn-preview'
                    data-wms='{$baseUrl}/{$r->workspace}/wms'
                    data-wfs='{$baseUrl}/{$r->workspace}/wfs'
                    data-layer='{$r->qualified_layer_name}'
                    data-workspace='{$r->workspace}'
                    data-table='{$r->layer_name}'>
                    Preview
                </button>
            ";
        })

        ->rawColumns(['preview'])
        ->make(true);
}
    

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:zip'
        ]);

        $uuid = Str::uuid();
        $basePath = storage_path("app/spasial/{$uuid}");
        $extractPath = "{$basePath}/extract";

        mkdir($extractPath, 0777, true);

        // ================= UPLOAD ZIP =================
        $zipFile = $request->file('file');
        $zipName = $zipFile->getClientOriginalName();
        $zipFile->move($basePath, $zipName);

        // ================= EXTRACT =================
        $zip = new ZipArchive;
        if ($zip->open("{$basePath}/{$zipName}") === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
        } else {
            return back()->with('error', 'Zip tidak bisa dibuka');
        }

        // ================= CARI SHP =================
        $shp = glob($extractPath . '/*.shp')[0] ?? null;
        if (!$shp) {
            return back()->with('error', 'SHP tidak ditemukan');
        }

       
      $tableName = 'zlayer_' . Str::lower(Str::random(16));


        // ================= OGR2OGR → POSTGIS =================
        $pgUrl = sprintf(
            "postgresql://%s:%s@%s:5432/%s",
            config('database.connections.pgsql.username'),
            config('database.connections.pgsql.password'),
            config('database.connections.pgsql.host'),
            config('database.connections.pgsql.database')
        );

     $process = new Process([
    'ogr2ogr',
    '-f', 'PostgreSQL',
    $pgUrl,
    $extractPath,   // <<< FOLDER, BUKAN SHP
    '-nln', $tableName,
    '-nlt', 'PROMOTE_TO_MULTI',
    '-lco', 'FID=id',
    '-lco', 'SPATIAL_INDEX=GIST',
    '-overwrite'
]);





        $process->setTimeout(3600);
        $process->run();

        \Log::info("OGR2OGR STDOUT:\n" . $process->getOutput());
\Log::error("OGR2OGR STDERR:\n" . $process->getErrorOutput());

if (!$process->isSuccessful()) {
    throw new \Exception($process->getErrorOutput());
}

        if (!$process->isSuccessful()) {
            return back()->with('error', $process->getErrorOutput());
        }

        // ================= PUBLISH KE GEOSERVER =================
        $this->publishToGeoServer($tableName);

        // ================= SIMPAN METADATA =================
       $data = DataSpasial::create([
    'uuid' => $uuid,
    'title' => $zipName,
    'type' => 'vector',
    'spatial_format' => 'shp',
    'storage_path' => "spasial/{$uuid}",

    // WAJIB !!!
    'workspace'  => config('services.geoserver.workspace'),
    'datastore'  => config('services.geoserver.datastore'),
    'layer_name' => $tableName,

    'created_by' => auth()->id(),
]);


        SpatialFile::create([
            'data_spasial_id' => $data->id,
            'filename' => $zipName,
            'path' => "spasial/{$uuid}/{$zipName}",
            'mime_type' => 'application/zip',
            'extension' => 'zip',
            'size' => filesize("{$basePath}/{$zipName}")
        ]);

        return back()->with('success', 'Upload, PostGIS, dan GeoServer publish berhasil (Draft)');
    }

    // ================= GEO SERVER REST =================
     private function publishToGeoServer($tableName)
{
    $workspace = config('services.geoserver.workspace');
    $datastore = config('services.geoserver.datastore');
    $geoserver = rtrim(config('services.geoserver.url'), '/');

    $url = "{$geoserver}/rest/workspaces/{$workspace}/datastores/{$datastore}/featuretypes";

    $xml = "
    <featureType>
        <name>{$tableName}</name>
        <nativeName>{$tableName}</nativeName>
        <srs>EPSG:4326</srs>
    </featureType>";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD,
        config('services.geoserver.user') . ':' . config('services.geoserver.pass'));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: text/xml']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);

    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code != 201) {
        \Log::error("GeoServer publish gagal: " . $response);
        throw new \Exception("GeoServer publish gagal");
    }
}


}
