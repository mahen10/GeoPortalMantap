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
        Schema::create('raster_properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();

            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->double('pixel_size_x')->nullable();
            $table->double('pixel_size_y')->nullable();
            $table->integer('num_bands')->nullable();
            $table->json('bands')->nullable();
            $table->string('raster_type')->nullable(); // imagery / dem / elevation
            $table->string('interleave')->nullable();
            $table->string('compression')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raster_properties');
    }
};
