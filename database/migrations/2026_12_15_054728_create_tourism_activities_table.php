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
        Schema::create('tourism_activities', function (Blueprint $table) {
            $table->string('tourism_activity_id', 20)->primary();
            $table->string('record_id', 20);
            $table->string('activity_name');
            $table->string('local_alternate_name')->nullable();
            $table->text('activity_description')->nullable();
            $table->string('primary_category', 100)->nullable();
            $table->string('secondary_tags')->nullable();
            $table->string('duration', 100)->nullable();
            $table->string('difficulty', 50)->nullable();
            $table->text('day_and_hours')->nullable();
            $table->text('seasonality_event_dates')->nullable();
            $table->text('fees_type amount_PHP-customer_type')->nullable();
            $table->string('operator_organization')->nullable();
            $table->string('organization_type', 100)->nullable();
            $table->text('cbt_community_role')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('booking_channel')->nullable();
            $table->text('safety_info_found_online')->nullable();
            $table->text('hazard_advisory_noted')->nullable();
            $table->decimal('rating', 3, 2)->nullable();
            $table->unsignedInteger('number_of_reviews')->nullable();
            $table->string('operating_status', 50)->nullable();
            $table->string('official_email')->nullable();
            $table->string('official_contact_number', 50)->nullable();
            $table->string('official_landline_number', 50)->nullable();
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
        Schema::dropIfExists('tourism_activities');
    }
};
