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
        Schema::create('pasalubong_centers', function (Blueprint $table) {
            $table->string('pasalubong_center_id', 20)->primary();
            $table->string('record_id', 20);
            $table->string('business_name');
            $table->string('trade_name_brand')->nullable();
            $table->string('establishment_type', 100)->nullable();
            $table->string('food_or_non_food', 50)->nullable();
            $table->string('home_based_or_commercial', 50)->nullable();
            $table->string('operating_status', 50)->nullable();
            $table->unsignedSmallInteger('year_established')->nullable();
            $table->string('owner_manager_name')->nullable();
            $table->string('monday_operating_hours', 100)->nullable();
            $table->string('tuesday_operating_hours', 100)->nullable();
            $table->string('wednesday_operating_hours', 100)->nullable();
            $table->string('thursday_operating_hours', 100)->nullable();
            $table->string('friday_operating_hours', 100)->nullable();
            $table->string('saturday_operating_hours', 100)->nullable();
            $table->string('sunday_operating_hours', 100)->nullable();
            $table->text('days_closed_holidays')->nullable();
            $table->text('seasonal_changes_in_hours')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('official_contact_number', 50)->nullable();
            $table->string('official_landline_number', 50)->nullable();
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
        Schema::dropIfExists('pasalubong_centers');
    }
};
