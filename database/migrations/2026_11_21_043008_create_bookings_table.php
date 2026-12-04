<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Informasi Tour Guide
            $table->foreignId('tour_guide_id')
                ->constrained('tour_guides')
                ->cascadeOnDelete();

            // Informasi pelanggan
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');

            // Informasi perjalanan
            $table->date('booking_date');
            $table->unsignedInteger('number_of_people');
            $table->text('notes')->nullable();

            // Informasi pemesanan
            $table->decimal('total_price', 12, 2);
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
