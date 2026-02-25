<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('metadata_identifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('metadata_record_id')
                ->constrained('metadata_records')
                ->cascadeOnDelete();

            $table->string('title')->nullable();
            $table->text('abstract')->nullable();
            $table->text('purpose')->nullable();
            $table->string('topic_category')->nullable();
            $table->json('keywords')->nullable();

            $table->date('publication_date')->nullable();
            $table->date('revision_date')->nullable();

            $table->integer('scale')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata_identifications');
    }
};