<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Standard', 'description' => 'Kamar nyaman dengan fasilitas dasar lengkap, cocok untuk perjalanan singkat.'],
            ['name' => 'Deluxe', 'description' => 'Kamar lebih luas dengan pemandangan kota dan fasilitas tambahan.'],
            ['name' => 'Suite', 'description' => 'Kamar mewah dengan ruang tamu terpisah dan layanan eksklusif.'],
            ['name' => 'VIP', 'description' => 'Kamar premium dengan fasilitas terlengkap untuk pengalaman menginap terbaik.'],
        ];

        foreach ($types as $type) {
            RoomType::firstOrCreate(['name' => $type['name']], $type);
        }
    }
}