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
        Schema::create('tourist_attractions', function (Blueprint $table) {
            $table->string('attraction_id', 20)->primary();
            $table->string('record_id', 20);
            $table->text('attraction_description')->nullable();
            $table->string('geographic_scope', 100)->nullable();
            $table->string('adult_entrance_fee', 100)->nullable();
            $table->string('child_entrance_fee', 100)->nullable();
            $table->string('sc_pwd_entrance_fee', 100)->nullable();
            $table->string('monday_operating_hours', 100)->nullable();
            $table->string('tuesday_operating_hours', 100)->nullable();
            $table->string('wednesday_operating_hours', 100)->nullable();
            $table->string('thursday_operating_hours', 100)->nullable();
            $table->string('friday_operating_hours', 100)->nullable();
            $table->string('saturday_operating_hours', 100)->nullable();
            $table->string('sunday_operating_hours', 100)->nullable();
            $table->text('facilities')->nullable();
            $table->text('services')->nullable();
            $table->text('accessibility')->nullable();
            $table->string('best_season', 100)->nullable();
            $table->string('denr_protected_area', 150)->nullable();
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
        Schema::dropIfExists('tourist_attractions');
    }
};
