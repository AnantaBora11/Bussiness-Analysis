<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpertRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch rules directly from the controller to avoid duplication
        $rules = \App\Http\Controllers\AnalysisController::$expertRules;

        foreach ($rules as $symptomIndex => $relations) {
            foreach ($relations as $strategyIndex => $cf) {
                \App\Models\ExpertRule::create([
                    'symptom_index' => $symptomIndex,
                    'strategy_index' => $strategyIndex,
                    'cf' => $cf,
                ]);
            }
        }
    }
}
