<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTestimonialRequest;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function store(StoreTestimonialRequest $request)
    {
        Testimonial::create([
            'user_id' => auth()->id(),
            'name' => auth()->user()->name,
            'rating' => $request->rating,
            'message' => $request->message,
            'is_published' => false, // menunggu approval admin
        ]);

        return back()->with('success', 'Terima kasih atas testimoni Anda! Akan ditampilkan setelah disetujui admin.');
    }
}