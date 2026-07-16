<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\BookingReportExport;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filterType = $request->get('filter_type', 'monthly');
        $date = $request->get('date', Carbon::now()->format('Y-m-d'));

        $bookings = $this->filteredBookings($filterType, $date)->with('user', 'room.roomType', 'payment')->get();

        $totalRevenue = $bookings->filter(fn($b) => $b->payment?->status === 'verified')
            ->sum('total_price');

        return view('admin.reports.index', compact('bookings', 'filterType', 'date', 'totalRevenue'));
    }

    public function exportPdf(Request $request)
    {
        $filterType = $request->get('filter_type', 'monthly');
        $date = $request->get('date', Carbon::now()->format('Y-m-d'));

        $bookings = $this->filteredBookings($filterType, $date)->with('user', 'room.roomType', 'payment')->get();
        $totalRevenue = $bookings->filter(fn($b) => $b->payment?->status === 'verified')->sum('total_price');

        $pdf = Pdf::loadView('admin.reports.pdf', compact('bookings', 'filterType', 'date', 'totalRevenue'));

        return $pdf->download("laporan-booking-{$date}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $filterType = $request->get('filter_type', 'monthly');
        $date = $request->get('date', Carbon::now()->format('Y-m-d'));

        return Excel::download(
            new BookingReportExport($filterType, $date),
            "laporan-booking-{$date}.xlsx"
        );
    }

    private function filteredBookings(string $filterType, string $date)
    {
        $carbonDate = Carbon::parse($date);

        return match ($filterType) {
            'daily' => Booking::whereDate('created_at', $carbonDate),
            'yearly' => Booking::whereYear('created_at', $carbonDate->year),
            default => Booking::whereMonth('created_at', $carbonDate->month)
                ->whereYear('created_at', $carbonDate->year),
        };
    }
}