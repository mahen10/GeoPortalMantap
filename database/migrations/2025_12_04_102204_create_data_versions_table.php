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
        Schema::create('data_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->constrained('data_spasials')->cascadeOnDelete();
            $table->string('version_tag')->nullable();
            $table->text('change_log')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_versions');
    }
};
