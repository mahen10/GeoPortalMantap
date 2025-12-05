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
        Schema::create('geoserver_layers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();

            $table->string('workspace')->nullable();
            $table->string('datastore')->nullable();
            $table->string('store_type')->nullable(); // directory, shapefile, database, coverage
            $table->string('layer_name')->nullable();
            $table->string('service_type')->nullable(); // WMS/WFS/WCS/WMTS
            $table->string('geoserver_endpoint')->nullable();
            $table->json('publish_response')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('uuid');
            $table->index(['workspace','datastore','layer_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geoserver_layers');
    }
};
