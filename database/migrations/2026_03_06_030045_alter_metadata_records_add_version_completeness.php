<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('metadata_records', function (Blueprint $table) {

            if (!Schema::hasColumn('metadata_records', 'completeness')) {
                $table->integer('completeness')->default(0)->after('is_current');
            }

        });
    }

    public function down(): void
    {
        Schema::table('metadata_records', function (Blueprint $table) {

            if (Schema::hasColumn('metadata_records', 'completeness')) {
                $table->dropColumn('completeness');
            }

        });
    }
};