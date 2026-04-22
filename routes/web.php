<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\KategoriBeritaController;
use App\Http\Controllers\Admin\KategoriAlbumFotoController;
use App\Http\Controllers\Admin\JdihController;
use App\Http\Controllers\Admin\OpdController;
use App\Http\Controllers\Backend\DataSpasialController;
use App\Http\Controllers\Frontend\BeritaFrontendController;
use App\Http\Controllers\Admin\AlbumFotoController;
use App\Http\Controllers\MetadataController;
use App\Http\Controllers\OgcController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\Frontend\JdihFrontendController;
use App\Http\Controllers\Frontend\KatalogFrontendController;

// =====================================
// AUTH
// =====================================

    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);

    Route::get('/paksa-logout', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
});

// =====================================
// FRONTEND
// =====================================
Route::get('/', fn() => view('frontend.home'))->name('home');
Route::get('/about', fn() => view('frontend.about'))->name('about');


Route::get('/berita', [BeritaFrontendController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaFrontendController::class, 'show'])->name('berita.show');

Route::get('/jdih', [JdihFrontendController::class, 'index'])->name('jdih.index');

Route::get('/katalog', [KatalogFrontendController::class, 'index'])->name('katalog.index');
Route::get('/katalog/datatable', [KatalogFrontendController::class, 'datatable'])->name('katalog.datatable');
Route::get('/katalog/view/{uuid}', [KatalogFrontendController::class, 'show'])->name('katalog.show');

Route::get('/metadata', [App\Http\Controllers\Frontend\MetadataFrontendController::class, 'index'])->name('frontend.metadata.index');
Route::get('/metadata/datatable', [App\Http\Controllers\Frontend\MetadataFrontendController::class, 'datatable'])->name('frontend.metadata.datatable');
Route::get('/metadata/view/{uuid}', [App\Http\Controllers\Frontend\MetadataFrontendController::class, 'show'])->name('frontend.metadata.show');


// ===============================
// WMS PROXY (bypass CORS ke GeoServer)
// ===============================
Route::get('/wms-proxy', function (\Illuminate\Http\Request $request) {
    $geoserverUrl = rtrim(config('services.geoserver.url', 'http://localhost:8080/geoserver'), '/');
    $queryString  = http_build_query($request->except('_token'));
    $url          = $geoserverUrl . '/wms?' . $queryString;

    $response = \Illuminate\Support\Facades\Http::timeout(15)->get($url);

    return response($response->body(), $response->status())
        ->header('Content-Type', $response->header('Content-Type') ?? 'image/png')
        ->header('Access-Control-Allow-Origin', '*');
})->name('wms.proxy');

// WFS Proxy (bypass CORS untuk OpenLayers preview di admin)
Route::get('/wfs-proxy', function (\Illuminate\Http\Request $request) {
    $geoserverUrl = rtrim(config('services.geoserver.url', 'http://localhost:8080/geoserver'), '/');
    $workspace    = $request->input('workspace', config('services.geoserver.workspace', 'cite'));
    $queryString  = http_build_query($request->except(['_token', 'workspace']));
    $url          = $geoserverUrl . '/' . $workspace . '/wfs?' . $queryString;

    $response = \Illuminate\Support\Facades\Http::timeout(30)->get($url);

    return response($response->body(), $response->status())
        ->header('Content-Type', $response->header('Content-Type') ?? 'application/json')
        ->header('Access-Control-Allow-Origin', '*');
})->name('wfs.proxy');
// ===============================
// METADATA PUBLIC (NODE JIGN)
// ===============================
use App\Http\Controllers\MetadataExportController;

Route::get('/metadata/{uuid}/xml',
    [MetadataExportController::class, 'xml']
)->name('metadata.export.xml');


// =====================================
// BACKEND
// =====================================
Route::middleware(['auth',])
    ->prefix('backend')
    ->name('backend.')
    ->group(function () {

        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('dashboard', fn() => view('backend.dashboard.index'))->name('dashboard');


                // =====================================
        // METADATA MANAGEMENT (BACKEND)
        // =====================================
        Route::middleware('permission:data_spasial.view')->group(function () {

            Route::get('data_spasial/{uuid}/metadata',
                [MetadataController::class, 'edit']
            )->name('metadata.edit');

            Route::match(['POST','PUT'], 'data_spasial/{uuid}/metadata',
                [MetadataController::class, 'update']
            )->name('metadata.update');

            // riwayat metadata (VERSIONS)
            Route::get('data_spasial/{uuid}/metadata/history',
                [MetadataController::class, 'history']
            )->name('metadata.history');

            // AJAX preview untuk modal metadata (auto-fill)
            Route::get('data_spasial/{uuid}/metadata-preview',
                [MetadataController::class, 'preview']
            )->name('metadata.preview');

        });

        Route::middleware('permission:data_spasial.view')->group(function () {
        Route::get('data_spasial/datatable', [DataSpasialController::class, 'datatable'])->name('data_spasial.datatable');
        Route::delete('data_spasial/{uuid}', [DataSpasialController::class, 'destroy'])->name('data_spasial.destroy');
        Route::resource('data_spasial', DataSpasialController::class)->except(['create','edit','show','update','destroy']);
        });

        Route::middleware('permission:opd.view')->group(function () {
        Route::get('opd/datatable', [OpdController::class, 'datatable'])->name('opd.datatable');
        Route::resource('opd', OpdController::class)->except(['create','edit']);
        });

          Route::middleware('permission:kategori_berita.view')->group(function () {
            Route::get('kategori_berita/datatable', [KategoriBeritaController::class, 'datatable'])->name('kategori_berita.datatable');
            Route::resource('kategori_berita', KategoriBeritaController::class)->except(['create','edit']);
        });

        Route::middleware('permission:kategori_album_foto.view')->group(function () {
        Route::get('kategori_album_foto/datatable', [KategoriAlbumFotoController::class, 'datatable'])->name('kategori_album_foto.datatable');
        Route::resource('kategori_album_foto', KategoriAlbumFotoController::class)->except(['create','edit']);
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
        // MANAJEMEN DATA SPASIAL (SDI WORKFLOW)
        // =====================================
        Route::prefix('backend/spasial')->name('backend.spasial.')->group(function () {
    Route::get('/', [DataSpasialController::class, 'index'])->name('index');
    Route::get('/create', [DataSpasialController::class, 'create'])->name('create');
    Route::post('/store', [DataSpasialController::class, 'store'])->name('store');
    Route::get('/preview/{id}', [DataSpasialController::class, 'preview'])->name('preview');
});

                // ============================
        // Kategori Berita (editor/admin)
        // ============================

      
//======================
// foto
// =====================
        Route::middleware('permission:kategori_album_foto.view')->group(function () {
            Route::get('kategori_album_foto/datatable', [KategoriAlbumFotoController::class, 'datatable'])->name('kategori_album_foto.datatable');
            Route::resource('kategori_album_foto', KategoriAlbumFotoController::class)->except(['create','edit']);
        });

        // ---> TAMBAHKAN INI UNTUK GALERI FOTO <---
        Route::middleware('permission:kategori_album_foto.view')->group(function () {
            Route::get('album_foto/datatable', [AlbumFotoController::class, 'datatable'])->name('album_foto.datatable');
            Route::resource('album_foto', AlbumFotoController::class)->only(['index', 'store', 'destroy']);
        }); 
      

       
                // INDEX
       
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
            Route::get('katalog/datatable', [KatalogController::class, 'datatable'])->name('katalog.datatable');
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

