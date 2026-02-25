<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Opd; // ← TAMBAHKAN INI
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $opds  = Opd::where('is_active', 1)->get();
        return view('backend.users.index', compact('roles','opds'));
    }

    public function datatable(Request $request)
    {
        $query = User::with(['roles','opd'])->select('users.*');
        $users = $query->skip($request->start)->take($request->length)->get();

        $data = [];
        $no = $request->start + 1;

        foreach ($users as $u) {

            $role = $u->roles->first();
            $roleName = $role?->name ?? '-';

            $color = [
                'admin'  => 'danger',
                'editor' => 'primary',
                'user'   => 'success',
            ][$roleName] ?? 'secondary';

            $data[] = [
                'no'     => $no++,
                'name'   => $u->name,
                'email'  => $u->email,
                'opd' => $u->opd?->nama_opd ?? '-',
                'role'   => '<span class="badge bg-'.$color.'">'.$roleName.'</span>',
                'action' => '
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-warning editBtn" data-id="'.$u->id.'">
                            <i class="mdi mdi-pencil"></i> Ubah
                        </button>
                        <button type="button" class="btn btn-danger deleteBtn" data-id="'.$u->id.'">
                            <i class="mdi mdi-delete"></i> Hapus
                        </button>
                    </div>
                '
            ];
        }

        return response()->json([
            "draw" => intval($request->draw),
            "recordsTotal" => User::count(),
            "recordsFiltered" => User::count(),
            "data" => $data
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:4',
            'role'     => 'required|exists:roles,name',
            'opd_id'   => 'nullable|exists:opds,id'
            
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'opd_id'   => $request->opd_id
        ]);

        $user->assignRole($request->role);

        return response()->json(['message' => 'User berhasil ditambahkan']);
    }

    public function show($id)
    {
        $user = User::with('roles')->findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|exists:roles,name',
            'opd_id' => 'nullable|exists:opds,id'
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'opd_id' => $request->opd_id
        ]);

        $user->syncRoles([$request->role]);

        return response()->json(['message' => 'User berhasil diperbarui']);
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['message' => 'User dihapus']);
    }
}
