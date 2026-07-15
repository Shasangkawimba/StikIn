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
            $table->foreignId('ps_unit_id')->constrained('ps_units')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_whatsapp');
            $table->date('date');
            $table->time('start_time');
            $table->integer('duration_hours');
            $table->integer('total_price');
            $table->string('status');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
