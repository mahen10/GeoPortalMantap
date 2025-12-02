<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('katalog_data', function (Blueprint $table) {
            $table->id();

            // FK eksplisit ke metadata (hindari pluralization error)
            $table->foreignId('metadata_id')
                ->constrained('metadata')
                ->cascadeOnDelete();

            // FK eksplisit ke ogc_services
            $table->foreignId('ogc_service_id')
                ->nullable()
                ->constrained('ogc_services')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->string('publisher')->nullable();
            $table->json('tags')->nullable();

            // KUGI category
            $table->string('kugi_kategori')->nullable();
            $table->string('kugi_subkategori')->nullable();

            $table->boolean('is_searchable')->default(true);
            $table->tinyInteger('status_publish')->default(0);

            // Created by user
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalog_data');
    }
};
