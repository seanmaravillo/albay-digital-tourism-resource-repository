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
        Schema::create('cultural_sites', function (Blueprint $table) {
            $table->string('heritage_site_id', 20)->primary();
            $table->string('record_id', 20);
            $table->string('precup_heritage_type', 150)->nullable();
            $table->string('construction_period', 100)->nullable();
            $table->string('architectural_style', 150)->nullable();
            $table->text('associated_persons_or_events')->nullable();
            $table->text('conservation_history')->nullable();
            $table->string('ownership', 150)->nullable();
            $table->string('managing_organization')->nullable();
            $table->string('physical_condition', 100)->nullable();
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
        Schema::dropIfExists('cultural_sites');
    }
};
