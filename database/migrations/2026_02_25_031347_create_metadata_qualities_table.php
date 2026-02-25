<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('metadata_qualities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('metadata_record_id')
                ->constrained('metadata_records')
                ->cascadeOnDelete();

            $table->text('lineage')->nullable();
            $table->decimal('accuracy_horizontal',10,2)->nullable();
            $table->decimal('accuracy_vertical',10,2)->nullable();
            $table->text('completeness')->nullable();
            $table->text('logical_consistency')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata_qualities');
    }
};