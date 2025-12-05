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
        Schema::create('geoserver_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spasial_id')->nullable()->constrained('data_spasials')->nullOnDelete();
            $table->string('operation')->nullable();
            $table->string('endpoint')->nullable();
            $table->text('request_payload')->nullable();
            $table->text('response_payload')->nullable();
            $table->integer('http_status')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('geoserver_logs');
    }
};
