<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ogc_services', function (Blueprint $table) {
            $table->id();

            // FIX foreign key ke tabel data_spasial
            $table->foreignId('data_spasial_id')
                ->nullable()
                ->constrained('data_spasial')
                ->nullOnDelete();

            $table->enum('service_type', [
                'WMS', 'WFS', 'WCS', 'WMTS', 'TMS', 'CSW'
            ]);

            $table->string('service_url');
            $table->string('layer_name')->nullable();
            $table->string('version')->nullable();

            $table->tinyInteger('status_verifikasi')->default(0);
            $table->tinyInteger('status_validasi')->default(0);
            $table->tinyInteger('status_publish')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ogc_services');
    }
};
