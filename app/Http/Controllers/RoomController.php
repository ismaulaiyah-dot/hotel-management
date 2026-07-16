<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('roomType', 'facilities')->where('status', 'available');

        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_night', '<=', $request->max_price);
        }

        $rooms = $query->latest()->paginate(9)->withQueryString();
        $roomTypes = RoomType::all();

        return view('rooms.index', compact('rooms', 'roomTypes'));
    }

    public function show(Room $room)
    {
        $room->load('roomType', 'facilities');

        $relatedRooms = Room::where('room_type_id', $room->room_type_id)
            ->where('id', '!=', $room->id)
            ->where('status', 'available')
            ->take(3)
            ->get();

        return view('rooms.show', compact('room', 'relatedRooms'));
    }
}