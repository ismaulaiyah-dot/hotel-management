<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Room;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $facilities = Facility::all();
        $rooms = Room::with('roomType')
            ->where('status', 'available')
            ->latest()
            ->take(6)
            ->get();
        $testimonials = Testimonial::where('is_published', true)
            ->latest()
            ->take(6)
            ->get();
        $galleries = Gallery::latest()->take(8)->get();

        return view('welcome', compact('facilities', 'rooms', 'testimonials', 'galleries'));
    }
}