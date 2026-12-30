<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Papar halaman 6-Step Booking Wizard
    public function create()
    {
        $equipments = Equipment::all();

        // Ambil tarikh yang dah confirmed untuk block double-booking
        $bookedDates = Booking::where('status', 'confirmed')
            ->where('end_date', '>=', today())
            ->get(['start_date', 'end_date', 'start_time', 'end_time']);

        return view('booking', compact('equipments', 'bookedDates'));
    }

    // API kecil untuk semak NRIC Member (AJAX)
    public function checkMember(Request $request)
    {
        $request->validate([
            'nric' => ['required', 'string'],
        ]);

        $member = User::where('nric', $request->nric)
            ->where('role', 'member')
            ->where('membership_status', 'active')
            ->first();

        if ($member) {
            return response()->json([
                'valid' => true,
                'full_name' => $member->full_name,
                'discount_rate' => (float) $member->discount_rate,
            ]);
        }

        return response()->json([
            'valid' => false,
            'message' => 'NRIC tidak dijumpai sebagai ahli aktif.',
        ]);
    }

    // Simpan booking baru ke MySQL
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'nric' => ['nullable', 'string', 'max:20'],
            'event_purpose' => ['required', 'string', 'max:255'],
            'estimated_pax' => ['required', 'integer', 'min:1'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'equipment' => ['nullable', 'array'], // format: [equipment_id => qty]
            'payment_method' => ['required', 'string', 'max:50'],
        ]);

        // Semak jika tarikh bertembung dengan booking confirmed sedia ada
        $conflict = Booking::where('status', 'confirmed')
            ->where(function ($query) use ($validated) {
                $query->where('start_date', '<=', $validated['end_date'])
                      ->where('end_date', '>=', $validated['start_date']);
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'message' => 'Maaf, tarikh yang dipilih sudah ditempah. Sila pilih tarikh lain.',
            ], 422);
        }

        return DB::transaction(function () use ($validated) {
            $days = Carbon::parse($validated['start_date'])
                ->diffInDays(Carbon::parse($validated['end_date'])) + 1;

            // Harga asas venue RM 300/hari
            $venueRate = 300;
            $subtotal = $venueRate * $days;

            $equipmentPivot = [];

            // Kira harga peralatan (jika ada) & semak stok
            if (!empty($validated['equipment'])) {
                foreach ($validated['equipment'] as $eqId => $qty) {
                    $qty = (int) $qty;
                    if ($qty <= 0) {
                        continue;
                    }

                    $eq = Equipment::lockForUpdate()->findOrFail($eqId);

                    if ($eq->available_stock < $qty) {
                        throw new \Exception("Stok {$eq->name} tidak mencukupi (tinggal {$eq->available_stock}).");
                    }

                    $lineTotal = $eq->rate_per_day * $qty * $days;
                    $subtotal += $lineTotal;

                    $equipmentPivot[$eq->id] = [
                        'quantity' => $qty,
                        'rate_at_booking' => $eq->rate_per_day,
                        'subtotal' => $lineTotal,
                    ];

                    // Tolak stok bow dalam database
                    $eq->decrement('available_stock', $qty);
                }
            }

            // Semak diskaun member guna NRIC
            $discountAmount = 0;
            $userId = auth()->id();

            if (!empty($validated['nric'])) {
                $member = User::where('nric', $validated['nric'])
                    ->where('role', 'member')
                    ->where('membership_status', 'active')
                    ->first();

                if ($member) {
                    $discountAmount = ($subtotal * $member->discount_rate) / 100;
                    $userId = $member->id;
                }
            }

            $totalAmount = max(0, $subtotal - $discountAmount);
            $bookingRef = 'MJR-' . strtoupper(Str::random(6));

            // Simpan ke table bookings
            $booking = Booking::create([
                'booking_ref' => $bookingRef,
                'user_id' => $userId,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'contact_number' => $validated['phone'],
                'nric' => $validated['nric'] ?? null,
                'event_purpose' => $validated['event_purpose'],
                'estimated_pax' => $validated['estimated_pax'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'status' => 'confirmed',
            ]);

            // Attach equipment ke pivot table booking_equipment
            if (!empty($equipmentPivot)) {
                $booking->equipment()->attach($equipmentPivot);
            }

            // Rekod pembayaran ke table payments
            Payment::create([
                'booking_id' => $booking->id,
                'amount_paid' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'booking_ref' => $bookingRef,
                'subtotal' => (float) $subtotal,
                'discount_amount' => (float) $discountAmount,
                'total_amount' => (float) $totalAmount,
            ]);
        });
    }
}