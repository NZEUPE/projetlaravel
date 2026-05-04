<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms'        => Room::count(),
            'available_rooms'    => Room::where('status', 'available')->count(),
            'occupied_rooms'     => Room::where('status', 'occupied')->count(),
            'maintenance_rooms'  => Room::where('status', 'maintenance')->count(),
            'total_customers'    => Customer::count(),
            'total_bookings'     => Booking::count(),
            'pending_bookings'   => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'total_revenue'      => Invoice::where('status', 'paid')->sum('total_amount'),
            'unpaid_invoices'    => Invoice::where('status', 'unpaid')->count(),
        ];

        $occupancyRate = $stats['total_rooms'] > 0
            ? round(($stats['occupied_rooms'] / $stats['total_rooms']) * 100)
            : 0;

        $recentBookings = Booking::with(['customer', 'room'])
            ->latest()
            ->take(8)
            ->get();

        $upcomingCheckIns = Booking::with(['customer', 'room'])
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereDate('check_in_date', '>=', today())
            ->orderBy('check_in_date')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'occupancyRate', 'recentBookings', 'upcomingCheckIns'));
    }
}
