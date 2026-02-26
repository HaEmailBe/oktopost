<?php

use App\Enums\TimeSlot;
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
        Schema::create('booked_spots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spot_id')->constrained('parking_spots')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnUpdate()->cascadeOnDelete();
            $table->date('date')->comment('Parking date');
            $table->enum('time_slot', array_column(TimeSlot::cases(), 'value'))->comment('morning, afternoon, evening');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['spot_id', 'date', 'time_slot']);
            $table->index(['deleted_at', 'spot_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booked_spots');
    }
};
