<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1️⃣ Tambah opd_id ke users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('opd_id')
                ->nullable()
                ->after('id')
                ->constrained('opds')
                ->nullOnDelete();
        });

        // 2️⃣ Tambah opd_id ke data_spasials (PEMILIK DATA)
        Schema::table('data_spasials', function (Blueprint $table) {
            $table->foreignId('opd_id')
                ->nullable()
                ->after('uuid')
                ->constrained('opds')
                ->nullOnDelete()
                ->index();
        });

        // 3️⃣ Tambah opd_id ke data_usage_logs (OPD pengakses)
        Schema::table('data_usage_logs', function (Blueprint $table) {
            $table->foreignId('opd_id')
                ->nullable()
                ->after('user_id')
                ->constrained('opds')
                ->nullOnDelete()
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('data_usage_logs', function (Blueprint $table) {
            $table->dropForeign(['opd_id']);
            $table->dropColumn('opd_id');
        });

        Schema::table('data_spasials', function (Blueprint $table) {
            $table->dropForeign(['opd_id']);
            $table->dropColumn('opd_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['opd_id']);
            $table->dropColumn('opd_id');
        });
    }
};

