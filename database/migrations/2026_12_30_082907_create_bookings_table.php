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
            $table->string('booking_ref')->unique(); // e.g., MAJ-2026-3655
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('full_name');
            $table->string('nric');
            $table->string('contact_number');
            $table->enum('booking_for', ['individual', 'company', 'club'])->default('individual');
            $table->string('org_name')->nullable();
            $table->string('event_purpose');
            $table->unsignedInteger('estimated_pax')->default(1);
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time'); // Earliest 08:00:00
            $table->time('end_time');   // Latest 21:00:00
            $table->unsignedInteger('total_days')->default(1);
            $table->decimal('venue_subtotal', 10, 2)->default(300.00);
            $table->decimal('equipment_subtotal', 10, 2)->default(0.00);
            $table->boolean('is_member_discount')->default(false);
            $table->decimal('discount_rate_applied', 5, 2)->default(0.00);
            $table->decimal('discount_amount', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2);
            $table->boolean('agreed_terms')->default(false);
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('confirmed');
            $table->softDeletes(); // deleted_at
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};