<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('data_spasials', function (Blueprint $table) {
            $table->text('publish_error')->nullable()->after('is_published');
            $table->tinyInteger('publish_attempt')->default(0)->after('publish_error');
        });
    }

    public function down(): void
    {
        Schema::table('data_spasials', function (Blueprint $table) {
            $table->dropColumn(['publish_error', 'publish_attempt']);
        });
    }
};
