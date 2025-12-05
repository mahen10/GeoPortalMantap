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
        Schema::create('tile_properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();

            $table->enum('tile_type', ['raster','vector'])->default('raster');
            $table->integer('minzoom')->nullable();
            $table->integer('maxzoom')->nullable();
            $table->string('tile_format')->nullable(); // png, jpg, pbf
            $table->string('tile_scheme')->nullable(); // xyz / tms
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tile_properties');
    }
};
