<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data_spasial', function (Blueprint $table) {
            $table->id();

            $table->string('nama_data');
            $table->string('kode_data')->unique();
            $table->text('deskripsi')->nullable();
            $table->enum('tipe_data', ['vektor','raster','analitis'])->default('vektor');
            $table->string('format')->nullable();
            $table->string('srs')->nullable();
            $table->json('atribut_spasial')->nullable();
            $table->json('bounding_box')->nullable();
            $table->string('source')->nullable();
            $table->string('source_identifier')->nullable();

            $table->string('geometry_type')->nullable();
            $table->integer('srid')->nullable();

            $table->string('geoserver_workspace')->nullable();
            $table->string('geoserver_store')->nullable();
            $table->string('geoserver_layer_name')->nullable();
            $table->string('coverage_store')->nullable();

            $table->string('raster_resolution')->nullable();
            $table->string('raster_bands')->nullable();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('walidata_id')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('kugi_taxonomy_id')->nullable()->constrained('kugi_taxonomies')->nullOnDelete();

            $table->tinyInteger('status_verifikasi')->default(0);
            $table->tinyInteger('status_validasi')->default(0);
            $table->tinyInteger('status_publish')->default(0);

            $table->string('access_level')->default('public');
            $table->string('license')->nullable();

            $table->json('provenance')->nullable();
            $table->json('quality')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_spasial');
    }
};
