<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin + Members)
        $adminId = DB::table('users')->insertGetId([
            'full_name' => 'Majra Admin',
            'nric' => '900101-10-0001',
            'email' => 'admin@majraarchery.test',
            'phone' => '012-3456789',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'membership_status' => null,
            'discount_rate' => 0.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $member1Id = DB::table('users')->insertGetId([
            'full_name' => 'Ahmad bin Ali',
            'nric' => '950812-10-5544',
            'email' => 'member@majraarchery.test',
            'phone' => '013-9876543',
            'password' => Hash::make('member123'),
            'role' => 'member',
            'membership_status' => 'active',
            'discount_rate' => 10.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Member yang didaftarkan oleh Admin guna Full Name + NRIC sahaja
        DB::table('users')->insert([
            'full_name' => 'Nurul Izzah',
            'nric' => '980420-10-2211',
            'email' => null,
            'phone' => null,
            'password' => null,
            'role' => 'member',
            'membership_status' => 'active',
            'discount_rate' => 10.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Equipment (Jumlah 22 bow)
        DB::table('equipment')->insert([
            [
                'name' => 'Trad Bow',
                'rate_per_day' => 20.00,
                'available_stock' => 8,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Recurve Bow',
                'rate_per_day' => 30.00,
                'available_stock' => 10,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Compound Bow',
                'rate_per_day' => 40.00,
                'available_stock' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Bookings Sample
        $booking1Id = DB::table('bookings')->insertGetId([
            'booking_ref' => 'MAJ-2026-3655',
            'user_id' => $member1Id,
            'full_name' => 'Ahmad bin Ali',
            'nric' => '950812-10-5544',
            'contact_number' => '013-9876543',
            'booking_for' => 'individual',
            'org_name' => null,
            'event_purpose' => 'Weekend Range Practice',
            'estimated_pax' => 8,
            'start_date' => '2027-01-10',
            'end_date' => '2027-01-10',
            'start_time' => '08:00:00',
            'end_time' => '18:00:00',
            'total_days' => 1,
            'venue_subtotal' => 300.00,
            'equipment_subtotal' => 0.00,
            'is_member_discount' => false,
            'discount_rate_applied' => 0.00,
            'discount_amount' => 0.00,
            'total_amount' => 300.00,
            'agreed_terms' => true,
            'status' => 'confirmed',
            'deleted_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $booking2Id = DB::table('bookings')->insertGetId([
            'booking_ref' => 'MAJ-2026-6240',
            'user_id' => null, // Guest (no login)
            'full_name' => 'Siti Nurhaliza',
            'nric' => '880111-10-1234',
            'contact_number' => '019-2223344',
            'booking_for' => 'club',
            'org_name' => 'Selangor Archery Club',
            'event_purpose' => 'Club Training Camp',
            'estimated_pax' => 20,
            'start_date' => '2027-01-15',
            'end_date' => '2027-01-16',
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'total_days' => 2,
            'venue_subtotal' => 600.00,
            'equipment_subtotal' => 240.00, // 4x Recurve (RM30) x 2 hari
            'is_member_discount' => false,
            'discount_rate_applied' => 0.00,
            'discount_amount' => 0.00,
            'total_amount' => 840.00,
            'agreed_terms' => true,
            'status' => 'confirmed',
            'deleted_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Booking Equipment (4x Recurve Bow untuk Siti)
        DB::table('booking_equipment')->insert([
            'booking_id' => $booking2Id,
            'equipment_id' => 2, // Recurve Bow
            'quantity' => 4,
            'rate_at_booking' => 30.00,
            'subtotal' => 240.00,
        ]);

        // 5. Payments
        DB::table('payments')->insert([
            [
                'booking_id' => $booking1Id,
                'transaction_ref' => 'FPX-2026-0001',
                'payment_method' => 'FPX',
                'amount_paid' => 300.00,
                'status' => 'paid',
                'paid_at' => now(),
                'refunded_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'booking_id' => $booking2Id,
                'transaction_ref' => 'FPX-2026-0002',
                'payment_method' => 'FPX',
                'amount_paid' => 840.00,
                'status' => 'paid',
                'paid_at' => now(),
                'refunded_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}