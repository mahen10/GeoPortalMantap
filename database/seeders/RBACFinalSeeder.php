<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RBACFinalSeeder extends Seeder
{
    private function crud(string $module): array
    {
        return [
            "{$module}.view",
            "{$module}.create",
            "{$module}.edit",
            "{$module}.delete",
        ];
    }

    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ======================================================
        // PERMISSION GROUPS FINAL
        // ======================================================
        $permissionGroups = [

            'backend' => [ 'access_backend' ],

            'rbac' => array_merge(
                $this->crud('user'),
                $this->crud('role'),
                $this->crud('permission')
            ),

            'publikasi' => array_merge(
                $this->crud('kategori_berita'),
                $this->crud('berita'),
                $this->crud('jdih')
            ),

            'data' => array_merge(
                $this->crud('data'),
                $this->crud('metadata'),
                $this->crud('ogc'),
                $this->crud('katalog')
            ),

            'workflow' => [
                'data.verify','metadata.verify',
                'data.validate','metadata.validate',
                'data.monitor','metadata.monitor',
            ],
        ];

        $allPermissions = collect($permissionGroups)->flatten()->unique()->values();
        foreach ($allPermissions as $p) {
            Permission::firstOrCreate([
                'name' => $p,
                'guard_name' => 'web'
            ]);
        }

        // ======================================================
        // ROLE DEFINITIONS FINAL
        // ======================================================
        $roles = [
            'admin' => 'ALL',

            'editor' => array_merge(
                ['access_backend'],
                $this->crud('kategori_berita'),
                $this->crud('berita'),
                $this->crud('jdih')
            ),

            'produsen-data' => array_merge(
                ['access_backend'],
                $this->crud('data_spasial'),
                $this->crud('metadata'),
                $this->crud('ogc'),
                $this->crud('katalog')
            ),

            'walidata-pendukung' => [
                'access_backend',
                'data_spasial.view','metadata.view',
                'data_spasial.verify','metadata.verify'
            ],

            'walidata' => [
                'access_backend',
                'data_spasial.view','metadata.view',
                'data_spasial.validate','metadata.validate'
            ],

            'pimpinan' => [
                'access_backend',
                'data_spasial.monitor','metadata.monitor'
            ],

            'pembina-data' => [
                'access_backend',
                'data_spasial.monitor','metadata.monitor'
            ],

            'operator' => [
                'access_backend',
                'data_spasial.view','data_spasial.edit',
                'metadata.view','metadata.edit',
                'kategori_berita.view','berita.view','jdih.view'
            ],

            'viewer' => [
                'access_backend',
                'data_spasial.view','metadata.view',
                'kategori_berita.view','berita.view','jdih.view'
            ],
        ];

        foreach ($roles as $roleName => $permList) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            ($permList === 'ALL')
                ? $role->syncPermissions(Permission::all())
                : $role->syncPermissions($permList);
        }

        // DEFAULT USERS
        $users = [
            'admin@app.com'     => ['Admin', 'admin'],
            'editor@app.com'    => ['Editor', 'editor'],
            'produsen@app.com'  => ['Produsen Data', 'produsen-data'],
            'pendukung@app.com' => ['Walidata Pendukung', 'walidata-pendukung'],
            'walidata@app.com'  => ['Walidata', 'walidata'],
            'pimpinan@app.com'  => ['Pimpinan Instansi', 'pimpinan'],
            'pembina@app.com'   => ['Pembina Data', 'pembina-data'],
            'operator@app.com'  => ['Operator', 'operator'],
            'viewer@app.com'    => ['Viewer', 'viewer'],
        ];

        foreach ($users as $email => [$name, $role]) {
            User::firstOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make('password'),
            ])->assignRole($role);
        }
    }
}
