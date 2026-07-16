<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['name' => 'Wi-Fi Gratis', 'icon' => 'bi-wifi'],
            ['name' => 'AC', 'icon' => 'bi-snow'],
            ['name' => 'TV LED', 'icon' => 'bi-tv'],
            ['name' => 'Sarapan Pagi', 'icon' => 'bi-cup-hot'],
            ['name' => 'Kolam Renang', 'icon' => 'bi-water'],
            ['name' => 'Parkir Gratis', 'icon' => 'bi-p-square'],
            ['name' => 'Kamar Mandi Pribadi', 'icon' => 'bi-droplet'],
            ['name' => 'Room Service 24 Jam', 'icon' => 'bi-bell'],
            ['name' => 'Brankas', 'icon' => 'bi-safe'],
            ['name' => 'Minibar', 'icon' => 'bi-cup-straw'],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['name' => $facility['name']], $facility);
        }
    }
}