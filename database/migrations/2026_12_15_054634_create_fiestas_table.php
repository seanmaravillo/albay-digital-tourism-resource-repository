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
        Schema::create('fiestas', function (Blueprint $table) {
            $table->string('fiesta_id', 20)->primary();
            $table->string('record_id', 20);

            $table->string('geographic_scope', 100)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('recurrence_rule', 255)->nullable();
            $table->unsignedSmallInteger('year_started')->nullable();
            $table->string('patron_saint_or_theme')->nullable();
            $table->text('distinctive_traditions')->nullable();
            $table->text('cultural_significance')->nullable();
            $table->text('historical_significance')->nullable();
            $table->string('chapel_or_parish')->nullable();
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
        Schema::dropIfExists('fiestas');
    }
};
