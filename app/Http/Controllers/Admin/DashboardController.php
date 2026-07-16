<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::whereHas('role', fn($q) => $q->where('name', 'user'))->count();
        $totalRooms = Room::count();
        $totalBookings = Booking::count();
        $bookingsToday = Booking::whereDate('created_at', Carbon::today())->count();
        $bookingsThisMonth = Booking::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $totalRevenue = Payment::where('status', 'verified')->sum('amount');

        // Data untuk chart: booking per bulan (12 bulan terakhir)
        $monthlyBookings = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('total', 'month');

        $bookingChartData = collect(range(1, 12))->map(fn($m) => $monthlyBookings[$m] ?? 0);

        // Data untuk chart: pendapatan per bulan
        $monthlyRevenue = Payment::selectRaw('MONTH(paid_at) as month, SUM(amount) as total')
            ->where('status', 'verified')
            ->whereYear('paid_at', Carbon::now()->year)
            ->groupBy('month')
            ->pluck('total', 'month');

        $revenueChartData = collect(range(1, 12))->map(fn($m) => $monthlyRevenue[$m] ?? 0);

        // Tipe kamar paling banyak dipesan
        $popularRoomTypes = Booking::join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->selectRaw('room_types.name, COUNT(*) as total')
            ->groupBy('room_types.name')
            ->orderByDesc('total')
            ->get();

        $recentBookings = Booking::with('user', 'room')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalRooms', 'totalBookings', 'bookingsToday',
            'bookingsThisMonth', 'totalRevenue', 'bookingChartData',
            'revenueChartData', 'popularRoomTypes', 'recentBookings'
        ));
    }
}