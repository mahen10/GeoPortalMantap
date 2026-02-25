<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('opds', function (Blueprint $table) {
            $table->id();

            $table->foreignId('province_id')
                  ->constrained('provinces')
                  ->cascadeOnDelete();

            $table->string('nama_opd');
            $table->boolean('is_active')->default(true);

            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('opds')
                  ->nullOnDelete();

            $table->date('effective_start')->nullable();
            $table->date('effective_end')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opds');
    }
};

