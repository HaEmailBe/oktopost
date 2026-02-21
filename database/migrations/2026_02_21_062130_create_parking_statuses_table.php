<?php

use App\Enums\ParkingSpotStatus;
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
        Schema::create('parking_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spot_id')->constrained('parking_spots')->onUpdate('cascade')->onDelete('cascade');
            $table->date('date')->comment('Parking date');
            $table->enum('slot_morning', array_column(ParkingSpotStatus::cases(), 'value'))->default(ParkingSpotStatus::Available->value)->comment('08:00 - 12:00');
            $table->enum('slot_afternoon', array_column(ParkingSpotStatus::cases(), 'value'))->default(ParkingSpotStatus::Available->value)->comment('12:00 - 16:00');
            $table->enum('slot_evening', array_column(ParkingSpotStatus::cases(), 'value'))->default(ParkingSpotStatus::Available->value)->comment('16:00 - 20:00');
            $table->boolean('is_active')->default(true)->comment('Whether this date is available for booking');;
            $table->timestamps();
            $table->unique(['spot_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_statuses');
    }
};
