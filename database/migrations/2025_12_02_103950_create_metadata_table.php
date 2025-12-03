<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metadata', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('data_spasial_id')->constrained('data_spasial')->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('publisher')->nullable();
            $table->json('tags')->nullable();
            $table->string('spatial_representation')->nullable();
            $table->string('coordinate_system')->nullable();
            $table->json('spatial_extent')->nullable();
            $table->json('temporal_extent')->nullable();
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
        Schema::dropIfExists('metadata');
    }
};
