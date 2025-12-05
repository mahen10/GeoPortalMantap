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
        Schema::create('layer_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();
            $table->integer('views')->default(0);
            $table->integer('downloads')->default(0);
            $table->timestamp('last_viewed_at')->nullable();
            $table->timestamp('last_downloaded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layer_stats');
    }
};
