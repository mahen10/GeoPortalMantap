<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Aturan kustom untuk memeriksa ekstensi file yang diizinkan (khusus untuk mengatasi masalah MIME GeoJSON)
    Validator::extend('check_spatial_ext', function ($attribute, $value, $parameters, $validator) {
        
        $extension = strtolower($value->getClientOriginalExtension());
        
        // Cek apakah ekstensi ada dalam daftar $parameters (semua ekstensi yang diizinkan)
        return in_array($extension, $parameters);

    }, 'The :attribute must have a valid spatial file extension.');
    }
}
