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
        Schema::table('bookings', function (Blueprint $table) {
            // Create a virtual column that only has a value if the booking is active
            $table->string('active_status')->virtualAs("IF(status IN ('PENDING_PAYMENT', 'CONFIRMED'), 'ACTIVE', NULL)");
            
            // Add a unique index combining unit, date, time, and the active status
            // MySQL allows multiple NULLs in a unique index, so CANCELLED/COMPLETED bookings won't conflict.
            $table->unique(['ps_unit_id', 'date', 'start_time', 'active_status'], 'unique_active_slot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique('unique_active_slot');
            $table->dropColumn('active_status');
        });
    }
};
