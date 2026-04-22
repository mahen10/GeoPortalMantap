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

    // ============================================
    // DATATABLE
    // ============================================
   public function datatable()
{
    $query = DataSpasial::with('currentMetadata')->latest();

    return datatables()
        ->of($query)
        ->addIndexColumn()

        // ====================================
        // PREVIEW MAP
        // ====================================
        ->addColumn('preview', function ($r) {
            return "
                <div class='d-flex gap-1 flex-wrap'>
                <button class='btn btn-sm btn-primary btn-preview'
                    data-wfs-proxy='/wfs-proxy'
                    data-wms-proxy='/wms-proxy'
                    data-workspace='{$r->workspace}'
                    data-layer='{$r->workspace}:{$r->layer_name}'
                    data-type='{$r->type}'
                    data-bbox='".json_encode($r->bbox)."'>
                    <i class='mdi mdi-map-search'></i> Preview
                </button>
                <button class='btn btn-sm btn-danger btn-hapus'
                    data-uuid='{$r->uuid}'
                    data-title='" . addslashes($r->title) . "'>
                    <i class='mdi mdi-delete'></i> Hapus
                </button>
                </div>
            ";
        })

        // ====================================
        // METADATA STATUS
        // ====================================
        ->addColumn('metadata', function ($r) {

            $meta = $r->currentMetadata;

            if(!$meta){

                $badge = "<span class='badge bg-danger'>Belum Ada</span>";
                $progress = "";

            }else{

                $color = $meta->completeness >= 80
                    ? "bg-success"
                    : "bg-warning";

                $badge = $meta->completeness == 100
                    ? "<span class='badge bg-success'>Lengkap</span>"
                    : "<span class='badge bg-warning'>{$meta->completeness}%</span>";

                $progress = "
                <div class='progress mt-1' style='height:6px'>
                    <div class='progress-bar {$color}'
                    style='width:{$meta->completeness}%'></div>
                </div>";
            }

            $btnEdit = "<a href='".route('backend.metadata.edit',$r->uuid)."'
                class='btn btn-sm btn-warning mt-1'>
                Kelola
            </a>";

            $btnHistory = "<a href='".route('backend.metadata.history',$r->uuid)."'
                class='btn btn-sm btn-info mt-1'>
                Riwayat
            </a>";

            return $badge.$progress."<br>".$btnEdit." ".$btnHistory;
        })


        ->rawColumns(['preview','metadata'])

        ->make(true);
}

    // ============================================
    // DESTROY
    // ============================================
    public function destroy($uuid)
    {
        $ds = DataSpasial::where('uuid', $uuid)->firstOrFail();
        $ds->delete();
        return response()->json(['message' => 'Data spasial berhasil dihapus']);
    }


    // ============================================
    // STORE (AUTO DETECT FORMAT)
    // ============================================
    public function store(Request $request)
    {
        try {

            $request->validate([
                'file' => 'required|file|max:512000' // max 500MB
            ]);

            $file = $request->file('file');
            $ext  = strtolower($file->getClientOriginalExtension());

            $allowed = ['zip','geojson','json','kml','gpkg','tif','tiff'];

            if (!in_array($ext, $allowed)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Format file tidak didukung'
                ], 422);
            }

            if ($ext === 'zip') {
                return $this->handleShapefile($request);
            }

            if (in_array($ext, ['geojson','json','kml','gpkg'])) {
                return $this->handleVectorFile($file, $ext);
            }

            if (in_array($ext, ['tif','tiff'])) {
                return $this->handleRasterFile($file);
            }

        } catch (\Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ============================================
    // HANDLE SHAPEFILE (PROSES LAMA TETAP)
    // ============================================
    private function handleShapefile(Request $request)
    {
        $uuid = Str::uuid();
        $basePath = storage_path("app/spasial/{$uuid}");
        $extractPath = "{$basePath}/extract";

        mkdir($extractPath, 0777, true);

        $zipFile = $request->file('file');
        $zipName = $zipFile->getClientOriginalName();
        $zipFile->move($basePath, $zipName);

        $zip = new ZipArchive;
        if ($zip->open("{$basePath}/{$zipName}") === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
        } else {
            return response()->json(['status' => 'error', 'message' => 'File ZIP tidak bisa dibuka'], 422);
        }

        $shpFiles = glob($extractPath . '/*.[sS][hH][pP]');
        if (!$shpFiles) {
            $shpFiles = glob($extractPath . '/*/*.[sS][hH][pP]');
            if (!$shpFiles) {
                return response()->json(['status' => 'error', 'message' => 'File .shp tidak ditemukan di dalam ZIP.'], 422);
            }
        }
        $shpPath = $shpFiles[0];

        $tableName = 'zlayer_' . Str::lower(Str::random(16));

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
            $shpPath,
            '-nln', $tableName,
            '-nlt', 'PROMOTE_TO_MULTI',
            '-lco', 'SPATIAL_INDEX=GIST',
            '-overwrite'
        ]);

        $process->setTimeout(3600);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new \Exception($process->getErrorOutput());
        }

        $srs = "EPSG:4326";

        $this->publishToGeoServer($tableName, $srs);

        // Ambil bbox dan geom_type dari PostGIS setelah import
        $geoInfo = $this->getGeoInfoFromPostgis($tableName);

        return $this->saveMetadata(
            $uuid, $zipName, 'vector', 'shp', $tableName, $srs,
            "{$basePath}/{$zipName}",
            $geoInfo['bbox'], $geoInfo['geom_type']
        );
    }

    // ============================================
    // HANDLE VECTOR NON SHP
    // ============================================
    private function handleVectorFile($file, $ext)
    {
        $uuid = Str::uuid();
        $basePath = storage_path("app/spasial/{$uuid}");
        mkdir($basePath, 0777, true);

        $filename = $file->getClientOriginalName();
        $file->move($basePath, $filename);

        $tableName = 'zlayer_' . Str::lower(Str::random(16));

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
            "{$basePath}/{$filename}",
            '-nln', $tableName,
            '-nlt', 'PROMOTE_TO_MULTI',
            '-lco', 'SPATIAL_INDEX=GIST',
            '-overwrite'
        ]);

        $process->setTimeout(3600);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new \Exception($process->getErrorOutput());
        }

        $srs = "EPSG:4326";

        $this->publishToGeoServer($tableName, $srs);

        // Ambil bbox dan geom_type dari PostGIS setelah import
        $geoInfo = $this->getGeoInfoFromPostgis($tableName);

        return $this->saveMetadata(
            $uuid, $filename, 'vector', $ext, $tableName, $srs,
            "{$basePath}/{$filename}",
            $geoInfo['bbox'], $geoInfo['geom_type']
        );
    }

    // ============================================
    // HANDLE RASTER (GEOTIFF)
    // ============================================
    private function handleRasterFile($file)
    {
        $uuid = Str::uuid();
        $basePath = storage_path("app/spasial/{$uuid}");
        mkdir($basePath, 0777, true);

        $filename = $file->getClientOriginalName();
        $file->move($basePath, $filename);

        $layerName = 'zras_' . Str::lower(Str::random(12));

        $this->publishRasterToGeoServer($layerName, "{$basePath}/{$filename}");

        return $this->saveMetadata($uuid, $filename, 'raster', 'tif', $layerName, null, "{$basePath}/{$filename}");
    }

    // ============================================
    // SAVE METADATA
    // ============================================
    private function saveMetadata($uuid, $filename, $type, $format, $layerName, $srs, $filePath, $bbox = null, $geomType = null)
    {
        $data = DataSpasial::create([
            'uuid'          => $uuid,
            'title'         => $filename,
            'type'          => $type,
            'spatial_format'=> $format,
            'storage_path'  => "spasial/{$uuid}",
            'workspace'     => config('services.geoserver.workspace'),
            'datastore'     => config('services.geoserver.datastore'),
            'layer_name'    => $layerName,
            'srs'           => $srs,
            'file_size'     => filesize($filePath),
            'bbox'          => $bbox,      // array [minX, minY, maxX, maxY]
            'geom_type'     => $geomType,  // MULTIPOLYGON, MULTILINESTRING, dll
            'created_by'    => auth()->id(),
        ]);

        SpatialFile::create([
            'data_spasial_id' => $data->id,
            'filename'        => $filename,
            'path'            => "spasial/{$uuid}/{$filename}",
            'mime_type'       => mime_content_type($filePath),
            'extension'       => pathinfo($filename, PATHINFO_EXTENSION),
            'size'            => filesize($filePath)
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data berhasil dipublish',
            'bbox'    => $bbox,
            'geom'    => $geomType,
        ]);
    }

    // ============================================
    // AMBIL BBOX & GEOM TYPE DARI POSTGIS
    // ============================================
    private function getGeoInfoFromPostgis(string $tableName): array
    {
        try {
            $result = DB::select("
                SELECT
                    ST_XMin(ST_Extent(wkb_geometry)) as min_x,
                    ST_YMin(ST_Extent(wkb_geometry)) as min_y,
                    ST_XMax(ST_Extent(wkb_geometry)) as max_x,
                    ST_YMax(ST_Extent(wkb_geometry)) as max_y,
                    GeometryType(wkb_geometry)        as geom_type
                FROM \"{$tableName}\"
                LIMIT 1
            ");

            if ($result && isset($result[0])) {
                $r = $result[0];
                return [
                    'bbox'      => [$r->min_x, $r->min_y, $r->max_x, $r->max_y],
                    'geom_type' => $r->geom_type,
                ];
            }
        } catch (\Exception $e) {
            // Jika gagal (kolom geom beda nama), kembalikan null
        }

        return ['bbox' => null, 'geom_type' => null];
    }

    // ============================================
    // PUBLISH VECTOR
    // ============================================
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

        curl_exec($ch);
        curl_close($ch);
    }

    // ============================================
    // PUBLISH RASTER
    // ============================================
    private function publishRasterToGeoServer($layerName, $filePath)
    {
        $workspace = config('services.geoserver.workspace');
        $geoserver = rtrim(config('services.geoserver.url'), '/');

        $url = "{$geoserver}/rest/workspaces/{$workspace}/coveragestores";

        $xml = "
        <coverageStore>
            <name>{$layerName}</name>
            <type>GeoTIFF</type>
            <enabled>true</enabled>
            <url>file:{$filePath}</url>
        </coverageStore>";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD,
            config('services.geoserver.user') . ':' . config('services.geoserver.pass'));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: text/xml']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);

        curl_exec($ch);
        curl_close($ch);
    }


    // ============================================
    // METADATA
    // ============================================


        public function isMetadataComplete(): bool
    {
        $meta = $this->currentMetadata;

        if (!$meta) return false;

        return
            optional($meta->identification)->title &&
            optional($meta->identification)->abstract &&
            optional($meta->quality)->lineage &&
            $meta->contacts()->exists();
    }

    public function getMetadataStatusAttribute()
    {
        return $this->isMetadataComplete() ? 'complete' : 'incomplete';
    }
}
