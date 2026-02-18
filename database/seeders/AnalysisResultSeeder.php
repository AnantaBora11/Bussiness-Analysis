<?php

namespace Database\Seeders;

use App\Models\AnalysisResult;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnalysisResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $titles = [
            'Perbaikan & Inovasi Produk/Kemasan',
            'Strategi Harga & Promosi',
            'Rebranding & Pembangungan Otoritas',
            'Digital Ads',
            'Content Marketing & SEO',
            'Social Media & Influencer',
            'CRM & Loyalitas Pelanggan',
            'Optimasi Marketplace',
            'Ekspansi Saluran Distribusi',
            'Otomatisasi & Efisiensi',
        ];

        foreach ($titles as $title) {
            AnalysisResult::create([
                'title' => $title,
                'description' => null,
            ]);
        }
    }
}
