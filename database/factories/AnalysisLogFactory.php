<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AnalysisLog>
 */
class AnalysisLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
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

        return [
            'user_name' => $this->faker->name(),
            'inputs' => [
                'Pertanyaan 1' => $this->faker->sentence(),
                'Pertanyaan 2' => $this->faker->sentence(),
            ],
            'result_summary' => [],
            'top_strategy' => $this->faker->randomElement($strategies),
            'top_score' => $this->faker->randomFloat(2, 60, 99),
            // Random date in 6 months
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'updated_at' => now(),
        ];
    }
}
