<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnalysisLog;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalAnalysis = AnalysisLog::count();
        $totalStrategies = \App\Models\AnalysisResult::count();
        $totalRules = \App\Models\ExpertRule::count();
        $totalSymptoms = \App\Models\Symptom::count();

        $strategyStats = AnalysisLog::select('top_strategy', DB::raw('count(*) as total'))
            ->groupBy('top_strategy')
            ->orderByDesc('total')
            ->get();

        // strategies list
        $strategies = \App\Models\AnalysisResult::pluck('title');

        // stats for the last 30 days (grouped by strategy)
        $dailyStats = AnalysisLog::select(DB::raw('DATE(created_at) as date'), 'top_strategy', DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date', 'top_strategy')
            ->orderBy('date')
            ->get();

        // stats for the last 12 months
        $monthlyStats = AnalysisLog::select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), 'top_strategy', DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month', 'top_strategy')
            ->orderBy('month')
            ->get();

        // stats for the last 12 weeks
        $weeklyStats = AnalysisLog::select(DB::raw('DATE_FORMAT(created_at, "%Y-W%u") as week'), 'top_strategy', DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subWeeks(12))
            ->groupBy('week', 'top_strategy')
            ->orderBy('week')
            ->get();

        // stats for the last 5 years
        $yearlyStats = AnalysisLog::select(DB::raw('DATE_FORMAT(created_at, "%Y") as year'), 'top_strategy', DB::raw('count(*) as total'))
            ->where('created_at', '>=', now()->subYears(5))
            ->groupBy('year', 'top_strategy')
            ->orderBy('year')
            ->get();

        $query = AnalysisLog::latest();
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('top_strategy', 'like', "%{$search}%")
                  ->orWhere('user_name', 'like', "%{$search}%");
        }
        $latestLogs = $query->paginate(10); // Or 20 if preferred for full table

        if ($request->ajax()) {
            return view('admin.partials.logs-table', ['logs' => $latestLogs]);
        }

        return view('admin.dashboard', compact('totalAnalysis', 'totalStrategies', 'totalRules', 'totalSymptoms', 'strategyStats', 'dailyStats', 'monthlyStats', 'weeklyStats', 'yearlyStats', 'latestLogs', 'strategies'));
    }
}
