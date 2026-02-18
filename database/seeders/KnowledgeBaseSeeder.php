<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Symptom;
use App\Models\AnalysisResult;
use App\Models\ExpertRule;

class KnowledgeBaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Strategies (Analysis Results)

        $strategies = [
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

        foreach ($strategies as $index => $title) {
            $code = 'S' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
            AnalysisResult::updateOrCreate(
                ['title' => $title], // Match by title
                ['code' => $code]    // Update/Set code if needed
            );
        }

        // 2. Seed Symptoms
        $questions = [
            'Citra merek (brand image) terasa kuno atau tidak relevan dengan tren saat ini.', // G01
            'Produk kalah saing secara fungsional/fitur dibandingkan kompetitor utama.', // G02
            'Kemasan produk terlihat kurang menarik saat dipajang di rak atau foto.', // G03
            'Terlalu banyak varian produk sehingga membingungkan pelanggan dan stok sulit diatur.', // G04
            'Merek dianggap kurang kredibel atau belum dikenal sebagai ahli di bidangnya.', // G05
            'Produk baru sulit masuk pasar karena banyak pesaing dengan harga mapan.', // G06
            'Produk memiliki keunikan tinggi/inovasi baru dan belum ada pesaing langsung.', // G07
            'Pelanggan sensitif harga tapi sangat mementingkan kualitas/nilai manfaat.', // G08
            'Stok barang lama menumpuk di gudang dan perputaran barang lambat.', // G09
            'Pendapatan tidak stabil dan pelanggan sering berhenti berlangganan (churn rate tinggi).', // G10
            'Kesulitan meyakinkan pengguna baru untuk mencoba layanan/software berbayar di awal.', // G11
            'Website sepi pengunjung dari hasil pencarian organik (Google).', // G12
            'Target pasar lebih percaya pada rekomendasi orang/tokoh daripada iklan resmi perusahaan.', // G13
            'Membutuhkan peningkatan penjualan yang instan/cepat dalam waktu singkat.', // G14
            'Kalah saing saat calon pembeli mencari kata kunci produk spesifik di mesin pencari.', // G15
            'Pelanggan yang sudah pernah membeli jarang kembali (jarang repeat order).', // G16
            'Biaya iklan (Cost per Acquisition) terlalu mahal untuk mendapatkan satu pelanggan baru.', // G17
            'Margin keuntungan tipis karena terpotong biaya admin platform pihak ketiga.', // G18
            'Volume penjualan di marketplace (Shopee/Tokopedia) sangat rendah.', // G19
            'Data pelanggan offline (toko fisik) dan online terpisah/tidak terintegrasi.', // G20
            'Target pasar utama adalah perusahaan, instansi, atau grosir besar (B2B).', // G21
            'Jangkauan pengiriman terbatas dan ongkos kirim ke luar kota mahal.', // G22
            'Pertumbuhan penjualan sudah mentok (stagnan) di pasar lokal saat ini.', // G23
            'Tim CS kewalahan membalas chat pelanggan satu per satu secara manual.', // G24
            'Brand jarang terlihat di acara-acara komunitas atau event besar.', // G25
            'Anggaran/Budget pemasaran saat ini sangat terbatas atau minim.', // G26
            'Tidak memiliki tim pemasaran khusus (dikerjakan sendiri atau tim kecil).', // G27
            'Belum memiliki database pelanggan yang tersimpan rapi.' // G28
        ];

        foreach ($questions as $index => $text) {
            $code = 'G' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
            Symptom::updateOrCreate(
                ['code' => $code],
                ['description' => $text, 'category' => 'Umum']
            );
        }

        // 3. Seed Expert Rules

        $expertRules = [
            // G01 – Brand terasa kuno
            0 => [ 2 => 0.8, 0 => 0.5, 5 => 0.4 ],
            // G02 – Produk kalah saing
            1 => [ 0 => 0.7, 1 => 0.5 ],
            // G03 – Kemasan kurang menarik
            2 => [ 0 => 0.8, 2 => 0.4 ],
            // G04 – Terlalu banyak varian
            3 => [ 0 => 0.7, 9 => 0.6 ],
            // G05 – Brand kurang kredibel
            4 => [ 2 => 0.8, 5 => 0.6, 4 => 0.5 ],
            // G06 – Produk baru sulit masuk pasar
            5 => [ 1 => 0.7, 3 => 0.6, 0 => 0.4 ],
            // G07 – Produk unik
            6 => [ 2 => 0.6, 5 => 0.5, 1 => 0.4 ],
            // G08 – Sensitif harga
            7 => [ 1 => 0.8, 7 => 0.4 ],
            // G09 – Stok menumpuk
            8 => [ 1 => 0.6, 3 => 0.4, 9 => 0.6 ],
            // G10 – Pendapatan tidak stabil
            9 => [ 6 => 0.8, 9 => 0.6 ],
            // G11 – Sulit yakinkan user baru
            10 => [ 3 => 0.6, 5 => 0.5, 1 => 0.4 ],
            // G12 – Website sepi
            11 => [ 4 => 0.8, 3 => 0.5 ],
            // G13 – Lebih percaya rekomendasi
            12 => [ 5 => 0.8, 6 => 0.5 ],
            // G14 – Butuh penjualan cepat
            13 => [ 3 => 0.7, 1 => 0.6 ],
            // G15 – Kalah di keyword
            14 => [ 4 => 0.8 ],
            // G16 – Jarang repeat order
            15 => [ 6 => 0.8 ],
            // G17 – CPA tinggi
            16 => [ 4 => 0.6, 6 => 0.6, 1 => 0.5 ],
            // G18 – Margin tipis
            17 => [ 8 => 0.7, 7 => 0.4 ],
            // G19 – Marketplace sepi
            18 => [ 7 => 0.7, 3 => 0.4 ],
            // G20 – Data pelanggan terpisah
            19 => [ 6 => 0.8, 9 => 0.5 ],
            // G21 – Target B2B
            20 => [ 6 => 0.7, 8 => 0.8 ],
            // G22 – Ongkir mahal
            21 => [ 8 => 0.7 ],
            // G23 – Pasar stagnan
            22 => [ 8 => 0.6, 2 => 0.5 ],
            // G24 – CS kewalahan
            23 => [ 9 => 0.8 ],
            // G25 – Brand jarang terlihat
            24 => [ 2 => 0.7, 5 => 0.6 ],
            // G26 – Budget minim
            25 => [ 4 => 0.6, 5 => 0.5, 6 => 0.4 ],
            // G27 – Tidak punya tim marketing
            26 => [ 9 => 0.7, 6 => 0.5 ],
            // G28 – Tidak punya database
            27 => [ 6 => 0.8 ],
        ];

        foreach ($expertRules as $symptomIndex => $strategyRules) {
            // Get Symptom ID
            $symptomCode = 'G' . str_pad($symptomIndex + 1, 2, '0', STR_PAD_LEFT);
            $symptom = Symptom::where('code', $symptomCode)->first();

            if (!$symptom) continue;

            foreach ($strategyRules as $strategyIndex => $cf) {
                // Get Strategy ID
                $strategyCode = 'S' . str_pad($strategyIndex + 1, 2, '0', STR_PAD_LEFT);
                $strategy = AnalysisResult::where('code', $strategyCode)->first();

                if (!$strategy) continue;

                ExpertRule::updateOrCreate(
                    [
                        'symptom_id' => $symptom->id,
                        'strategy_id' => $strategy->id,
                    ],
                    [
                        'cf' => $cf
                    ]
                );
            }
        }
    }
}
