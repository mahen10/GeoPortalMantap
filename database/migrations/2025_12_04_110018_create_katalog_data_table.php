<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('katalog_data', function (Blueprint $table) {
            $table->id();

            // PENYESUAIAN KRITIS: FK ke data_spasials sebagai kunci utama katalog
            $table->foreignId('data_spasial_id')
                ->constrained('data_spasials')
                ->cascadeOnDelete();
            
            // FK ke metadata
            $table->foreignId('metadata_id')
                ->constrained('metadata')
                ->cascadeOnDelete();

            // FK ke ogc_services
            $table->foreignId('ogc_service_id')
                ->nullable()
                ->constrained('ogc_services')
                ->nullOnDelete();

            // FK KUGI (DIHAPUS KARENA SUDAH ADA DI data_spasials)
            // $table->foreignId('kugi_tema_id')->nullable()->constrained('kugi_tema')->nullOnDelete();
            // $table->foreignId('kugi_subtema_id')->nullable()->constrained('kugi_subtema')->nullOnDelete();
            // $table->foreignId('kugi_unsur_id')->nullable()->constrained('kugi_unsur')->nullOnDelete();

            $table->string('kugi_kode')->nullable();
            $table->uuid('uuid')->unique();

            // Redundansi: Ambil dari data_spasials/metadata
            $table->string('title')->nullable(); 
            $table->text('description')->nullable();
            $table->string('publisher')->nullable();
            $table->json('tags')->nullable();

            // Metadata core
            $table->string('spatial_representation')->nullable();
            $table->string('coordinate_system')->nullable();
            $table->json('spatial_extent')->nullable();
            $table->json('temporal_extent')->nullable();

            // OGC Layer info
            $table->string('layer_name')->nullable();
            $table->string('workspace')->nullable();
            $table->string('store_name')->nullable();
            $table->string('service_type')->nullable();

            $table->boolean('is_searchable')->default(true);
            $table->tinyInteger('status_publish')->default(0);

            // Created by user
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalog_data');
    }
};