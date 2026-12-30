<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $bookings = Booking::with('equipment', 'payment')
            ->latest()
            ->get();

        $totalBookings = $bookings->count();

        $confirmedRevenue = $bookings
            ->whereIn('status', ['confirmed', 'completed'])
            ->sum('total_amount');

        $upcomingEvents = $bookings
            ->where('status', 'confirmed')
            ->where('end_date', '>=', today())
            ->count();

        $scheduledBookings = $bookings
            ->where('status', 'confirmed')
            ->where('end_date', '>=', today())
            ->sortBy('start_date')
            ->values();

        $equipments = Equipment::all();
        $availableBows = $equipments->sum('available_stock');
        $bowCategoriesCount = $equipments->count();

        $members = User::where('role', 'member')->latest()->get();

        return view('admin.dashboard', compact(
            'bookings',
            'totalBookings',
            'confirmedRevenue',
            'upcomingEvents',
            'scheduledBookings',
            'equipments',
            'availableBows',
            'bowCategoriesCount',
            'members'
        ));
    }

    // Daftar member baru (hanya Full Name & NRIC wajib)
    public function storeMember(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'nric' => ['required', 'string', 'max:20', 'unique:users,nric'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'discount_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        User::create([
            'full_name' => $validated['full_name'],
            'nric' => $validated['nric'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => null, // Admin daftar guna NRIC sahaja (boleh set password kemudian)
            'role' => 'member',
            'membership_status' => 'active',
            'discount_rate' => $validated['discount_rate'] ?? 10.00,
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'members'])
            ->with('success', 'Member registered successfully!');
    }

    // Revoke / padam keahlian member
    public function destroyMember(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_unless($user->role === 'member', 403);

        $user->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'members'])
            ->with('success', 'Member revoked successfully.');
    }

    // Tambah / tolak stok bow (+/-)
    public function updateStock(Request $request, Equipment $equipment)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'action' => ['required', 'in:increment,decrement'],
        ]);

        if ($validated['action'] === 'increment') {
            $equipment->increment('available_stock');
        } elseif ($equipment->available_stock > 0) {
            $equipment->decrement('available_stock');
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'inventory'])
            ->with('success', $equipment->name . ' stock updated.');
    }

    // update info & status booking
    public function updateBooking(Request $request, Booking $booking)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'event_purpose' => ['required', 'string', 'max:255'],
            'estimated_pax' => ['required', 'integer', 'min:1'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ]);

        $booking->update($validated);

        // Jika status ditukar ke cancelled, rekod refund pada payment
        if ($validated['status'] === 'cancelled' && $booking->payment) {
            $booking->payment->update([
                'status' => 'refunded',
                'refunded_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'bookings'])
            ->with('success', "Booking {$booking->booking_ref} updated successfully.");
    }

    // Soft delete booking (rekod kewangan/payment masih disimpan)
    public function destroyBooking(Booking $booking)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        // Kalau booking cancelled dan payment belum ditanda refunded, tanda refunded
        if ($booking->status === 'cancelled' && $booking->payment && $booking->payment->status !== 'refunded') {
            $booking->payment->update([
                'status' => 'refunded',
                'refunded_at' => now(),
            ]);
        }

        $ref = $booking->booking_ref;
        $booking->delete(); // Soft delete (isi deleted_at)

        return redirect()
            ->route('admin.dashboard', ['tab' => 'bookings'])
            ->with('success', "Booking {$ref} deleted successfully.");
    }
}