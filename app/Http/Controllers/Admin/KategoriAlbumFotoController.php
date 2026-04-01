<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriAlbumFoto;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class KategoriAlbumFotoController extends Controller
{
    public function index()
    {
        return view('backend.kategori_album_foto.index');
    }

    public function datatable(Request $request)
    {
        $query = KategoriAlbumFoto::select('id','name','slug','description','created_at');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', function($r){
                return $r->created_at ? $r->created_at->format('Y-m-d') : '';
            })
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-warning editBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-pencil"></i> Ubah
                    </button>
                    <button class="btn btn-danger deleteBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i> Hapus
                    </button>
                </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150|unique:kategori_album_foto,name',
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);

        $base = $slug;
        $i = 1;
        while (KategoriAlbumFoto::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        $data = KategoriAlbumFoto::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Kategori album foto berhasil dibuat',
            'data' => $data
        ]);
    }

    public function show($id)
    {
        return response()->json(KategoriAlbumFoto::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $data = KategoriAlbumFoto::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:150|unique:kategori_album_foto,name,'.$data->id,
            'description' => 'nullable|string',
        ]);

        $slug = Str::slug($request->name);
        $base = $slug; $i = 1;

        while (KategoriAlbumFoto::where('slug',$slug)->where('id','!=',$data->id)->exists()) {
            $slug = $base.'-'.$i++;
        }

        $data->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return response()->json(['message'=>'Kategori album foto berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $data = KategoriAlbumFoto::findOrFail($id);
        $data->delete();

        return response()->json(['message'=>'Kategori album foto berhasil dihapus']);
    }
}