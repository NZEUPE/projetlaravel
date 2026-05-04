<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalRooms     = Room::count();
        $occupiedRooms  = Room::where('status', 'occupied')->count();
        $occupancyRate  = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        $totalBookings    = Booking::count();
        $bookingsThisMonth = Booking::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalRevenue      = Invoice::where('status', 'paid')->sum('total_amount');
        $revenueThisMonth  = Invoice::where('status', 'paid')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('total_amount');

        // Bookings per month (last 6 months)
        $bookingsPerMonth = Booking::select(
            DB::raw("strftime('%Y-%m', created_at) as month"),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Room occupancy stats
        $roomStats = Room::withCount([
            'bookings',
            'bookings as confirmed_bookings_count' => fn ($q) => $q->where('status', 'confirmed'),
        ])->get();

        // Top rooms by bookings
        $topRooms = Room::withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'totalRooms', 'occupiedRooms', 'occupancyRate',
            'totalBookings', 'bookingsThisMonth',
            'totalRevenue', 'revenueThisMonth',
            'bookingsPerMonth', 'roomStats', 'topRooms'
        ));
    }
}
