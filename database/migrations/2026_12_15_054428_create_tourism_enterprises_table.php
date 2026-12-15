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
        Schema::create('tourism_enterprises', function (Blueprint $table) {
            $table->string('tourism_enterprise_id', 20)->primary();
            $table->string('record_id', 20);
            $table->string('business_enterprise_name');
            $table->string('trade_name_brand')->nullable();
            $table->string('enterprise_sector', 100)->nullable();
            $table->string('subtype_category', 100)->nullable();
            $table->string('ownership_type', 100)->nullable();
            $table->string('operating_status', 50)->nullable();
            $table->unsignedSmallInteger('year_established')->nullable();
            $table->string('owner_manager_name')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('official_email')->nullable();
            $table->string('official_contact_number', 50)->nullable();
            $table->string('official_landline_number', 50)->nullable();
            $table->string('website', 500)->nullable();
            $table->string('facebook_page_url', 500)->nullable();
            $table->string('monday_operating_hours', 100)->nullable();
            $table->string('tuesday_operating_hours', 100)->nullable();
            $table->string('wednesday_operating_hours', 100)->nullable();
            $table->string('thursday_operating_hours', 100)->nullable();
            $table->string('friday_operating_hours', 100)->nullable();
            $table->string('saturday_operating_hours', 100)->nullable();
            $table->string('sunday_operating_hours', 100)->nullable();
            $table->boolean('by_appointment_on_call_only')->nullable();
            $table->text('days_closed_holidays')->nullable();
            $table->text('seasonal_changes_in_hours')->nullable();
            $table->string('accreditation_status', 100)->nullable();
            $table->string('accrediting_listing_body')->nullable();
            $table->string('accreditation_certificate_number', 100)->nullable();
            $table->string('classification_star_rating', 50)->nullable();
            $table->date('date_issued')->nullable();
            $table->string('valid_until', 100)->nullable();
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
        Schema::dropIfExists('tourism_enterprises');
    }
};
