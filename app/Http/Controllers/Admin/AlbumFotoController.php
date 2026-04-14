<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AlbumFoto;
use App\Models\KategoriAlbumFoto;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\File;

class AlbumFotoController extends Controller
{
    public function index()
    {
        $kategori = KategoriAlbumFoto::orderBy('name')->get();
        return view('backend.album_foto.index', compact('kategori'));
    }

    public function datatable(Request $request)
    {
        $query = AlbumFoto::with('kategori')->select('album_foto.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('kategori', fn($r) => $r->kategori->name ?? '-')
            ->addColumn('gambar', function($r){
                return $r->gambar
                    ? '<img src="'.asset('uploads/galeri/'.$r->gambar).'" width="80" style="border-radius:5px;">'
                    : '-';
            })
            ->addColumn('action', function($r){
                return '
                <div class="btn-group btn-group-sm" role="group">
                    <button class="btn btn-danger deleteBtn" data-id="'.$r->id.'">
                        <i class="mdi mdi-delete"></i> Hapus
                    </button>
                </div>
                ';
            })
            ->rawColumns(['action','gambar'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_album_foto,id',
            'judul'       => 'required|string|max:255',
            'gambar'      => 'required|image|mimes:jpg,png,jpeg|max:3072',
            'deskripsi'   => 'nullable|string',
        ]);

        $fileName = time().'-'.uniqid().'.'.$request->gambar->extension();
        $request->gambar->move(public_path('uploads/galeri'), $fileName);

        $foto = AlbumFoto::create([
            'kategori_id' => $request->kategori_id,
            'judul'       => $request->judul,
            'gambar'      => $fileName,
            'deskripsi'   => $request->deskripsi,
        ]);

        return response()->json(['message' => 'Foto berhasil diupload', 'data' => $foto]);
    }

    public function destroy($id)
    {
        $foto = AlbumFoto::findOrFail($id);

        if ($foto->gambar && File::exists(public_path('uploads/galeri/'.$foto->gambar))) {
            File::delete(public_path('uploads/galeri/'.$foto->gambar));
        }

        $foto->delete();

        return response()->json(['message' => 'Foto berhasil dihapus']);
    }
}