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
        Schema::create('corridors', function (Blueprint $table) {
            $table->id();
            $table->string('corridor_code');
            $table->string('driver_id');
            $table->foreign('driver_id')->references('driver_id')->on('drivers');
            $table->foreignId('bus_id')->constrained('buses')->onDelete('cascade');
            $table->date('duly_date');
            $table->time('start_time');
            $table->time('finish_time');
            $table->integer('duly_time_in_minute');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corridors');
    }
};
