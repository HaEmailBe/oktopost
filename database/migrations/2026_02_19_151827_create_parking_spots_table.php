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
        Schema::create('parking_spots', function (Blueprint $table) {
            $table->id();
            $table->smallInteger("spot_number");
            $table->smallInteger("floor_number")->default(0)->comment('0 for ground floor, 1 for first floor, etc.');
            $table->enum('type', ['regular', 'handicap'])->default('regular');
            $table->timestamps();
            $table->index(['spot_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_spots');
    }
};
