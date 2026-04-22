<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KatalogData;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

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
        // Hanya tampilkan katalog yang data spasialnya MASIH ADA
        $query = KatalogData::with(['dataSpasial', 'metadata'])
                            ->whereHas('dataSpasial')
                            ->where('status_publish', 1)
                            ->select('katalog_data.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($r) => $r->created_at->format('Y-m-d'))
            ->editColumn('description', function ($r) {
                if (!empty($r->description)) {
                    $d = $r->description;
                    return strlen($d) > 80 ? substr($d, 0, 80) . '...' : $d;
                }
                $ds = $r->dataSpasial;
                if (!$ds) return '-';
                $parts = [];
                if ($ds->geom_type)      $parts[] = $ds->geom_type;
                if ($ds->spatial_format) $parts[] = strtoupper($ds->spatial_format);
                if ($ds->srs)            $parts[] = $ds->srs;
                return implode(' • ', $parts) ?: '-';
            })
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm" role="group">
                    <a href="'.route('katalog.show', $r->uuid).'" class="btn btn-info btn-sm text-white" style="background:#3270FC; border:none; padding:5px 10px; border-radius:4px;">
                        <i class="fal fa-map"></i> Lihat Peta
                    </a>
                </div>
                ';
            })
            ->rawColumns(['action', 'description'])
            ->make(true);
    }

    // Show details
    public function show($uuid)
    {
        $katalog = KatalogData::with(['dataSpasial', 'metadata', 'ogcService'])
                    ->where('uuid', $uuid)
                    ->firstOrFail();

        // ─────────────────────────────────────────────────────────────
        // Query PostGIS: ambil atribut nyata dari layer shapefile
        // ─────────────────────────────────────────────────────────────
        $layerAttributes = [];
        $featureCount    = 0;
        $columnSamples   = [];

        $ds = $katalog->dataSpasial;
        if ($ds && $ds->layer_name) {
            $tableName = $ds->layer_name;

            try {
                // 1. Jumlah fitur/record
                $featureCount = DB::selectOne("SELECT COUNT(*) as total FROM \"{$tableName}\"")?->total ?? 0;

                // 2. Ambil nama kolom (exclude geometri & id teknis)
                $columns = DB::select("
                    SELECT column_name, data_type
                    FROM information_schema.columns
                    WHERE table_name = ?
                      AND column_name NOT IN ('wkb_geometry','ogc_fid','gid','fid','geom','geometry')
                      AND data_type IN ('character varying','text','integer','numeric','double precision','bigint','boolean','date')
                    ORDER BY ordinal_position
                ", [$tableName]);

                // 3. Untuk setiap kolom teks, ambil nilai unik (max 10)
                foreach ($columns as $col) {
                    $colName = $col->column_name;
                    $isText  = in_array($col->data_type, ['character varying', 'text']);

                    if ($isText) {
                        $values = DB::select("
                            SELECT DISTINCT \"{$colName}\" as val
                            FROM \"{$tableName}\"
                            WHERE \"{$colName}\" IS NOT NULL AND \"{$colName}\" != ''
                            ORDER BY \"{$colName}\"
                            LIMIT 15
                        ");
                        $uniqueVals = array_map(fn($v) => $v->val, $values);
                        $columnSamples[$colName] = $uniqueVals;
                    } else {
                        // Untuk numerik, ambil min/max
                        $stat = DB::selectOne("
                            SELECT MIN(\"{$colName}\") as min_val, MAX(\"{$colName}\") as max_val
                            FROM \"{$tableName}\"
                        ");
                        $columnSamples[$colName] = [
                            'type'    => 'numeric',
                            'min'     => $stat->min_val,
                            'max'     => $stat->max_val,
                        ];
                    }

                    $layerAttributes[] = [
                        'name'      => $colName,
                        'data_type' => $col->data_type,
                    ];
                }
            } catch (\Exception $e) {
                // Tabel mungkin tidak ada atau nama kolom berbeda — abaikan
            }
        }

        return view('frontend.katalog.show', compact(
            'katalog', 'layerAttributes', 'featureCount', 'columnSamples'
        ));
    }
}
