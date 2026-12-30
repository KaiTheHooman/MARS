<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        abort_unless($user && $user->role === 'member', 403);

        // Ambil tempahan milik member (padankan user_id atau NRIC)
        $bookings = Booking::with(['equipment', 'payment'])
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (!empty($user->nric)) {
                    $query->orWhere('nric', $user->nric);
                }
            })
            ->orderByDesc('created_at')
            ->get();

        $totalBookings = $bookings->count();
        $activeBookings = $bookings->where('status', 'confirmed')
            ->where('end_date', '>=', today())
            ->count();
        $totalSpent = $bookings->where('status', 'confirmed')->sum('total_amount');

        return view('member.dashboard', compact(
            'user',
            'bookings',
            'totalBookings',
            'activeBookings',
            'totalSpent'
        ));
    }
}