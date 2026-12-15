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
        Schema::create('locations', function (Blueprint $table) {
            $table->string('location_id', 20)->primary();
            $table->string('record_id', 20);
            $table->string('municipality_city')->nullable();
            $table->text('municipalities_cities_addtl')->nullable();
            $table->text('full_address')->nullable();
            $table->decimal('latitude', 9, 6)->nullable();    // -90 to 90
            $table->decimal('longitude', 9, 6)->nullable();   // -180 to 180

            $table->timestamps();

            $table->foreign('record_id')
                  ->references('record_id')->on('records')
                  ->cascadeOnDelete()->cascadeOnUpdate();

            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
