<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\User;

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

        $equipments = Equipment::all();
        $availableBows = $equipments->sum('available_stock');
        $bowCategoriesCount = $equipments->count();

        $members = User::where('role', 'member')->latest()->get();

        return view('admin.dashboard', compact(
            'bookings',
            'totalBookings',
            'confirmedRevenue',
            'upcomingEvents',
            'equipments',
            'availableBows',
            'bowCategoriesCount',
            'members'
        ));
    }
}