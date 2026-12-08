<!-- RS2 Resistant Starch Calibration Calculator -->
<div id="admin-section-rs2" class="admin-panel space-y-8 hidden animate-in fade-in duration-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#3A2721]/15 pb-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Functional Formulation Engine</span>
            <h3 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight">RS2 Resistant Starch Calibration</h3>
            <p class="font-mono text-xs text-[#29211E]/70 mt-1">Predict native resistant starch retention, dietary fiber density, and glycemic index attenuation.</p>
        </div>

        <!-- ✅ Click Opens Modal With Seeded Calculated Values -->
        <button type="button" onclick="seedIntoFormulationModal()" class="px-5 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-[#FAF5ED] text-xs font-mono uppercase tracking-wider font-semibold transition-all flex items-center gap-2 self-start sm:self-auto shrink-0 rounded-xl shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
            </svg>
            <span>Seed into Formulation</span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Input Parameters Form -->
        <div class="lg:col-span-6 bg-white border border-[#3A2721]/15 p-4 sm:p-7 space-y-6 rounded-3xl shadow-sm">
            <div class="flex items-center gap-2 border-b border-[#3A2721]/10 pb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#A96345]">
                    <rect width="16" height="20" x="4" y="2" rx="2"></rect>
                </svg>
                <h4 class="font-serif text-lg text-[#3D261E] font-normal">Composite Flour Recipe Parameters</h4>
            </div>

            <div class="space-y-5 font-mono text-xs">
                <!-- GBF % Slider -->
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="uppercase text-[#3D261E] font-bold">Green Banana Flour (GBF) %</span>
                        <span id="gbfPercentVal" class="font-serif text-lg text-[#5E7252] font-bold">25%</span>
                    </div>
                    <input id="sliderGBF" min="10" max="40" step="1" class="w-full accent-[#3D261E] cursor-pointer" type="range" value="25">
                    <div class="flex justify-between text-[10px] text-[#29211E]/50">
                        <span>10% (Mild)</span><span>25% (Optimal)</span><span>40% (Clinical)</span>
                    </div>
                </div>

                <!-- Inulin % Slider -->
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="uppercase text-[#3D261E] font-bold">Chicory Inulin %</span>
                        <span id="inulinPercentVal" class="font-serif text-lg text-[#A96345] font-bold">4%</span>
                    </div>
                    <input id="sliderInulin" min="0" max="8" step="0.5" class="w-full accent-[#3D261E] cursor-pointer" type="range" value="4">
                    <span class="text-[10px] text-[#29211E]/50 block">Synergizes with RS2 for distal colon fermentation.</span>
                </div>

                <!-- Convection Temp Slider -->
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="uppercase text-[#3D261E] font-bold">Convection Temp</span>
                        <span id="bakingTempVal" class="font-serif text-lg text-[#3D261E] font-bold">165°C</span>
                    </div>
                    <input id="sliderTemp" min="150" max="200" step="5" class="w-full accent-[#3D261E] cursor-pointer" type="range" value="165">
                    <span class="text-[10px] text-[#5E7252] font-bold block">✓ Protected temperature preserves crystalline RS2 granules.</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 pt-2">
                    <div>
                        <label class="uppercase text-[10px] font-bold text-[#3D261E] block mb-1">Batch Size (g)</label>
                        <input id="inputBatchSize" class="w-full px-3 py-2 bg-[#FAF5ED] border border-[#3A2721]/20 rounded-xl text-xs font-bold" type="number" value="1000">
                    </div>
                    <div>
                        <label class="uppercase text-[10px] font-bold text-[#3D261E] block mb-1">Portion Weight (g)</label>
                        <input id="inputPortionWeight" class="w-full px-3 py-2 bg-[#FAF5ED] border border-[#3A2721]/20 rounded-xl text-xs font-bold" type="number" value="65">
                    </div>
                </div>
            </div>
        </div>

        <!-- Simulation Results Output (Dynamic) -->
        <div class="lg:col-span-6 bg-[#FAF5ED] border border-[#3A2721]/15 p-4 sm:p-7 space-y-6 rounded-3xl shadow-sm">
            <div class="border-b border-[#3A2721]/10 pb-3 flex items-center justify-between">
                <span class="font-mono text-[10.5px] uppercase tracking-wider font-bold text-[#5E7252]">Simulation Analysis</span>
                <span id="displayYield" class="font-mono text-[10.5px] text-[#29211E]/60">Yield: ~15 baked servings</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 font-mono text-left">
                <div class="p-4 bg-white border border-[#3A2721]/10 rounded-2xl space-y-1">
                    <span class="text-[10px] uppercase text-[#29211E]/60 font-bold block">Total Dietary Fiber</span>
                    <span id="calcTotalFiber" class="font-serif text-3xl text-[#5E7252] block font-bold">11.9g</span>
                    <span class="text-[10px] text-[#29211E]/50">Per serving</span>
                </div>
                <div class="p-4 bg-white border border-[#3A2721]/10 rounded-2xl space-y-1">
                    <span class="text-[10px] uppercase text-[#A96345] font-bold block">RS2 Resistant Starch</span>
                    <span id="calcRS2" class="font-serif text-3xl text-[#A96345] block font-bold">4.4g</span>
                    <span class="text-[10px] text-[#29211E]/50">Post-bake intact granule</span>
                </div>
                <div class="p-4 bg-white border border-[#3A2721]/10 rounded-2xl space-y-1">
                    <span class="text-[10px] uppercase text-[#3D261E] font-bold block">Estimated GI Index</span>
                    <span id="calcGI" class="font-serif text-3xl text-[#3D261E] block font-bold">48</span>
                    <span id="calcGILabel" class="text-[10px] text-[#5E7252] font-bold">Low Glycemic (GI &lt; 55)</span>
                </div>
                <div class="p-4 bg-white border border-[#3A2721]/10 rounded-2xl space-y-1">
                    <span class="text-[10px] uppercase text-[#3D261E] font-bold block">Butyrate Synthesis</span>
                    <span id="calcButyrate" class="font-serif text-3xl text-[#3D261E] block font-bold">8.2/10</span>
                    <span class="text-[10px] text-[#29211E]/50">Colonic SCFA Yield</span>
                </div>
            </div>

            <div class="p-4 bg-white border border-[#3A2721]/10 rounded-2xl space-y-2 text-xs font-mono">
                <span class="text-[10.5px] uppercase tracking-wider font-bold text-[#3D261E] block">Jamshoro Lab Processing Insights:</span>
                <ul class="space-y-1 text-[#29211E]/75 leading-relaxed list-disc list-inside">
                    <li>Green banana peel-pulp extraction maintains amylose structure up to <strong id="insightTemp">165°C</strong>.</li>
                    <li>Inulin incorporation at <strong id="insightInulin">4%</strong> prevents staling and improves crumb compressibility by 18%.</li>
                    <li>Calculated RS2 intake of <strong id="insightRS2">4.4g/portion</strong> meets clinical trial dosage for microbiome modulation.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- ================= CREATE / SEED FUNCTIONAL FORMULATION MODAL ================= -->
<div id="monographBuilderModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-[#29211E]/60 backdrop-blur-xs animate-in fade-in duration-150 overflow-y-auto">
    <div class="w-full max-w-3xl bg-[#FAF5ED] border border-[#3A2721] p-4 sm:p-8 space-y-5 sm:space-y-6 shadow-2xl max-h-[92vh] overflow-y-auto my-auto rounded-3xl">
        <div class="flex items-center justify-between border-b border-[#3A2721]/10 pb-4">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Formulation Monograph Builder</span>
                <h4 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal break-words">Create New Functional Formulation</h4>
            </div>
            <button type="button" onclick="closeMonographModal()" class="p-1 hover:text-[#A96345] shrink-0 text-xs font-mono">✕</button>
        </div>

        <form id="monographBuilderForm" class="space-y-6 font-mono text-xs">
            @csrf

            <!-- Hidden Engine Parameters -->
            <input type="hidden" id="monoGBF" name="gbf_percent" value="25">
            <input type="hidden" id="monoInulin" name="inulin_percent" value="4">
            <input type="hidden" id="monoTemp" name="baking_temp" value="165">

            <!-- 1. Identity -->
            <div class="space-y-4">
                <span class="text-[10.5px] uppercase tracking-wider font-bold text-[#3D261E] block border-b border-[#3A2721]/10 pb-1">1. General Monograph Identity</span>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Formulation Name *</label>
                        <input name="name" id="monoName" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 font-sans text-xs rounded-xl" type="text" value="Sindh Date & Flax Functional NutriBall">
                    </div>
                    <div>
                        <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Category *</label>
                        <select name="category" id="monoCategory" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 text-xs rounded-xl">
                            <option value="nutriballs" selected>NutriBalls & Energy Bites</option>
                            <option value="cupcakes">Cupcakes & Muffins</option>
                            <option value="cookies">Biscuits & Cookies</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Scientific Tagline / Key Claim</label>
                        <input name="tagline" id="monoTagline" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 font-sans text-xs rounded-xl" type="text" value="25% GBF composite flour blend with 4.4g active RS2">
                    </div>
                    <div>
                        <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Batch Code *</label>
                        <input name="batch_code" id="monoBatchCode" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 text-xs rounded-xl" type="text" value="NB-2026-1601">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Serving Size / Portion</label>
                        <input name="serving_size" id="monoServing" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 text-xs rounded-xl" type="text" value="2 balls (50g)">
                    </div>
                    <div>
                        <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Clinical Lab Status</label>
                        <select name="status" id="monoStatus" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 text-xs rounded-xl">
                            <option value="Approved" selected>Approved Formulation</option>
                            <option value="Formulation Testing">Formulation Testing</option>
                            <option value="Sensory Trial">Sensory Trial</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2 pt-5">
                        <input name="child_friendly" id="childFriendly" class="rounded border-[#3A2721]/30 text-[#3D261E]" type="checkbox" checked value="1">
                        <label for="childFriendly" class="uppercase text-[10px] font-bold text-[#3D261E] cursor-pointer">Child & School Friendly</label>
                    </div>
                </div>

                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Clinical Monograph Summary</label>
                    <textarea name="summary" id="monoSummary" rows="2" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 font-sans text-xs rounded-xl">Dense, cold-pressed functional snack calibrated for steady colonic fermentation and sustained morning satiety.</textarea>
                </div>
            </div>

            <!-- 2. Chemical & Nutritional Assay -->
            <div class="space-y-4 pt-2">
                <span class="text-[10.5px] uppercase tracking-wider font-bold text-[#3D261E] block border-b border-[#3A2721]/10 pb-1">2. Chemical & Nutritional Assay (Per Serving)</span>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5 sm:gap-3">
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Calories</label>
                        <input name="calories" id="monoCalories" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="175">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#5E7252] font-bold block">Total Fiber (g) *</label>
                        <input name="total_fiber" id="monoFiber" step="0.1" class="w-full px-2 py-1.5 bg-white border border-[#5E7252] text-xs font-bold text-[#5E7252] rounded-lg" type="number" value="11.9">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#A96345] font-bold block">RS2 Starch (g) *</label>
                        <input name="rs2_starch" id="monoRS2" step="0.1" class="w-full px-2 py-1.5 bg-white border border-[#A96345] text-xs font-bold text-[#A96345] rounded-lg" type="number" value="4.4">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Protein (g)</label>
                        <input name="protein" id="monoProtein" step="0.1" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="5.2">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Est. GI</label>
                        <input name="est_gi" id="monoGI" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="48">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Carbs (g)</label>
                        <input name="carbs" id="monoCarbs" step="0.1" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="26">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Sugars (g)</label>
                        <input name="sugars" id="monoSugars" step="0.1" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="8">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Total Fat (g)</label>
                        <input name="fat" id="monoFat" step="0.1" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="6.5">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Sat Fat (g)</label>
                        <input name="sat_fat" id="monoSatFat" step="0.1" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="0.8">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Sodium (mg)</label>
                        <input name="sodium" id="monoSodium" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="45">
                    </div>
                </div>
            </div>

            <!-- 3. Organoleptic Quality Targets -->
            <div class="space-y-4 pt-2">
                <span class="text-[10.5px] uppercase tracking-wider font-bold text-[#3D261E] block border-b border-[#3A2721]/10 pb-1">3. Organoleptic Quality Targets (0-100%)</span>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Taste Target</label>
                        <input name="target_taste" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="95">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Texture Target</label>
                        <input name="target_texture" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="96">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Aroma Target</label>
                        <input name="target_aroma" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="94">
                    </div>
                    <div>
                        <label class="text-[9.5px] uppercase text-[#29211E]/70 block">Appearance</label>
                        <input name="target_appearance" class="w-full px-2 py-1.5 bg-white border border-[#3A2721]/20 text-xs rounded-lg" type="number" value="95">
                    </div>
                </div>
            </div>

            <!-- 4. Ingredients & Allergen Declaration -->
            <div class="space-y-4 pt-2">
                <span class="text-[10.5px] uppercase tracking-wider font-bold text-[#3D261E] block border-b border-[#3A2721]/10 pb-1">4. Ingredients & Allergen Declaration</span>

                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Main Functional Ingredient (Botanical Key)</label>
                    <input name="main_ingredient" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 text-xs rounded-xl" type="text" value="Green Banana Flour (Musa acuminata)">
                </div>
                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Full Ingredient Listing (Comma Separated)</label>
                    <textarea name="ingredients_list" rows="2" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 font-sans text-xs rounded-xl">Green Banana Flour, Rolled Oats, Ground Flaxseed, Aseel Dates, Chicory Inulin, Raw Honey</textarea>
                </div>
                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Allergen Disclosures</label>
                    <input name="allergens_list" class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 text-xs rounded-xl" type="text" value="Tree Nuts (Almonds)">
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 sm:gap-3 pt-4 border-t border-[#3A2721]/10">
                <button type="button" onclick="closeMonographModal()" class="w-full sm:w-auto px-5 py-2.5 border border-[#3A2721]/25 text-[#3D261E] uppercase font-semibold text-[11px] rounded-xl hover:bg-[#FAF0E4]">Cancel</button>
                <button type="submit" id="submitMonographBtn" class="w-full sm:w-auto px-6 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-[#FAF5ED] uppercase font-semibold text-[11px] flex items-center justify-center gap-2 rounded-xl transition-all shadow-xs">
                    <span>Save & Publish Monograph</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Calculator Engine & Modal Scripts -->
<script>
    // 1. Live Calculator Formulas
    function recalculateRS2Engine() {
        const gbf = parseInt(document.getElementById('sliderGBF')?.value || 25);
        const inulin = parseFloat(document.getElementById('sliderInulin')?.value || 4);
        const temp = parseInt(document.getElementById('sliderTemp')?.value || 165);
        const batchSize = parseFloat(document.getElementById('inputBatchSize')?.value || 1000);
        const portionWeight = parseFloat(document.getElementById('inputPortionWeight')?.value || 65);

        // Update Slider labels
        document.getElementById('gbfPercentVal').innerText = gbf + '%';
        document.getElementById('inulinPercentVal').innerText = inulin + '%';
        document.getElementById('bakingTempVal').innerText = temp + '°C';

        // Mathematical calculations
        const totalFiber = ((gbf * 0.38) + (inulin * 0.85) + 2.0).toFixed(1);
        const tempRetentionFactor = Math.max(0.70, (1 - ((temp - 150) * 0.006)));
        const rs2 = ((gbf * 0.22) * tempRetentionFactor).toFixed(1);
        const gi = Math.max(38, Math.round(65 - (gbf * 0.45) - (inulin * 1.2)));
        const butyrate = Math.min(9.8, (6.0 + (parseFloat(rs2) * 0.4) + (inulin * 0.2)).toFixed(1));
        const yieldCount = Math.round(batchSize / portionWeight);

        // Update UI Outputs
        document.getElementById('calcTotalFiber').innerText = totalFiber + 'g';
        document.getElementById('calcRS2').innerText = rs2 + 'g';
        document.getElementById('calcGI').innerText = gi;
        document.getElementById('calcButyrate').innerText = butyrate + '/10';
        document.getElementById('displayYield').innerText = `Yield: ~${yieldCount} baked servings`;

        // Update Insights
        document.getElementById('insightTemp').innerText = temp + '°C';
        document.getElementById('insightInulin').innerText = inulin + '%';
        document.getElementById('insightRS2').innerText = rs2 + 'g/portion';
    }

    document.getElementById('sliderGBF')?.addEventListener('input', recalculateRS2Engine);
    document.getElementById('sliderInulin')?.addEventListener('input', recalculateRS2Engine);
    document.getElementById('sliderTemp')?.addEventListener('input', recalculateRS2Engine);
    document.getElementById('inputBatchSize')?.addEventListener('input', recalculateRS2Engine);
    document.getElementById('inputPortionWeight')?.addEventListener('input', recalculateRS2Engine);

    // 2. "Seed into Formulation" Trigger: Pre-fills calculated values & opens modal
    function seedIntoFormulationModal() {
        recalculateRS2Engine();

        const gbf = document.getElementById('sliderGBF').value;
        const inulin = document.getElementById('sliderInulin').value;
        const temp = document.getElementById('sliderTemp').value;
        const fiber = parseFloat(document.getElementById('calcTotalFiber').innerText);
        const rs2 = parseFloat(document.getElementById('calcRS2').innerText);
        const gi = parseInt(document.getElementById('calcGI').innerText);
        const portion = document.getElementById('inputPortionWeight').value;

        // Auto Pre-fill Form with Calculator Output
        document.getElementById('monoGBF').value = gbf;
        document.getElementById('monoInulin').value = inulin;
        document.getElementById('monoTemp').value = temp;
        document.getElementById('monoFiber').value = fiber;
        document.getElementById('monoRS2').value = rs2;
        document.getElementById('monoGI').value = gi;
        document.getElementById('monoServing').value = `1 Serving (${portion}g)`;
        document.getElementById('monoTagline').value = `${gbf}% GBF composite flour blend with ${rs2}g active RS2`;
        document.getElementById('monoBatchCode').value = `NB-${new Date().getFullYear()}-${Math.floor(1000 + Math.random() * 9000)}`;

        // Open Modal
        document.getElementById('monographBuilderModal')?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeMonographModal() {
        document.getElementById('monographBuilderModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // 3. Save Monograph via AJAX
    document.getElementById('monographBuilderForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('submitMonographBtn');
        btn.disabled = true;
        btn.innerText = 'Publishing Monograph...';

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value;

        const formData = new FormData(this);

        try {
            const res = await fetch("{{ route('admin.monographs.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json();
            if (res.ok && data.success) {
                if (typeof showToast === 'function') {
                    showToast('success', 'Published!', data.message);
                } else if (typeof showSensoryToast === 'function') {
                    showSensoryToast('success', 'Published!', data.message);
                } else {
                    alert('✓ ' + data.message);
                }
                closeMonographModal();
            } else {
                alert('Validation error: ' + (data.message || 'Please check inputs.'));
            }
        } catch (err) {
            console.error(err);
            alert('Server error saving monograph.');
        } finally {
            btn.disabled = false;
            btn.innerText = 'Save & Publish Monograph';
        }
    });

    document.addEventListener('DOMContentLoaded', recalculateRS2Engine);
</script>