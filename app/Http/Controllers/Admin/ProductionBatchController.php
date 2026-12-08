<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionBatch;
use Illuminate\Http\Request;

class ProductionBatchController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name'          => 'required|string|max:255',
            'batch_multiplier'      => 'required|numeric|min:0.25|max:100',
            'planned_units'         => 'required|integer|min:1',
            'actual_saleable_units' => 'required|integer|min:1',
            'total_input_weight_g'  => 'required|numeric|min:1',
            'wastage_weight_g'      => 'required|numeric|min:0',
            'baking_temp'           => 'nullable|string|max:100',
            'baking_duration'       => 'nullable|string|max:100',
            'ingredient_cost'       => 'required|numeric|min:0',
            'packaging_cost'        => 'required|numeric|min:0',
            'labour_cost'           => 'required|numeric|min:0',
            'utilities_cost'        => 'required|numeric|min:0',
            'qc_passed'             => 'boolean',
            'stock_log'             => 'nullable|array',
            'notes'                 => 'nullable|string|max:1000',
        ]);

        $wastagePct = $validated['total_input_weight_g'] > 0
            ? round(($validated['wastage_weight_g'] / $validated['total_input_weight_g']) * 100, 2)
            : 0;

        $totalCost = round(
            $validated['ingredient_cost'] +
            $validated['packaging_cost'] +
            $validated['labour_cost'] +
            $validated['utilities_cost'],
            2
        );

        $unitCost = $validated['actual_saleable_units'] > 0
            ? round($totalCost / $validated['actual_saleable_units'], 2)
            : 0;

        $batchCode = 'BATCH-' . date('ym') . '-' . strtoupper(substr(uniqid(), -4));

        $batch = ProductionBatch::create([
            ...$validated,
            'batch_code'            => $batchCode,
            'wastage_percentage'    => $wastagePct,
            'total_production_cost' => $totalCost,
            'unit_cost'             => $unitCost,
            'qc_passed'             => $request->boolean('qc_passed', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Batch {$batch->batch_code} recorded (Unit Cost: Rs {$batch->unit_cost}, Wastage: {$batch->wastage_percentage}%).",
            'batch'   => $batch,
        ], 201);
    }

    public function destroy($id)
    {
        ProductionBatch::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Production batch deleted.',
        ]);
    }
}