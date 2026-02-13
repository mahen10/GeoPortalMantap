<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataSpasial;
use App\Models\SpatialFile;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use ZipArchive;
use DB;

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
            $bbox = $r->bbox ? htmlspecialchars(json_encode($r->bbox), ENT_QUOTES, 'UTF-8') : '';

            return "
                <button class='btn btn-sm btn-primary btn-preview'
                    data-wms='{$baseUrl}/{$r->workspace}/wms'
                    data-wfs='{$baseUrl}/{$r->workspace}/wfs'
                    data-layer='{$r->qualified_layer_name}'
                    data-workspace='{$r->workspace}'
                    data-table='{$r->layer_name}'
                    data-bbox='{$bbox}'>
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
        $shpFiles = glob($extractPath . '/*.shp');
        if (!$shpFiles) {
            return back()->with('error', 'File SHP tidak ditemukan');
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
            $extractPath,
            '-nln', $tableName,
            '-nlt', 'PROMOTE_TO_MULTI',
            '-lco', 'FID=id',
            '-lco', 'SPATIAL_INDEX=GIST',
            '-overwrite'
        ]);

        $process->setTimeout(3600);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new \Exception($process->getErrorOutput());
        }

        // ================= AMBIL METADATA DARI POSTGIS =================
        // ================= AMBIL NAMA KOLOM GEOMETRY =================
     // ================= AMBIL NAMA KOLOM GEOMETRY =================
$geomColumn = DB::selectOne("
    SELECT f_geometry_column 
    FROM geometry_columns 
    WHERE f_table_name = '{$tableName}'
");

if (!$geomColumn) {
    throw new \Exception("Kolom geometry tidak ditemukan.");
}

$geomField = $geomColumn->f_geometry_column;

// ================= AMBIL GEOM TYPE & SRID =================
$metaInfo = DB::selectOne("
    SELECT 
        GeometryType({$geomField}) as geom_type,
        ST_SRID({$geomField}) as srid
    FROM {$tableName}
    WHERE {$geomField} IS NOT NULL
    LIMIT 1
");

// ================= AMBIL BBOX =================
$extent = DB::selectOne("
    SELECT ST_Extent({$geomField}) as bbox
    FROM {$tableName}
");

$bbox = null;

if ($extent && $extent->bbox) {
    // format BOX(minx miny,maxx maxy)
    preg_match('/BOX\\((.*)\\)/', $extent->bbox, $matches);
    if (isset($matches[1])) {
        $coords = explode(',', $matches[1]);
        $min = explode(' ', trim($coords[0]));
        $max = explode(' ', trim($coords[1]));

        $bbox = [
            (float) $min[0],
            (float) $min[1],
            (float) $max[0],
            (float) $max[1],
        ];
    }
}

$srid = $metaInfo->srid ?: 4326;
$srs  = "EPSG:{$srid}";

       // ================= AMBIL NAMA KOLOM GEOMETRY =================
$geomColumn = DB::selectOne("
    SELECT f_geometry_column 
    FROM geometry_columns 
    WHERE f_table_name = '{$tableName}'
");

if (!$geomColumn) {
    throw new \Exception("Kolom geometry tidak ditemukan.");
}

$geomField = $geomColumn->f_geometry_column;

// ================= AMBIL GEOM TYPE & SRID =================
$metaInfo = DB::selectOne("
    SELECT 
        GeometryType({$geomField}) as geom_type,
        ST_SRID({$geomField}) as srid
    FROM {$tableName}
    WHERE {$geomField} IS NOT NULL
    LIMIT 1
");

// ================= AMBIL BBOX =================
$extent = DB::selectOne("
    SELECT ST_Extent({$geomField}) as bbox
    FROM {$tableName}
");

$bbox = null;

if ($extent && $extent->bbox) {
    preg_match('/BOX\\((.*)\\)/', $extent->bbox, $matches);
    if (isset($matches[1])) {
        $coords = explode(',', $matches[1]);
        $min = explode(' ', trim($coords[0]));
        $max = explode(' ', trim($coords[1]));

        $bbox = [
            (float) $min[0],
            (float) $min[1],
            (float) $max[0],
            (float) $max[1],
        ];
    }
}

$srid = $metaInfo->srid ?: 4326;
$srs  = "EPSG:{$srid}";


        // ================= PUBLISH KE GEOSERVER =================
        $this->publishToGeoServer($tableName, $srs);

        // ================= SIMPAN METADATA =================
        $data = DataSpasial::create([
            'uuid'        => $uuid,
            'title'       => $zipName,
            'type'        => 'vector',
            'spatial_format' => 'shp',
            'storage_path'=> "spasial/{$uuid}",
            'workspace'   => config('services.geoserver.workspace'),
            'datastore'   => config('services.geoserver.datastore'),
            'layer_name'  => $tableName,
           'geom_type'   => $metaInfo->geom_type ?? null,
            'srs'         => $srs,
            'bbox'        => $bbox,
            'file_size'   => filesize("{$basePath}/{$zipName}"),
            'created_by'  => auth()->id(),
        ]);

        SpatialFile::create([
            'data_spasial_id' => $data->id,
            'filename' => $zipName,
            'path' => "spasial/{$uuid}/{$zipName}",
            'mime_type' => 'application/zip',
            'extension' => 'zip',
            'size' => filesize("{$basePath}/{$zipName}")
        ]);

        return back()->with('success', 'Upload, PostGIS, dan GeoServer publish berhasil');
    }

    // ================= GEO SERVER REST =================
    private function publishToGeoServer($tableName, $srs)
    {
        $workspace = config('services.geoserver.workspace');
        $datastore = config('services.geoserver.datastore');
        $geoserver = rtrim(config('services.geoserver.url'), '/');

        $url = "{$geoserver}/rest/workspaces/{$workspace}/datastores/{$datastore}/featuretypes";

        $xml = "
        <featureType>
            <name>{$tableName}</name>
            <nativeName>{$tableName}</nativeName>
            <srs>{$srs}</srs>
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

        // ===== FORCE RECALCULATE BBOX =====
        $bboxUrl = "{$geoserver}/rest/workspaces/{$workspace}/datastores/{$datastore}/featuretypes/{$tableName}.xml?recalculate=nativebbox,latlonbbox";

        $ch = curl_init($bboxUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD,
            config('services.geoserver.user') . ':' . config('services.geoserver.pass'));
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: text/xml']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "<featureType><enabled>true</enabled></featureType>");
        curl_exec($ch);
        curl_close($ch);
    }
}
