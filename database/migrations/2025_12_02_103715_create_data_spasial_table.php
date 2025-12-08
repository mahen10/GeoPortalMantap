<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | TABLE: data_spasials
        |--------------------------------------------------------------------------
        */
        Schema::create('data_spasials', function (Blueprint $table) {
            $table->id();

            // Identitas dasar
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->text('description')->nullable();

            // Relasi ke user (pengunggah / produsen)
            $table->foreignId('producer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Jenis data spasial
            $table->enum('type', [
                'vector','raster','tile','service','stac','lidar','satellite','other'
            ])->default('vector');

            $table->string('spatial_format')->nullable();

            // File / storage info
            $table->string('storage_path')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            // Informasi geospasial
            $table->string('geom_type')->nullable();
            $table->string('srs')->nullable();
            $table->json('bbox')->nullable();

            // PENYESUAIAN KRITIS: Menambahkan FK KUGI
            $table->foreignId('kugi_tema_id')
                ->nullable()
                ->constrained('kugi_tema')
                ->nullOnDelete();
            $table->foreignId('kugi_subtema_id')
                ->nullable()
                ->constrained('kugi_subtema')
                ->nullOnDelete();
            $table->foreignId('kugi_unsur_id')
                ->nullable()
                ->constrained('kugi_unsur')
                ->nullOnDelete();
            // END PENYESUAIAN KRITIS

            // Status workflow
            $table->boolean('is_published')->default(false);
            $table->tinyInteger('status_verifikasi')->default(0);
            $table->tinyInteger('status_validasi')->default(0);
            $table->tinyInteger('status_publish')->default(0);

            // Relasi sumber / turunan
            $table->uuid('source_uuid')->nullable()->index();

            // Temporal extent (time range)
            $table->json('temporal_extent')->nullable();

            // Integrasi ke GeoServer
            $table->string('workspace')->nullable();
            $table->string('datastore')->nullable();
            $table->string('layer_name')->nullable();

            // Created & Updated by
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Metadata publikasi
            $table->timestamp('published_at')->nullable();

            // Default timestamp + soft delete
            $table->timestamps();
            $table->softDeletes();

            // Index tambahan
            $table->index(['type', 'spatial_format']);
        });

        /*
        |--------------------------------------------------------------------------
        | TABLE: data_spasial_history
        |--------------------------------------------------------------------------
        */
        Schema::create('data_spasial_history', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel utama (data_spasials)
            $table->foreignId('data_spasial_id')
                ->constrained('data_spasials')
                ->cascadeOnDelete();

            // Aksi & user yang melakukan
            $table->string('action');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Riwayat perubahan status
            $table->tinyInteger('previous_status_verifikasi')->nullable();
            $table->tinyInteger('new_status_verifikasi')->nullable();

            $table->tinyInteger('previous_status_validasi')->nullable();
            $table->tinyInteger('new_status_validasi')->nullable();

            $table->tinyInteger('previous_status_publish')->nullable();
            $table->tinyInteger('new_status_publish')->nullable();

            // Catatan
            $table->text('note')->nullable();

            // Timestamp otomatis
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_spasial_history');
        Schema::dropIfExists('data_spasials');
    }
};