<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['name' => 'Andi Wijaya', 'rating' => 5, 'message' => 'Pelayanan sangat memuaskan, kamar bersih dan nyaman. Pasti akan kembali lagi!'],
            ['name' => 'Siti Rahma', 'rating' => 5, 'message' => 'Staff sangat ramah dan fasilitas lengkap. Recommended banget untuk liburan keluarga.'],
            ['name' => 'Budi Prakoso', 'rating' => 4, 'message' => 'Lokasi strategis dan harga terjangkau untuk fasilitas yang didapat. Overall puas.'],
            ['name' => 'Dewi Lestari', 'rating' => 5, 'message' => 'Kamar Suite-nya luar biasa, pemandangannya indah. Sangat worth it untuk honeymoon.'],
            ['name' => 'Rian Hidayat', 'rating' => 4, 'message' => 'Sarapan paginya enak dan variatif. Kolam renangnya juga bersih dan luas.'],
            ['name' => 'Maya Puspita', 'rating' => 5, 'message' => 'Proses check-in cepat, kamar wangi dan rapi. Pengalaman menginap terbaik tahun ini.'],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(
                ['name' => $testimonial['name']],
                array_merge($testimonial, ['is_published' => true])
            );
        }
    }
}