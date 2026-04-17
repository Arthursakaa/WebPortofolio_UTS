<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'hero_text', 'value' => 'Fokus dalam pengembangan full-stack dan implementasi kecerdasan buatan untuk solusi pendidikan serta manajemen kesehatan digital.'],
            ['key' => 'about_text', 'value' => 'Saya adalah mahasiswa BINUS University dan seorang full stack developer dengan fokus pada AI, system design, dan web development. Saya senang membangun sistem yang menjembatani kompleksitas teknis dengan kemudahan pengguna. Saat ini aktif meneliti implementasi AI untuk personalisasi pembelajaran.'],
            ['key' => 'contact_email', 'value' => 'arthur.dewantara@student.ac.id'],
            ['key' => 'contact_whatsapp', 'value' => '6281234567890'],
            ['key' => 'profile_photo', 'value' => 'https://placehold.co/400x500/2563eb/ffffff?text=Arthur'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::create($setting);
        }
    }
}
