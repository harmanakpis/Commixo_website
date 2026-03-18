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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
        $table->string('phone');
        $table->text('address');

        $table->unsignedBigInteger('provider_id');

        $table->dateTime('booking_date');

        $table->enum('status', [
            'pending',
            'accepted',
            'completed',
            'cancelled'
        ])->default('pending');

        $table->timestamps();

        $table->foreign('provider_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
