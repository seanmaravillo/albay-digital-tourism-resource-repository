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
        Schema::create('intangible_cultural_heritages', function (Blueprint $table) {
            $table->string('practice_id', 20)->primary();
            $table->string('record_id', 20);

            // Classification
            $table->string('precup_heritage_type', 150)->nullable();
            $table->string('associated_community')->nullable();

            // Background
            $table->text('historical_origin')->nullable();
            $table->text('cultural_significance')->nullable();

            // How and when it is practiced
            $table->string('occasion_or_season')->nullable();
            $table->text('materials_or_instruments')->nullable();
            $table->text('transmission_method')->nullable();
            $table->string('practice_status', 100)->nullable();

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
        Schema::dropIfExists('intangible_cultural_heritages');
    }
};
