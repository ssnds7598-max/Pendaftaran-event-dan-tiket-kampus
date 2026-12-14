<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Seminar & Webinar',
                'slug' => 'seminar-webinar',
                'icon' => 'academic-cap',
                'description' => 'Seminar akademik, webinar nasional, dan kuliah umum dosen tamu.',
                'is_active' => true,
            ],
            [
                'name' => 'Workshop & Pelatihan',
                'slug' => 'workshop-pelatihan',
                'icon' => 'wrench-screwdriver',
                'description' => 'Pelatihan hard skill, coding, design, dan pengembangan karir mahasiswa.',
                'is_active' => true,
            ],
            [
                'name' => 'Kompetisi & Lomba',
                'slug' => 'kompetisi-lomba',
                'icon' => 'trophy',
                'description' => 'Ajang kompetisi riset, debat ilmiah, bisnis plan, dan lomba akademik.',
                'is_active' => true,
            ],
            [
                'name' => 'Seni, Budaya & Keislaman',
                'slug' => 'seni-budaya-keislaman',
                'icon' => 'sparkles',
                'description' => 'Kajian Islam, MTQ, festival seni budaya Melayu & Dayak Kaltim.',
                'is_active' => true,
            ],
            [
                'name' => 'Sistem Informasi & Teknologi',
                'slug' => 'sistem-informasi-teknologi',
                'icon' => 'computer-desktop',
                'description' => 'Seminar, lokakarya, dan kolaborasi seputar sistem informasi dan teknologi digital.',
                'is_active' => true,
            ],
            [
                'name' => 'Olahraga & E-Sport',
                'slug' => 'olahraga-esport',
                'icon' => 'fire',
                'description' => 'Turnamen futsal, badminton, catur, dan turnamen E-Sport antar fakultas.',
                'is_active' => true,
            ],
            [
                'name' => 'Expo & Job Fair',
                'slug' => 'expo-job-fair',
                'icon' => 'briefcase',
                'description' => 'Pameran karya inovasi mahasiswa, bursa karir, dan expo kewirausahaan.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
