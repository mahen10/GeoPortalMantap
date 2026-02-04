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
        Schema::create('styles', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('data_spasial_id')->nullable()->constrained('data_spasials')->nullOnDelete();

            $table->string('name');
            $table->enum('format', ['sld','mapbox','qml','qlr','other'])->default('sld');
            $table->longText('definition')->nullable();
            $table->boolean('pushed_to_geoserver')->default(false);
            $table->json('push_response')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('uuid');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('styles');
    }
};
