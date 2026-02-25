<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('metadata_records', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('data_spasial_id')
                ->constrained('data_spasials')
                ->cascadeOnDelete();

            $table->string('file_identifier')->nullable();
            $table->string('language')->default('ind');
            $table->string('hierarchy_level')->default('dataset');

            $table->string('metadata_standard_name')->default('KUGI');
            $table->string('metadata_standard_version')->default('1.0');

            $table->integer('version_number')->default(1);
            $table->boolean('is_current')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata_records');
    }
};