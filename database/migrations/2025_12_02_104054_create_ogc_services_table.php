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
            $table->uuid('uuid')->unique();
            $table->string('service_type'); // WMS/WFS/WMTS
            $table->string('workspace')->nullable();
            $table->string('store_name')->nullable();
            $table->string('layer_name')->nullable();
            $table->string('endpoint_url')->nullable();
            $table->tinyInteger('version')->default(1);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('uuid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ogc_services');
    }
};
