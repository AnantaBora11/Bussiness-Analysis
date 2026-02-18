<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\AnalysisResult;

class AnalysisResultController extends Controller
{
    public function index()
    {
        $analysisResults = AnalysisResult::all();
        return view('admin.description', compact('analysisResults'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'descriptions' => 'required|array',
            'descriptions.*' => 'nullable|string',
            'recommendations' => 'nullable|array',
            'recommendations.*' => 'nullable|string',
        ]);

        foreach ($request->descriptions as $id => $description) {
            $result = AnalysisResult::find($id);
            if ($result) {
                $result->update([
                    'description' => $description,
                    'recommendation' => $request->recommendations[$id] ?? null,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Deskripsi berhasil diperbarui.');
    }
}
