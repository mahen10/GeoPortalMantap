<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Opd;
use App\Models\Province;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;

class OpdController extends Controller
{
    public function index()
    {
        return view('backend.opd.index');
    }

    public function datatable(Request $request)
    {
        $query = Opd::select('id','nama_opd','is_active','created_at');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('is_active', function($r){
                return $r->is_active
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-danger">Nonaktif</span>';
            })
            ->editColumn('created_at', function($r){
                return $r->created_at ? $r->created_at->format('Y-m-d') : '';
            })
            ->addColumn('action', function($r){
                return '
                 <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-warning editBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i> Ubah
                    </button>
                    <button type="button" class="btn btn-danger deleteBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i> Hapus
                    </button>
                </div>
    ';
            })
            ->rawColumns(['is_active','action'])
            ->make(true);
    }

    public function store(Request $request)
    {
          $request->validate([
        'nama_opd' => [
            'required',
            'string',
            'max:255',
            Rule::unique('opds','nama_opd')
        ],
        ]);

        $province = Province::first();

          $opd = Opd::create([
        'province_id' => $province->id, // ← otomatis
        'nama_opd'    => $request->nama_opd,
        'is_active'   => true,
    ]);

        return response()->json(['message' => 'OPD berhasil dibuat', 'data' => $opd]);
    }

    public function show($id)
    {
        $opd = Opd::findOrFail($id);
        return response()->json($opd);
    }

    public function update(Request $request, $id)
    {
        $opd = Opd::findOrFail($id);

         $request->validate([
        'nama_opd' => [
            'required',
            'string',
            'max:255',
            Rule::unique('opds','nama_opd')->ignore($opd->id)
        ],
    ]);
 
    $province = Province::first();

    $opd->update([
        'province_id' => $province->id, // tetap otomatis
        'nama_opd'    => $request->nama_opd,
        'is_active'   => $request->boolean('is_active'),
    ]);

        return response()->json(['message' => 'OPD berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $opd = Opd::findOrFail($id);
        $opd->delete();

        return response()->json(['message' => 'OPD berhasil dihapus']);
    }
}
