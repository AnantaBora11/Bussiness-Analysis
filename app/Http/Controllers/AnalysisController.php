<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Symptom;
use App\Models\ExpertRule;
use App\Models\AnalysisResult;

class AnalysisController extends Controller
{
    // Hardcoded arrays removed. Now using database.


    public function index()
    {
        // Fetch symptoms grouped by category for the view
        $categories = \App\Models\Symptom::orderBy('code')
                        ->get()
                        ->groupBy('category');

        return view('public.analysis', compact('categories'));
    }

    public function showResult(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('DEBUG ANALYSIS REQUEST', [
            'keys' => array_keys($request->all()),
            'symptom_ids' => \App\Models\Symptom::pluck('id')->toArray(),
            'q_1' => $request->input('q_1'),
            'q_G01' => $request->input('q_G01')
        ]);

        $strategies = \App\Models\AnalysisResult::all()->keyBy('id');

        $results = [];
        foreach ($strategies as $id => $strategy) {
            $results[$id] = 0.0;
        }

        $allRules = \App\Models\ExpertRule::all()->groupBy('symptom_id');

        // Fetch all symptoms
        $symptoms = \App\Models\Symptom::all();

        $inputsSummary = [];

        foreach ($symptoms as $index => $symptom) {

            // NEW LOGIC: Input name is 'q_{id}'
            $inputKey = 'q_' . $symptom->id;
            $userCF = (float) $request->input($inputKey, 0);

            if ($userCF > 0) {
                 // Format Input Label
                 if ($userCF <= 0.2) $label = 'Kurang Yakin';
                 elseif ($userCF <= 0.4) $label = 'Ragu-ragu';
                 elseif ($userCF <= 0.6) $label = 'Cukup Yakin';
                 elseif ($userCF <= 0.8) $label = 'Yakin';
                 else $label = 'Sangat Yakin';

                 $inputsSummary[$symptom->description] = "$label ($userCF)";

                 // Logic Expert System
                 $rulesForSymptom = $allRules[$symptom->id] ?? collect([]);

                 foreach ($rulesForSymptom as $rule) {
                     $strategyId = $rule->strategy_id;
                     $expertCF = $rule->cf;

                     if (!isset($results[$strategyId])) continue;

                     // 1. CF_hasil = CF_input x CF_pakar
                     $currentCF = $userCF * $expertCF;

                     // 2. Ambil CF lama
                     $oldCF = $results[$strategyId];

                     // 3. Rumus Kombinasi: CF_baru = CF_lama + CF_hasil x (1 - CF_lama)
                     $results[$strategyId] = $oldCF + $currentCF * (1 - $oldCF);
                 }
            } elseif ($userCF == 0.0 && $request->has($inputKey)) {
            }
        }

        $mappedResults = [];

        foreach ($results as $strategyId => $finalCF) {
            $score = $finalCF * 100;
            $dbItem = $strategies[$strategyId] ?? null;

            if ($dbItem) {
                $mappedResults[] = [
                    'title' => $dbItem->title,
                    'score' => round($score, 1),
                    'description' => $dbItem->description,
                    'recommendation' => $dbItem->recommendation,
                    'id' => $dbItem->id,
                    'code' => $dbItem->code
                ];
            }
        }

        // Sort results by score descending
        usort($mappedResults, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Determine output variables
        $topResult = $mappedResults[0] ?? [
            'title' => 'Belum ada rekomendasi',
            'score' => 0,
            'description' => 'Tidak ada strategi yang cocok berdasarkan input Anda.',
            'recommendation' => '-',
            'id' => null,
            'code' => '-'
        ];

        $alternatives = array_slice($mappedResults, 1, 2); // Get next 2 best


        $data = [
            'main_result' => $topResult,
            'alternatives' => $alternatives,
            'all_results' => $mappedResults,
            'inputs' => $inputsSummary,
            'user_info' => [
                'name' => $request->user_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'company' => $request->company,
                'role' => $request->role,
                'product' => $request->product_name,
            ],
            'date' => now()->format('d F Y'),
        ];

        // Store data in session for PDF generation
        session(['analysis_data' => $data]);

        // Log to database
        try {
            \App\Models\AnalysisLog::create([
                'user_name' => $request->user_name ?? 'Guest',
                'email' => $request->email,
                'phone' => $request->phone,
                'company' => $request->company,
                'role' => $request->role,
                'product_name' => $request->product_name,
                'inputs' => $inputsSummary,
                'result_summary' => array_slice($mappedResults, 0, 5), // Store top 5
                'top_strategy' => $topResult['title'],
                'top_score' => (double) $topResult['score'],
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to log analysis: ' . $e->getMessage());
        }

        return view('public.hasil', $data);
    }

    public function downloadPdf(Request $request)
    {
        $data = session('analysis_data');

        if (!$data) {
            return redirect()->route('analysis')->with('error', 'Data analisis tidak ditemukan. Silakan lakukan analisis ulang.');
        }

        $pdf = Pdf::loadView('public.pdf_result', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Hasil-Analisis-Bisnis-PRAL.pdf');
    }
}
