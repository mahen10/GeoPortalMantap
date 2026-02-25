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
      Schema::create('system_logs', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('user_id')->nullable();
    $table->unsignedBigInteger('opd_id')->nullable();

    $table->enum('event', [
        'login',
        'logout',
        'failed_login',
        'password_reset',
        'password_changed',
        'account_locked',
        'account_unlocked'
    ]);

    $table->ipAddress('ip_address')->nullable();
    $table->text('user_agent')->nullable();
    $table->text('notes')->nullable();

    $table->timestamp('created_at')->useCurrent();

    // Manual FK dengan nama jelas
    $table->foreign('user_id', 'system_logs_user_fk')
          ->references('id')
          ->on('users')
          ->nullOnDelete();

    $table->foreign('opd_id', 'system_logs_opd_fk')
          ->references('id')
          ->on('opds')
          ->nullOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_logs');
    }
};
