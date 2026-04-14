<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class DatabaseSeederLengkap extends Seeder
{
    public function run(): void
    {
        // 1. Bersihkan cache permission bawaan Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Daftar semua permission yang ada di routes/web.php kamu
        $permissions = [
            'data_spasial.view',
            'opd.view',
            'kategori_berita.view',
            'kategori_album_foto.view',
            'berita.view',
            'jdih.view',
            'user.view',
            'role.view',
            'permission.view',
            'metadata.view',
            'metadata.verify',
            'metadata.approve',
            'metadata.publish',
            'ogc.view',
            'katalog.view',
            'data.verify',
            'data.validate',
            'data.monitor',
        ];

        // 3. Masukkan permission ke database
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 4. Buat Role "Super Admin" dan berikan SEMUA permission
        $roleAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $roleAdmin->givePermissionTo(Permission::all());

        // 5. Buat Akun Dewa (Akun Kamu)
        $user = User::firstOrCreate(
            ['email' => 'admin@riau.go.id'], // Email untuk login
            [
                'name' => 'Mahen (Super Admin)',
                'password' => Hash::make('password123'), // Password untuk login
            ]
        );

        // 6. Pasangkan Role ke Akun Dewa
        $user->assignRole($roleAdmin);
    }
}