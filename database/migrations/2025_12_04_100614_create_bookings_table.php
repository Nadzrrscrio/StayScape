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
            $table->string('customer_name', 150);
            $table->string('room_number', 10);
            $table->enum('room_type', ['standard', 'deluxe', 'suite']);
            $table->integer('price');
            $table->text('additional_services')->nullable();
            $table->date('check_in');
            $table->date('check_out');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
