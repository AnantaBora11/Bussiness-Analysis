<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AnalysisController;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    public function index()
    {
        $symptoms = \App\Models\Symptom::orderBy('code')->get();
        $strategies = \App\Models\AnalysisResult::orderBy('code')->get();
        
        // Fetch rules with relations
        $rules = \App\Models\ExpertRule::with(['symptom', 'strategy'])
                    ->get()
                    ->groupBy('symptom_id');

        return view('admin.knowledge.index', compact('symptoms', 'strategies', 'rules'));
    }

    // --- Gejala / Symptoms ---
    public function storeSymptom(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:symptoms,code',
            'description' => 'required',
            'category' => 'required'
        ]);

        \App\Models\Symptom::create($request->all());
        return back()->with('success', 'Gejala berhasil ditambahkan')->with('tab', 'gejala');
    }

    public function updateSymptom(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:symptoms,code,' . $id,
            'description' => 'required',
            'category' => 'required'
        ]);

        \App\Models\Symptom::findOrFail($id)->update($request->all());
        return back()->with('success', 'Gejala berhasil diperbarui')->with('tab', 'gejala');
    }

    public function destroySymptom($id)
    {
        $symptom = \App\Models\Symptom::findOrFail($id);
        // Optional: Delete related rules first
        \App\Models\ExpertRule::where('symptom_id', $id)->delete();
        $symptom->delete();
        return back()->with('success', 'Gejala berhasil dihapus')->with('tab', 'gejala');
    }

    // --- Strategi / Analysis Results ---
    public function storeStrategy(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:analysis_results,code',
            'title' => 'required',
        ]);

        \App\Models\AnalysisResult::create($request->all());
        return back()->with('success', 'Strategi berhasil ditambahkan')->with('tab', 'strategi');
    }

    public function updateStrategy(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:analysis_results,code,' . $id,
            'title' => 'required',
        ]);

        \App\Models\AnalysisResult::findOrFail($id)->update($request->all());
        return back()->with('success', 'Strategi berhasil diperbarui')->with('tab', 'strategi');
    }

    public function destroyStrategy($id)
    {
        $strategy = \App\Models\AnalysisResult::findOrFail($id);
        \App\Models\ExpertRule::where('strategy_id', $id)->delete();
        $strategy->delete();
        return back()->with('success', 'Strategi berhasil dihapus')->with('tab', 'strategi');
    }

    // --- Rules ---
    public function storeRule(Request $request)
    {
        $request->validate([
            'symptom_id' => 'required|exists:symptoms,id',
            'strategy_id' => 'required|exists:analysis_results,id',
            'cf' => 'required|numeric|min:0|max:1',
        ]);

        // Check if exists
        $exists = \App\Models\ExpertRule::where('symptom_id', $request->symptom_id)
                    ->where('strategy_id', $request->strategy_id)
                    ->exists();
        
        if ($exists) {
            return back()->with('error', 'Aturan kombinasi ini sudah ada.')->with('tab', 'aturan');
        }

        \App\Models\ExpertRule::create($request->all());
        return back()->with('success', 'Aturan berhasil ditambahkan')->with('tab', 'aturan');
    }

    public function updateRule(Request $request, $id)
    {
        $request->validate([
            'cf' => 'required|numeric|min:0|max:1',
        ]);

        $rule = \App\Models\ExpertRule::findOrFail($id);
        $rule->update(['cf' => $request->cf]);

        return back()->with('success', 'Nilai CF berhasil diperbarui.')->with('tab', 'aturan');
    }

    public function destroyRule($id)
    {
        \App\Models\ExpertRule::findOrFail($id)->delete();
        return back()->with('success', 'Aturan berhasil dihapus')->with('tab', 'aturan');
    }
}
