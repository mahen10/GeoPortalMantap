<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('metadata_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('metadata_record_id')
                ->constrained('metadata_records')
                ->cascadeOnDelete();

            $table->string('distribution_format')->nullable();
            $table->string('transfer_options')->nullable();
            $table->string('license')->nullable();
            $table->string('access_constraints')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata_distributions');
    }
};