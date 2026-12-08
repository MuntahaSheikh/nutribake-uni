<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SensoryTrial;
use Illuminate\Http\Request;

class SensoryTrialController extends Controller
{
    public function index()
    {
        $trials = SensoryTrial::latest()->get();
        return response()->json($trials);
    }

    /**
     * Get single trial data for editing (JSON)
     */
    public function show(string $id)
    {
        $trial = SensoryTrial::findOrFail($id);
        return response()->json($trial);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'formulation_and_batch' => 'required|string',
            'panelist_name'         => 'required|string|max:255',
            'panelist_role'         => 'required|string|max:255',
            'taste_score'           => 'required|numeric|min:0|max:100',
            'texture_score'         => 'required|numeric|min:0|max:100',
            'aroma_score'           => 'required|numeric|min:0|max:100',
            'appearance_score'      => 'required|numeric|min:0|max:100',
            'hedonic_rating'        => 'required|numeric|min:1|max:9',
            'notes'                 => 'required|string',
        ]);

        $parts = explode('[', $validated['formulation_and_batch']);
        $formulationName = trim($parts[0]);
        $batchNumber = isset($parts[1]) ? trim(str_replace(']', '', $parts[1])) : 'NB-' . date('Y') . '-GEN';

        $overallScore = round(($validated['taste_score'] + $validated['texture_score'] + $validated['aroma_score'] + $validated['appearance_score']) / 4, 1);

        $trial = SensoryTrial::create([
            'formulation_name' => $formulationName,
            'batch_number'     => $batchNumber,
            'panelist_name'    => $validated['panelist_name'],
            'panelist_role'    => $validated['panelist_role'],
            'evaluation_date'  => now(),
            'taste_score'      => $validated['taste_score'],
            'texture_score'    => $validated['texture_score'],
            'aroma_score'      => $validated['aroma_score'],
            'appearance_score' => $validated['appearance_score'],
            'overall_score'    => $overallScore,
            'hedonic_rating'   => $validated['hedonic_rating'],
            'notes'            => $validated['notes'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sensory trial logged successfully!',
            'trial'   => $trial
        ]);
    }

    /**
     * Update existing sensory trial
     */
    public function update(Request $request, string $id)
    {
        $trial = SensoryTrial::findOrFail($id);

        $validated = $request->validate([
            'formulation_and_batch' => 'required|string',
            'panelist_name'         => 'required|string|max:255',
            'panelist_role'         => 'required|string|max:255',
            'taste_score'           => 'required|numeric|min:0|max:100',
            'texture_score'         => 'required|numeric|min:0|max:100',
            'aroma_score'           => 'required|numeric|min:0|max:100',
            'appearance_score'      => 'required|numeric|min:0|max:100',
            'hedonic_rating'        => 'required|numeric|min:1|max:9',
            'notes'                 => 'required|string',
        ]);

        $parts = explode('[', $validated['formulation_and_batch']);
        $formulationName = trim($parts[0]);
        $batchNumber = isset($parts[1]) ? trim(str_replace(']', '', $parts[1])) : $trial->batch_number;

        $overallScore = round(($validated['taste_score'] + $validated['texture_score'] + $validated['aroma_score'] + $validated['appearance_score']) / 4, 1);

        $trial->update([
            'formulation_name' => $formulationName,
            'batch_number'     => $batchNumber,
            'panelist_name'    => $validated['panelist_name'],
            'panelist_role'    => $validated['panelist_role'],
            'taste_score'      => $validated['taste_score'],
            'texture_score'    => $validated['texture_score'],
            'aroma_score'      => $validated['aroma_score'],
            'appearance_score' => $validated['appearance_score'],
            'overall_score'    => $overallScore,
            'hedonic_rating'   => $validated['hedonic_rating'],
            'notes'            => $validated['notes'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sensory trial updated successfully!',
            'trial'   => $trial
        ]);
    }

    public function destroy(string $id)
    {
        $trial = SensoryTrial::findOrFail($id);
        $trial->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sensory evaluation removed successfully!'
        ]);
    }
}
