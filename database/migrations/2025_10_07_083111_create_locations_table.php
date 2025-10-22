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
        $table->id();
        $table->string('device_id'); // Sama dengan device_id di tabel devices
        $table->decimal('latitude', 10, 7);
        $table->decimal('longitude', 11, 7);
        $table->timestamp('tracked_at');
        $table->timestamps();

        $table->foreign('device_id')->references('device_id')->on('devices')->onDelete('cascade');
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