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
        Schema::create('food_establishments', function (Blueprint $table) {
            $table->string('food_establishment_id', 20)->primary();
            $table->string('record_id', 20);
            $table->string('food_establishment_name');
            $table->string('cuisine_type', 150)->nullable();
            $table->text('specialties')->nullable();
            $table->string('monday_operating_hours', 100)->nullable();
            $table->string('tuesday_operating_hours', 100)->nullable();
            $table->string('wednesday_operating_hours', 100)->nullable();
            $table->string('thursday_operating_hours', 100)->nullable();
            $table->string('friday_operating_hours', 100)->nullable();
            $table->string('saturday_operating_hours', 100)->nullable();
            $table->string('sunday_operating_hours', 100)->nullable();
            $table->string('service_mode', 150)->nullable();   // e.g. dine-in, take-out, delivery
            $table->string('date_established')->nullable();
            $table->string('owner', 100)->nullable();
            $table->boolean('has_dot_accreditation')->nullable();
            $table->string('dot_accreditation_num', 50)->nullable();
            $table->string('accreditation_validity', 100)->nullable();
            $table->string('official_contact_number', 50)->nullable();
            $table->string('official_landline_number', 50)->nullable();
            $table->string('official_email')->nullable();
            $table->string('official_fb_url', 500)->nullable();
            $table->string('official_website', 500)->nullable();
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
        Schema::dropIfExists('food_establishments');
    }
};
