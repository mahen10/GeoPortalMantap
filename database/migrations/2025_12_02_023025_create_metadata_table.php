<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metadata', function (Blueprint $table) {
            $table->id();

            // FIX → referensi tabel 'data_spasial' secara eksplisit
            $table->foreignId('data_spasial_id')
                ->nullable()
                ->constrained('data_spasial')
                ->nullOnDelete();

            $table->string('title');
            $table->string('abstract')->nullable();
            $table->string('keywords')->nullable();

            $table->string('spatial_reference')->nullable(); // EPSG
            $table->string('resolution')->nullable();
            $table->string('update_frequency')->nullable();

            $table->string('provider')->nullable();       // penyedia
            $table->string('access_right')->nullable();   // publik / internal / restricted

            // KUGI taxonomy
            $table->foreignId('kugi_taxonomy_id')
                ->nullable()
                ->constrained('kugi_taxonomies')
                ->nullOnDelete();

            // status
            $table->tinyInteger('status_verifikasi')->default(0);
            $table->tinyInteger('status_validasi')->default(0);
            $table->tinyInteger('status_publish')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata');
    }
};
