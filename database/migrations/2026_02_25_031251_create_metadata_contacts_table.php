<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('metadata_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('metadata_record_id')
                ->constrained('metadata_records')
                ->cascadeOnDelete();

            $table->string('organization')->nullable();
            $table->string('individual_name')->nullable();
            $table->string('position_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('role')->nullable(); // pointOfContact, distributor

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata_contacts');
    }
};