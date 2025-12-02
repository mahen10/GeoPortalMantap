<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\KategoriBeritaController;
use App\Http\Controllers\Admin\JdihController;
use App\Http\Controllers\DataController;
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
        Route::middleware('permission:data.view')->group(function () {
            Route::resource('data', DataController::class);
        });

        Route::middleware('permission:metadata.view')->group(function () {
            Route::resource('metadata', MetadataController::class);
        });

        Route::middleware('permission:ogc.view')->group(function () {
            Route::resource('ogc', OgcController::class);
        });

        Route::middleware('permission:metadata.view')->group(function () {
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
