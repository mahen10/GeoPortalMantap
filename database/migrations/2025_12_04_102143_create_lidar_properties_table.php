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
        Schema::create('lidar_properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();

            $table->unsignedBigInteger('point_count')->nullable();
            $table->double('point_density')->nullable();
            $table->double('z_min')->nullable();
            $table->double('z_max')->nullable();
            $table->json('classification_stats')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lidar_properties');
    }
};
