<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SiteContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::firstOrCreate(
            ['email' => 'admin@pral.com'],
            [
                'name' => 'Admin PRAL',
                'password' => bcrypt('password'),
            ]
        );

        // Hero Content
        SiteContent::set('hero', [
            'title' => 'Identifikasi Potensi Bisnis Anda',
            'title_highlight' => 'Secara Akurat',
            'subtitle' => 'Sistem Pakar canggih untuk analisis bisnis yang presisi dan identifikasi produk, membantu pengambilan keputusan berdasarkan data nyata.',
        ]);

        // Features Content
        SiteContent::set('features', [
            [
                'title' => 'Analisis Sistem Pakar',
                'description' => 'Menggunakan basis pengetahuan pakar untuk mengidentifikasi karakteristik produk dengan akurasi terpercaya. Sistem kami menggabungkan algoritma cerdas yang mampu memetakan potensi bisnis Anda secara mendalam.',
            ],
            [
                'title' => 'Hasil Instan',
                'description' => 'Dapatkan laporan terperinci segera setelah menyelesaikan proses identifikasi. Mesin pemroses real-time kami menghilangkan waktu tunggu, menyajikan visualisasi data dan rekomendasi strategis dalam hitungan detik.',
            ],
            [
                'title' => 'Mudah Digunakan',
                'description' => 'Dirancang dengan kesederhanaan, membuat analisis kompleks dapat diakses oleh semua orang. Antarmuka yang intuitif dan user-friendly memastikan Anda dapat menavigasi setiap fitur tanpa hambatan.',
            ],
        ]);

        // About Content
        SiteContent::set('about', [
            'title' => 'Tentang',
            'title_highlight' => 'Tim Kami',
            'paragraph1' => 'Kami adalah sekelompok ilmuwan data dan analis bisnis yang berdedikasi melalukan demokratisasi analisis produk tingkat ahli. Kami percaya pada kesederhanaan, akurasi, dan pertumbuhan organik.',
            'paragraph2' => 'Didirikan pada tahun 2024, misi kami adalah memberikan wawasan yang mudah diakses, akurat, dan dapat ditindaklanjuti untuk bisnis dari semua ukuran, membantu mereka berkembang dalam ekosistem yang kompetitif.',
        ]);

        // Contact Content
        SiteContent::set('contact', [
            'title' => 'Hubungi Kami',
            'subtitle' => 'Punya pertanyaan atau siap menganalisis produk Anda? Kami di sini untuk membantu Anda menavigasi perjalanan bisnis Anda.',
            'email' => 'contact@expertsystem.com',
            'phone' => '+62 812 3456 7890',
            'location' => 'Jakarta, Indonesia',
        ]);

        $this->call([
            AnalysisLogSeeder::class,
            AnalysisResultSeeder::class,
        ]);
    }
}

