<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up(): void
    {
        Schema::create('metadata', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();

            $table->longText('metadata_raw')->nullable(); // XML/JSON full metadata
            $table->string('metadata_format')->nullable(); // ISO19139, STAC, DCAT, etc.

            // core searchable (HAPUS REDUNDANSI)
            // $table->string('title')->nullable(); // Ambil dari data_spasials
            // $table->text('description')->nullable(); // Ambil dari data_spasials
            $table->string('publisher')->nullable();
            $table->json('tags')->nullable();

            // spatial & temporal (HAPUS REDUNDANSI)
            $table->string('spatial_representation')->nullable();
            $table->string('coordinate_system')->nullable();
            // $table->json('spatial_extent')->nullable(); // Ambil dari data_spasials (bbox)
            // $table->json('temporal_extent')->nullable(); // Ambil dari data_spasials

            // quality, lineage, constraints
            $table->json('data_quality')->nullable();
            $table->text('lineage')->nullable();
            $table->string('license')->nullable();
            $table->string('access_constraints')->nullable();

            $table->tinyInteger('version')->default(1);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('uuid');
            $table->index('publisher'); // Index baru untuk publisher/OPD
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata');
    }
};