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
        Schema::create('museums', function (Blueprint $table) {
            $table->string('museum_id', 20)->primary();
            $table->string('record_id', 20);

            // Classification
            $table->string('museum_type', 100)->nullable();
            $table->string('collection_theme')->nullable();

            // Collections and exhibitions
            $table->text('notable_collections')->nullable();
            $table->text('permanent_exhibitions')->nullable();
            $table->text('temporary_exhibitions')->nullable();

            // Management and contact
            $table->string('managing_organization')->nullable();
            $table->string('official_contact_number', 50)->nullable();
            $table->string('official_email')->nullable();
            $table->string('official_fb_url', 500)->nullable();

            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('record_id')
                  ->references('record_id')->on('records')
                  ->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('museums');
    }
};
