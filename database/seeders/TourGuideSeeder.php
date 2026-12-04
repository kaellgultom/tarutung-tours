<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TourGuide;

class TourGuideSeeder extends Seeder
{
    public function run(): void
    {
        TourGuide::create([
            'name' => 'Andi Simanjuntak',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'photo' => null,
            'location' => 'Tarutung',
            'bio' => 'Local tour guide yang mengenal berbagai destinasi wisata di Tarutung dan Tapanuli Utara.',
            'languages' => 'Indonesia, Batak',
            'experience_years' => 3,
            'price_per_day' => 250000,
            'is_available' => true,
        ]);

        TourGuide::create([
            'name' => 'Budi Situmorang',
            'email' => 'budi@example.com',
            'phone' => '081234567891',
            'photo' => null,
            'location' => 'Sipoholon',
            'bio' => 'Membantu wisatawan menjelajahi wisata alam dan pemandian air panas Sipoholon.',
            'languages' => 'Indonesia, Batak, English',
            'experience_years' => 5,
            'price_per_day' => 300000,
            'is_available' => true,
        ]);

        TourGuide::create([
            'name' => 'Maria Simanjuntak',
            'email' => 'maria@example.com',
            'phone' => '081234567892',
            'photo' => null,
            'location' => 'Tarutung',
            'bio' => 'Tour guide lokal yang siap membantu perjalanan wisata keluarga dan rombongan.',
            'languages' => 'Indonesia, Batak',
            'experience_years' => 2,
            'price_per_day' => 200000,
            'is_available' => true,
        ]);
    }
}
