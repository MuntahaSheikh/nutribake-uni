<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormulationMonograph;
use Illuminate\Http\Request;

class FormulationMonographController extends Controller
{
    public function index()
    {
        $monographs = FormulationMonograph::latest()->get();
        return response()->json($monographs);
    }

    public function show($id)
    {
        $monograph = FormulationMonograph::findOrFail($id);
        return response()->json($monograph);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'category'         => 'required|string',
            'tagline'          => 'nullable|string',
            'batch_code'       => 'required|string|unique:formulation_monographs,batch_code',
            'serving_size'     => 'nullable|string',
            'status'           => 'required|string',
            'summary'          => 'nullable|string',
            'calories'         => 'required|integer',
            'total_fiber'      => 'required|numeric',
            'rs2_starch'       => 'required|numeric',
            'protein'          => 'required|numeric',
            'est_gi'           => 'required|integer',
            'carbs'            => 'nullable|numeric',
            'sugars'           => 'nullable|numeric',
            'fat'              => 'nullable|numeric',
            'sat_fat'          => 'nullable|numeric',
            'sodium'           => 'nullable|integer',
            'target_taste'     => 'nullable|integer',
            'target_texture'   => 'nullable|integer',
            'target_aroma'     => 'nullable|integer',
            'target_appearance' => 'nullable|integer',
            'main_ingredient'  => 'nullable|string',
            'ingredients_list' => 'nullable|string',
            'allergens_list'   => 'nullable|string',
            'gbf_percent'      => 'nullable|integer',
            'inulin_percent'   => 'nullable|numeric',
            'baking_temp'      => 'nullable|integer',
        ]);

        $validated['child_friendly'] = $request->has('child_friendly');

        $monograph = FormulationMonograph::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Functional Formulation Monograph published successfully!',
            'monograph' => $monograph
        ]);
    }

    public function update(Request $request, $id)
    {
        $monograph = FormulationMonograph::findOrFail($id);

        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'category'         => 'required|string',
            'tagline'          => 'nullable|string',
            'batch_code'       => 'required|string|unique:formulation_monographs,batch_code,' . $id,
            'serving_size'     => 'nullable|string',
            'status'           => 'required|string',
            'summary'          => 'nullable|string',
            'calories'         => 'required|integer',
            'total_fiber'      => 'required|numeric',
            'rs2_starch'       => 'required|numeric',
            'protein'          => 'required|numeric',
            'est_gi'           => 'required|integer',
            'carbs'            => 'nullable|numeric',
            'sugars'           => 'nullable|numeric',
            'fat'              => 'nullable|numeric',
            'sat_fat'          => 'nullable|numeric',
            'sodium'           => 'nullable|integer',
            'target_taste'     => 'nullable|integer',
            'target_texture'   => 'nullable|integer',
            'target_aroma'     => 'nullable|integer',
            'target_appearance' => 'nullable|integer',
            'main_ingredient'  => 'nullable|string',
            'ingredients_list' => 'nullable|string',
            'allergens_list'   => 'nullable|string',
        ]);

        $validated['child_friendly'] = $request->has('child_friendly');

        $monograph->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Monograph updated successfully!',
            'monograph' => $monograph
        ]);
    }

    public function destroy($id)
    {
        $monograph = FormulationMonograph::findOrFail($id);
        $monograph->delete();

        return response()->json([
            'success' => true,
            'message' => 'Monograph removed successfully!'
        ]);
    }
}
