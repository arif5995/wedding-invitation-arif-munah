<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Gallery;
use App\Models\LoveStory;
use App\Models\Wedding;
use App\Models\WeddingGift;
use Illuminate\Database\Seeder;

class WeddingSeeder extends Seeder
{
    public function run(): void
    {
        $wedding = Wedding::create([
            'slug' => 'arif-munah',
            'groom_name' => 'Muhammad Arif',
            'bride_name' => 'Muna Harifah',
            'groom_parents' => 'Bapak Ahmad & Ibu Siti',
            'bride_parents' => 'Bapak Bambang & Ibu Dewi',
            'wedding_date' => '2026-12-19',
            'cover_image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200',
            'hero_image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200',
            'description' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengadakan resepsi pernikahan putra-putri kami.',
            'music_url' => 'https://example.com/music.mp3',
        ]);

        // Events
        Event::create([
            'wedding_id' => $wedding->id,
            'type' => 'akad',
            'title' => 'Akad Nikah',
            'event_date' => '2026-12-19',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'venue' => 'Masjid Al-Ikhlas',
            'address' => 'Jl. Raya No. 123, Jakarta Selatan',
            'maps_url' => 'https://maps.google.com/?q=Masjid+Al-Ikhlas+Jakarta',
            'sort_order' => 1,
        ]);

        Event::create([
            'wedding_id' => $wedding->id,
            'type' => 'resepsi',
            'title' => 'Resepsi',
            'event_date' => '2026-12-19',
            'start_time' => '12:00',
            'end_time' => '15:00',
            'venue' => 'Gedung Serbaguna',
            'address' => 'Jl. Sudirman No. 456, Jakarta Pusat',
            'maps_url' => 'https://maps.google.com/?q=Gedung+Serbaguna+Jakarta',
            'sort_order' => 2,
        ]);

        // Love Stories
        LoveStory::create([
            'wedding_id' => $wedding->id,
            'title' => 'First Meet',
            'description' => 'Kami bertemu pertama kali di acara teman bersama.',
            'event_date' => '2019-03-15',
            'image_url' => 'https://images.unsplash.com/photo-1529230515875-4a3c2e4bf7a9?w=400',
            'sort_order' => 1,
        ]);

        LoveStory::create([
            'wedding_id' => $wedding->id,
            'title' => 'We Started Dating',
            'description' => 'Resmi menjalin hubungan cinta.',
            'event_date' => '2021-06-20',
            'image_url' => 'https://images.unsplash.com/photo-1529230515875-4a3c2e4bf7a9?w=400',
            'sort_order' => 2,
        ]);

        LoveStory::create([
            'wedding_id' => $wedding->id,
            'title' => 'Engagement',
            'description' => 'Bertunangan di hadapan keluarga kedua belah pihak.',
            'event_date' => '2025-12-19',
            'image_url' => 'https://images.unsplash.com/photo-1529230515875-4a3c2e4bf7a9?w=400',
            'sort_order' => 3,
        ]);

        LoveStory::create([
            'wedding_id' => $wedding->id,
            'title' => 'The Wedding',
            'description' => 'Hari bahagia kami berdua.',
            'event_date' => '2026-12-19',
            'image_url' => 'https://images.unsplash.com/photo-1529230515875-4a3c2e4bf7a9?w=400',
            'sort_order' => 4,
        ]);

        // Gallery
        $galleryImages = [
            'https://images.unsplash.com/photo-1519741497674-611481863552?w=800',
            'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800',
            'https://images.unsplash.com/photo-1537633338709-3d0f4e3d7e4c?w=800',
            'https://images.unsplash.com/photo-1519225421980-715fb021543e?w=800',
            'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=800',
            'https://images.unsplash.com/photo-1519741497674-611481863552?w=800',
        ];

        foreach ($galleryImages as $index => $image) {
            Gallery::create([
                'wedding_id' => $wedding->id,
                'image_url' => $image,
                'caption' => 'Kenangan indah ke-' . ($index + 1),
                'sort_order' => $index + 1,
            ]);
        }

        // Wedding Gifts
        WeddingGift::create([
            'wedding_id' => $wedding->id,
            'bank_name' => 'Bank BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Muhammad Arif',
            'type' => 'bank',
            'sort_order' => 1,
        ]);

        WeddingGift::create([
            'wedding_id' => $wedding->id,
            'bank_name' => 'DANA',
            'account_number' => '081234567890',
            'account_holder' => 'Muhammad Arif',
            'type' => 'ewallet',
            'sort_order' => 2,
        ]);

        WeddingGift::create([
            'wedding_id' => $wedding->id,
            'bank_name' => 'OVO',
            'account_number' => '081234567890',
            'account_holder' => 'Muhammad Arif',
            'type' => 'ewallet',
            'sort_order' => 3,
        ]);

        WeddingGift::create([
            'wedding_id' => $wedding->id,
            'bank_name' => 'GoPay',
            'account_number' => '081234567890',
            'account_holder' => 'Muhammad Arif',
            'type' => 'ewallet',
            'sort_order' => 4,
        ]);
    }
};