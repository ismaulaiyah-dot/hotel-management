<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')->latest()->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        $facilities = Facility::all();
        return view('admin.rooms.create', compact('roomTypes', 'facilities'));
    }

    public function store(StoreRoomRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('main_image')) {
            $validated['main_image'] = $request->file('main_image')->store('rooms', 'public');
        }

        $room = Room::create($validated);

        if (!empty($validated['facilities'])) {
            $room->facilities()->sync($validated['facilities']);
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::all();
        $facilities = Facility::all();
        $room->load('facilities');
        return view('admin.rooms.edit', compact('room', 'roomTypes', 'facilities'));
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $validated = $request->validated();

        if ($request->hasFile('main_image')) {
            if ($room->main_image) {
                Storage::disk('public')->delete($room->main_image);
            }
            $validated['main_image'] = $request->file('main_image')->store('rooms', 'public');
        }

        $room->update($validated);
        $room->facilities()->sync($validated['facilities'] ?? []);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->whereIn('status', ['pending', 'confirmed', 'check_in'])->exists()) {
            return back()->with('error', 'Kamar tidak dapat dihapus karena masih memiliki booking aktif.');
        }

        if ($room->main_image) {
            Storage::disk('public')->delete($room->main_image);
        }

        $room->delete();
        return back()->with('success', 'Kamar berhasil dihapus.');
    }
}