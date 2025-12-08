<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\KategoriBeritaController;
use App\Http\Controllers\Admin\JdihController;
use App\Http\Controllers\Backend\DataSpasialController;

use App\Http\Controllers\MetadataController;
use App\Http\Controllers\OgcController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\MonitoringController;

// =====================================
// AUTH
// =====================================
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

// =====================================
// FRONTEND
// =====================================
Route::get('/', fn() => view('frontend.home'))->name('home');
Route::get('/about', fn() => view('frontend.about'))->name('about');

// =====================================
// BACKEND
// =====================================
Route::middleware(['auth', 'backend'])
    ->prefix('backend')
    ->name('backend.')
    ->group(function () {

        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('dashboard', fn() => view('backend.dashboard.index'))->name('dashboard');

        // ============================
        // ADMIN - RBAC
        // ============================

        // User management (admin only)
        Route::middleware('permission:user.view')->group(function () {
            Route::get('users/datatable', [UserController::class, 'datatable'])->name('users.datatable');
            Route::resource('users', UserController::class)->except(['create','edit']);
        });

        // Role management (admin only)
        Route::middleware('permission:role.view')->group(function () {
            Route::get('roles/datatable', [RoleController::class, 'datatable'])->name('roles.datatable');
            Route::resource('roles', RoleController::class)->except(['create','edit']);
        });

        // Permission management (admin only)
        Route::middleware('permission:permission.view')->group(function () {
            Route::get('permissions/datatable', [PermissionController::class, 'datatable'])->name('permissions.datatable');
            Route::resource('permissions', PermissionController::class)->except(['create','edit']);
        });



// =====================================
        // MANAJEMEN DATA SPASIAL (INGESTION & WORKFLOW)
        // =====================================
        Route::middleware('permission:data_spasial.view')->group(function () {
            // Khusus: Datatable (Read)
            Route::get('data_spasial/datatable', [DataSpasialController::class, 'datatable'])->name('data_spasial.datatable');

            // Khusus: Upload File (Create)
            Route::post('data_spasial/upload-file', [DataSpasialController::class, 'uploadFile'])->name('data_spasial.upload_file');
            
            // Resource standar (Index, Show, Store, Update, Destroy)
            Route::resource('data_spasial', DataSpasialController::class);
        
        
           Route::get('data_spasial/{data_spasial}', [DataSpasialController::class, 'show'])->name('data_spasial.show');
            
            // Route Khusus: Menghasilkan GeoJSON untuk Preview Peta OpenLayers
            Route::get('data_spasial/{data_spasial}/preview', [DataSpasialController::class, 'getLayerPreview'])->name('data_spasial.preview');

            // Resource standar (Index, Store, Update, Destroy)
            Route::resource('data_spasial', DataSpasialController::class)->except(['show']); // Kecualikan show karena sudah didefinisikan di atas
        });


        // ============================
        // Kategori Berita (editor/admin)
        // ============================

      

        Route::middleware('permission:kategori_berita.view')->group(function () {
            Route::get('kategori_berita/datatable', [KategoriBeritaController::class, 'datatable'])->name('kategori_berita.datatable');
            Route::resource('kategori_berita', KategoriBeritaController::class)->except(['create','edit']);
        });

        // Berita (editor/admin)
        Route::middleware('permission:berita.view')->group(function () {
            Route::get('berita/datatable', [BeritaController::class, 'datatable'])->name('berita.datatable');
            Route::resource('berita', BeritaController::class)->except(['create','edit']);
        });

        // JDIH (editor/admin)
        Route::middleware('permission:jdih.view')->group(function () {
            Route::get('jdih/datatable', [JdihController::class, 'datatable'])->name('jdih.datatable');
            Route::resource('jdih', JdihController::class)->except(['create','edit']);
        });

        // ============================
        // Data CRUD (produsen/walidata/operator/viewer)
        // ============================
        // ============================
        // DATA SPASIAL
        // ============================
      
                // INDEX
        Route::get('data', [DataController::class, 'index'])->name('data.index');

          // DATATABLE
        Route::get('data/datatable',[DataController::class,'datatable'])->name('data.datatable');

        // PREVIEW
        Route::get('data/{id}/preview',[DataController::class,'preview'])->name('data.preview');
        Route::get('data/{id}/ajax-preview',[DataController::class,'ajaxPreview'])->name('data.ajaxPreview');

        // STORE
        Route::post('data/store',[DataController::class,'store'])->name('data.store');

        // UPLOAD PREVIEW
        Route::post('data/ajax-upload-preview',[DataController::class,'ajaxUploadPreview'])
            ->name('data.ajaxUploadPreview');

        // UPDATE
        Route::post('data/update/{id}',[DataController::class,'update'])->name('data.update');

        // DELETE
        Route::delete('data/delete/{id}',[DataController::class,'destroy'])->name('data.destroy');
     

           // ============================
        // METADATA MODULE (Produsen, Walidata, Admin)
        // ============================
          Route::middleware('permission:metadata.view')->group(function () {

            // Datatable AJAX
            Route::get('metadata/datatable', [MetadataController::class, 'datatable'])
                ->name('metadata.datatable');

            // History log
            Route::get('metadata/{metadata}/history', [MetadataController::class, 'history'])
                ->name('metadata.history');

            // Workflow actions
            Route::post('metadata/{metadata}/verify', [MetadataController::class, 'verify'])
                ->name('metadata.verify')
                ->middleware('permission:metadata.verify');

            Route::post('metadata/{metadata}/approve', [MetadataController::class, 'approve'])
                ->name('metadata.approve')
                ->middleware('permission:metadata.approve');

            Route::post('metadata/{metadata}/publish', [MetadataController::class, 'publish'])
                ->name('metadata.publish')
                ->middleware('permission:metadata.publish');

            // Resource CRUD
            Route::resource('metadata', MetadataController::class)->except(['create','edit']);
        });


        Route::middleware('permission:ogc.view')->group(function () {
            Route::resource('ogc', OgcController::class);
        });

        Route::middleware('permission:katalog.view')->group(function () {
            Route::resource('katalog', KatalogController::class);
        });



        // Workflow: Verifikasi
        Route::middleware('permission:data.verify')->group(function () {
            Route::get('verify', fn() => 'Verifikasi')->name('verify.index');
        });

        // Workflow: Validasi
        Route::middleware('permission:data.validate')->group(function () {
            Route::get('validate', fn() => 'Validasi')->name('validate.index');
        });

        // Monitoring
        Route::middleware('permission:data.monitor')->group(function () {
            Route::get('monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
        });

    });
