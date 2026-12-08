@php
$docProducts = config('nutribake_docs.products', []);
$batches = \App\Models\ProductionBatch::latest()->take(20)->get();
@endphp

<section
    id="admin-section-production"
    class="admin-panel space-y-6 hidden"
    data-csrf-token="{{ csrf_token() }}"
    data-store-url="{{ route('admin.production.store') }}"
    data-delete-url-template="{{ route('admin.production.destroy', ['id' => '__ID__']) }}"
    data-recipes="{{ json_encode($docProducts) }}">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E8DDCF] pb-5">
        <div>
            <span class="text-xs font-semibold text-[#5E7252] block">Pilot Formulations · Automation</span>
            <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight mt-0.5">
                Production, Stock, Costing &amp; Wastage
            </h2>
        </div>
        <span class="text-xs font-semibold px-3 py-1.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
            Recorded Batches: <strong id="prodBatchCount">{{ $batches->count() }}</strong>
        </span>
    </div>

    <form id="productionBatchForm" class="bg-white rounded-3xl border border-[#E8DDCF] p-6 space-y-6 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1.5">Product Formulation</label>
                <select id="prodProductSelect" name="product_name" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#3D261E]">
                    @foreach($docProducts as $key => $doc)
                        <option value="{{ $key }}">{{ $doc['name'] }} ({{ $doc['batch_yield'] }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1.5">Batch Multiplier</label>
                <input type="number" id="prodMultiplier" name="batch_multiplier" value="1" min="0.5" max="50" step="0.5" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1.5">Oven / Prep Temp</label>
                <input type="text" id="prodTemp" name="baking_temp" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1.5">Prep / Bake Time</label>
                <input type="text" id="prodDuration" name="baking_duration" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
        </div>

        <!-- Auto Ingredient Quantity & Stock Table -->
        <div class="space-y-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#3D261E]">Automatic Ingredient Scaling &amp; Stock Tracking</h3>
            <div class="overflow-x-auto border border-[#E8DDCF] rounded-2xl">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#FAF7F2] text-[#3D261E] border-b border-[#E8DDCF]">
                        <tr>
                            <th class="p-3 font-semibold">Ingredient</th>
                            <th class="p-3 font-semibold">Qty Required</th>
                            <th class="p-3 font-semibold">Stock Available</th>
                            <th class="p-3 font-semibold">Remaining Stock</th>
                        </tr>
                    </thead>
                    <tbody id="prodIngredientsBody" class="divide-y divide-[#E8DDCF]/60"></tbody>
                </table>
            </div>
        </div>

        <!-- Yield, Wastage & Costing Calculator -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Planned Units</label>
                <input type="number" id="prodPlannedUnits" name="planned_units" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Actual Saleable Units</label>
                <input type="number" id="prodActualUnits" name="actual_saleable_units" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Total Input Weight (g)</label>
                <input type="number" id="prodInputWeight" name="total_input_weight_g" step="0.1" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Wastage Weight (g)</label>
                <input type="number" id="prodWastageWeight" name="wastage_weight_g" value="0" min="0" step="0.1" class="w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>

            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Ingredient Cost (Rs)</label>
                <input type="number" id="prodIngCost" name="ingredient_cost" value="0" min="0" step="1" class="cost-input w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Packaging Cost (Rs)</label>
                <input type="number" id="prodPackCost" name="packaging_cost" value="0" min="0" step="1" class="cost-input w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Labour Cost (Rs)</label>
                <input type="number" id="prodLabourCost" name="labour_cost" value="0" min="0" step="1" class="cost-input w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
            <div>
                <label class="block font-semibold text-[#3D261E] mb-1">Utilities Cost (Rs)</label>
                <input type="number" id="prodUtilCost" name="utilities_cost" value="0" min="0" step="1" class="cost-input w-full p-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs">
            </div>
        </div>

        <!-- Live Calculated Outputs -->
        <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF] flex flex-wrap items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-6 flex-wrap">
                <span>Wastage %: <strong id="calcWastagePct" class="text-[#A96345]">0.00%</strong></span>
                <span>Total Cost: <strong id="calcTotalCost" class="text-[#3D261E]">Rs 0</strong></span>
                <span>Cost per Unit: <strong id="calcUnitCost" class="text-[#5E7252]">Rs 0</strong></span>
            </div>
            <label class="inline-flex items-center gap-2 font-semibold text-[#5E7252] cursor-pointer">
                <input type="checkbox" name="qc_passed" value="1" checked class="accent-[#5E7252]">
                <span>Quality Control Passed</span>
            </label>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full transition-colors cursor-pointer">
                Save Production Batch Record
            </button>
        </div>
    </form>

    <!-- Saved Production Records -->
    <div id="prodBatchesList" class="space-y-3">
        @foreach($batches as $b)
        <div class="prod-batch-row bg-white rounded-2xl border border-[#E8DDCF] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-bold text-[#3D261E]">{{ $b->batch_code }}</span>
                    <span class="font-semibold text-[#C97D36]">{{ $b->product_name }} ({{ $b->batch_multiplier }}x)</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $b->qc_passed ? 'bg-[#EEF3EB] text-[#5E7252]' : 'bg-rose-50 text-rose-700' }}">
                        {{ $b->qc_passed ? 'QC Passed' : 'QC Flagged' }}
                    </span>
                </div>
                <p class="text-[#2A1F1B]/65 mt-1">
                    Yield: {{ $b->actual_saleable_units }}/{{ $b->planned_units }} units · Wastage: {{ $b->wastage_percentage }}% · Total Cost: Rs {{ number_format($b->total_production_cost, 0) }} · Unit Cost: Rs {{ number_format($b->unit_cost, 2) }}
                </p>
            </div>
            <button type="button" data-delete-batch="{{ $b->id }}" class="delete-batch-btn px-3 py-1.5 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white font-semibold cursor-pointer self-start sm:self-center">Delete</button>
        </div>
        @endforeach
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const section = document.getElementById('admin-section-production');
    if (!section) return;

    const recipes = JSON.parse(section.dataset.recipes || '{}');
    const storeUrl = section.dataset.storeUrl || '';
    const deleteTpl = section.dataset.deleteUrlTemplate || '';
    const csrf = section.dataset.csrfToken || '';

    const productSel = document.getElementById('prodProductSelect');
    const multInput = document.getElementById('prodMultiplier');
    const tbody = document.getElementById('prodIngredientsBody');

    function syncRecipeTable() {
        const key = productSel?.value;
        const doc = recipes[key];
        const mult = Math.max(0.25, parseFloat(multInput?.value) || 1);
        if (!doc || !tbody) return;

        document.getElementById('prodTemp').value = doc.prep_temp || '';
        document.getElementById('prodDuration').value = doc.prep_time || '';
        document.getElementById('prodPlannedUnits').value = Math.round((doc.batch_units || 1) * mult);
        document.getElementById('prodActualUnits').value = Math.round((doc.batch_units || 1) * mult);
        document.getElementById('prodInputWeight').value = Math.round((doc.batch_weight_g || 100) * mult);

        let estIngCost = 0;
        tbody.innerHTML = (doc.ingredients || []).map((ing, i) => {
            const reqQty = Math.round(ing.qty * mult * 100) / 100;
            const defaultStock = Math.round(reqQty * 2 * 100) / 100;
            if (ing.est_cost) estIngCost += ing.est_cost * mult;
            return `
                <tr>
                    <td class="p-3 font-medium text-[#3D261E]">${ing.name}</td>
                    <td class="p-3 font-semibold">${reqQty} ${ing.unit}</td>
                    <td class="p-3">
                        <input type="number" data-ing-req="${reqQty}" data-row="${i}" value="${defaultStock}" step="0.1" class="stock-avail-input w-24 px-2 py-1 bg-[#FAF7F2] border border-[#E8DDCF] rounded-lg text-xs"> ${ing.unit}
                    </td>
                    <td class="p-3 font-semibold text-[#5E7252]" id="rem-stock-${i}">${(defaultStock - reqQty).toFixed(1)} ${ing.unit}</td>
                </tr>
            `;
        }).join('');

        if (estIngCost > 0) {
            document.getElementById('prodIngCost').value = Math.round(estIngCost);
        }
        recalcOutputs();
    }

    function recalcOutputs() {
        const inputW = parseFloat(document.getElementById('prodInputWeight')?.value) || 0;
        const wasteW = parseFloat(document.getElementById('prodWastageWeight')?.value) || 0;
        const actualU = parseInt(document.getElementById('prodActualUnits')?.value) || 1;
        const ing = parseFloat(document.getElementById('prodIngCost')?.value) || 0;
        const pack = parseFloat(document.getElementById('prodPackCost')?.value) || 0;
        const lab = parseFloat(document.getElementById('prodLabourCost')?.value) || 0;
        const util = parseFloat(document.getElementById('prodUtilCost')?.value) || 0;

        const wastePct = inputW > 0 ? ((wasteW / inputW) * 100).toFixed(2) : '0.00';
        const totalCost = ing + pack + lab + util;
        const unitCost = actualU > 0 ? (totalCost / actualU).toFixed(2) : '0.00';

        document.getElementById('calcWastagePct').textContent = `${wastePct}%`;
        document.getElementById('calcTotalCost').textContent = `Rs ${totalCost.toLocaleString()}`;
        document.getElementById('calcUnitCost').textContent = `Rs ${unitCost}`;
    }

    tbody?.addEventListener('input', (e) => {
        const inp = e.target.closest('.stock-avail-input');
        if (!inp) return;
        const req = parseFloat(inp.dataset.ingReq) || 0;
        const avail = parseFloat(inp.value) || 0;
        const rem = avail - req;
        const cell = document.getElementById(`rem-stock-${inp.dataset.row}`);
        if (cell) {
            cell.textContent = `${rem.toFixed(1)}`;
            cell.className = rem < 0 ? 'p-3 font-semibold text-rose-700' : 'p-3 font-semibold text-[#5E7252]';
        }
    });

    productSel?.addEventListener('change', syncRecipeTable);
    multInput?.addEventListener('input', syncRecipeTable);
    section.querySelectorAll('.cost-input, #prodInputWeight, #prodWastageWeight, #prodActualUnits').forEach(el => {
        el.addEventListener('input', recalcOutputs);
    });

    document.getElementById('productionBatchForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const res = await fetch(storeUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: formData
        });
        const data = await res.json();
        if (res.ok && data.success) {
            if (typeof showToast === 'function') showToast('success', 'Batch Saved', data.message);
            location.reload();
        }
    });

    section.addEventListener('click', async (e) => {
        const btn = e.target.closest('.delete-batch-btn');
        if (!btn) return;
        const id = btn.dataset.deleteBatch;
        const res = await fetch(deleteTpl.replace('__ID__', id), {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        });
        if (res.ok) btn.closest('.prod-batch-row')?.remove();
    });

    syncRecipeTable();
});
</script>