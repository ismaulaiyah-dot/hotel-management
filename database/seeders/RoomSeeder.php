<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $standard = RoomType::where('name', 'Standard')->first();
        $deluxe = RoomType::where('name', 'Deluxe')->first();
        $suite = RoomType::where('name', 'Suite')->first();
        $vip = RoomType::where('name', 'VIP')->first();

        $facilityIds = Facility::pluck('id')->toArray();

        $rooms = [
            ['room_type_id' => $standard->id, 'room_number' => '101', 'name' => 'Standard Room 101', 'price_per_night' => 350000, 'capacity' => 2],
            ['room_type_id' => $standard->id, 'room_number' => '102', 'name' => 'Standard Room 102', 'price_per_night' => 350000, 'capacity' => 2],
            ['room_type_id' => $standard->id, 'room_number' => '103', 'name' => 'Standard Room 103', 'price_per_night' => 375000, 'capacity' => 2],
            ['room_type_id' => $deluxe->id, 'room_number' => '201', 'name' => 'Deluxe Room 201', 'price_per_night' => 550000, 'capacity' => 3],
            ['room_type_id' => $deluxe->id, 'room_number' => '202', 'name' => 'Deluxe Room 202', 'price_per_night' => 575000, 'capacity' => 3],
            ['room_type_id' => $suite->id, 'room_number' => '301', 'name' => 'Suite Room 301', 'price_per_night' => 950000, 'capacity' => 4],
            ['room_type_id' => $suite->id, 'room_number' => '302', 'name' => 'Suite Room 302', 'price_per_night' => 975000, 'capacity' => 4],
            ['room_type_id' => $vip->id, 'room_number' => '401', 'name' => 'VIP Room 401', 'price_per_night' => 1500000, 'capacity' => 5],
        ];

        foreach ($rooms as $roomData) {
            $room = Room::firstOrCreate(
                ['room_number' => $roomData['room_number']],
                array_merge($roomData, [
                    'description' => 'Kamar nyaman dengan fasilitas lengkap untuk kenyamanan menginap Anda selama berada di GrandHotel.',
                    'status' => 'available',
                ])
            );

            // Attach 4-6 random facilities
            $randomFacilities = collect($facilityIds)->random(min(5, count($facilityIds)))->toArray();
            $room->facilities()->sync($randomFacilities);
        }
    }
}