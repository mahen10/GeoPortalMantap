<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ogc_services_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ogc_service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->string('aksi')->nullable();
            $table->tinyInteger('status_publish')->nullable();

            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('ogc_services_histories');
    }
};
