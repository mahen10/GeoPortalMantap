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
        Schema::create('spatial_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();

            $table->string('filename');
            $table->string('extension')->nullable();
            $table->enum('file_role', ['main','sidecar','index','band','thumbnail','overview','aux','other'])->default('main');
            $table->string('path');
            $table->unsignedBigInteger('size')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('checksum')->nullable();
            $table->json('properties')->nullable();

            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['filename','extension']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spatial_files');
    }
};
