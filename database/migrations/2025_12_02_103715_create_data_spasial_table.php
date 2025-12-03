<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_spasial', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('producer_id')->constrained('users')->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->string('geom_type')->nullable();
            $table->string('epsg')->nullable();
            $table->tinyInteger('status_verifikasi')->default(0);
            $table->tinyInteger('status_validasi')->default(0);
            $table->tinyInteger('status_publish')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('uuid');
            $table->index('status_verifikasi');
            $table->index('status_publish');
        });

        Schema::create('data_spasial_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->constrained('data_spasial')->cascadeOnDelete();
            $table->string('action');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->tinyInteger('previous_status_verifikasi')->nullable();
            $table->tinyInteger('new_status_verifikasi')->nullable();
            $table->tinyInteger('previous_status_validasi')->nullable();
            $table->tinyInteger('new_status_validasi')->nullable();
            $table->tinyInteger('previous_status_publish')->nullable();
            $table->tinyInteger('new_status_publish')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_spasial_history');
        Schema::dropIfExists('data_spasial');
    }
};
