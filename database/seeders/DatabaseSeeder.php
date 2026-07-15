<?php

namespace Database\Seeders;

use App\Models\PsUnit;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\User;
use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin StikIn',
            'email' => 'admin@stikin.com',
            'password' => bcrypt('password'),
        ]);

        // Settings
        Setting::create(['key' => 'payment_info', 'value' => 'BCA 123456789 a.n. StikIn']);
        Setting::create(['key' => 'whatsapp_admin_number', 'value' => '08123456789']);

        // PS Units
        $ps4 = PsUnit::create([
            'name' => 'PS4 Slim - Unit 1',
            'type' => 'PS4',
            'price_per_hour' => 15000,
            'is_active' => true,
        ]);

        $ps5 = PsUnit::create([
            'name' => 'PS5 - Unit 2',
            'type' => 'PS5',
            'price_per_hour' => 25000,
            'is_active' => true,
        ]);

        $ps4Inactive = PsUnit::create([
            'name' => 'PS4 Fat - Unit 3 (Rusak)',
            'type' => 'PS4',
            'price_per_hour' => 10000,
            'is_active' => false,
        ]);

        // Dummy Bookings for today
        $today = Carbon::today()->format('Y-m-d');
        
        Booking::create([
            'ps_unit_id' => $ps5->id,
            'customer_name' => 'Budi',
            'customer_whatsapp' => '08111111111',
            'date' => $today,
            'start_time' => '13:00:00',
            'duration_hours' => 2,
            'total_price' => 50000,
            'status' => BookingStatus::CONFIRMED,
        ]);

        Booking::create([
            'ps_unit_id' => $ps4->id,
            'customer_name' => 'Andi',
            'customer_whatsapp' => '08222222222',
            'date' => $today,
            'start_time' => '15:00:00',
            'duration_hours' => 3,
            'total_price' => 45000,
            'status' => BookingStatus::PENDING_PAYMENT,
        ]);

        Booking::create([
            'ps_unit_id' => $ps5->id,
            'customer_name' => 'Citra',
            'customer_whatsapp' => '08333333333',
            'date' => $today,
            'start_time' => '18:00:00',
            'duration_hours' => 1,
            'total_price' => 25000,
            'status' => BookingStatus::COMPLETED,
        ]);
        
        Booking::create([
            'ps_unit_id' => $ps4->id,
            'customer_name' => 'Deni',
            'customer_whatsapp' => '08444444444',
            'date' => $today,
            'start_time' => '20:00:00',
            'duration_hours' => 2,
            'total_price' => 30000,
            'status' => BookingStatus::CANCELLED,
        ]);
    }
}
