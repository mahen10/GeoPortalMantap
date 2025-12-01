<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RBACFinalSeeder extends Seeder
{
    /**
     * Helper untuk membuat permissions CRUD standar
     */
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
        // Reset cache spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ======================================================
        // 1. PERMISSIONS MASTER (RAPIH & OTOMATIS)
        // ======================================================

        $permissionGroups = [

            // Backend global
            'backend' => [
                'access_backend'
            ],

            // RBAC manager
            'rbac' => array_merge(
                $this->crud('user'),
                $this->crud('role'),
                $this->crud('permission')
            ),

            // Publikasi
            'kategori_berita' => $this->crud('kategori_berita'),
            'berita'          => $this->crud('berita'),
            'jdih'            => $this->crud('jdih'),

            // Data Spasial CRUD
            'data_crud' => $this->crud('data'),
            'metadata_crud' => $this->crud('metadata'),

            // Workflow (non-CRUD)
            'workflow' => [
                'data.verify','metadata.verify',
                'data.validate','metadata.validate',
                'data.monitor','metadata.monitor',
            ],
        ];

        // Flatten permission array
        $allPermissions = collect($permissionGroups)->flatten()->unique()->values();

        // Create permissions
        foreach ($allPermissions as $p) {
            Permission::firstOrCreate([
                'name'       => $p,
                'guard_name' => 'web'
            ]);
        }

        // ======================================================
        // 2. ROLE DEFINITIONS (RAPIH & MUDAH DIATUR)
        // ======================================================

        $roles = [

            // FULL SYSTEM ACCESS
            'admin' => 'ALL',

            // Publisher / Website
            'editor' => array_merge(
                ['access_backend'],
                $permissionGroups['kategori_berita'],
                $permissionGroups['berita'],
                $permissionGroups['jdih']
            ),

            // GEO DATA
            'produsen-data' => array_merge(
                ['access_backend'],
                $permissionGroups['data_crud'],
                $permissionGroups['metadata_crud']
            ),

            'walidata-pendukung' => [
                'access_backend',
                'data.view','metadata.view',
                'data.verify','metadata.verify'
            ],

            'walidata' => [
                'access_backend',
                'data.view','metadata.view',
                'data.validate','metadata.validate'
            ],

            'pimpinan' => [
                'access_backend',
                'data.monitor','metadata.monitor'
            ],

            'pembina-data' => [
                'access_backend',
                'data.monitor','metadata.monitor'
            ],

            // Enterprise standard
            'operator' => [
                'access_backend',
                'data.view','data.edit',
                'metadata.view','metadata.edit',
                'kategori_berita.view',
                'berita.view',
                'jdih.view'
            ],

            'viewer' => [
                'access_backend',
                'data.view','metadata.view',
                'kategori_berita.view','berita.view','jdih.view'
            ],
        ];

        // Assign role-permissions
        foreach ($roles as $roleName => $permList) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            if ($permList === 'ALL') {
                $role->syncPermissions(Permission::all());
            } else {
                $role->syncPermissions($permList);
            }
        }

        // ======================================================
        // 3. DEFAULT USER (PRODUKSI)
        // ======================================================

        $defaultUsers = [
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

        foreach ($defaultUsers as $email => [$name, $role]) {
            User::firstOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make('password'),
            ])->assignRole($role);
        }
    }
}
