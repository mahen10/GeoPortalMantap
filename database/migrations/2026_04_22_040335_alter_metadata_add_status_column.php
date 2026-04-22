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
        Schema::table('metadata', function (Blueprint $table) {
            if (!Schema::hasColumn('metadata', 'status')) {
                $table->string('status')->default('draft')->after('uuid');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('metadata', function (Blueprint $table) {
            if (Schema::hasColumn('metadata', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
