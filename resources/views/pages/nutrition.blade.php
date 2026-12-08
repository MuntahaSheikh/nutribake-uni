@extends('layouts.app')

@section('title', 'NutriBake — Nutrition Specifications & Formulations')
@section('meta_description', 'Explore nutrition specifications, dietary fibre estimates, and ingredient profiles for NutriBake formulations.')

@php
// Database query fallback: real products from DB only
if (!isset($products)) {
    $products = \App\Models\Product::where('status', 'Approved')->orWhereNull('status')->get();
}
$first = $products->first();
@endphp

@section('content')
<div class="py-8 sm:py-16 px-4 sm:px-8 lg:px-12 max-w-7xl mx-auto space-y-8 sm:space-y-10 pb-28 lg:pb-16">

    <!-- 1. Header -->
    <section class="max-w-3xl space-y-3">
        <span class="text-[11px] uppercase tracking-wider font-semibold text-[#5E7252] block">Pilot Formulation Specifications</span>
        <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-[#3D261E] tracking-tight leading-[1.04] break-words">
            Nutritional <span class="italic text-[#C97D36]">Specifications</span>.
        </h1>
        <p class="text-sm sm:text-[15px] text-[#2A1F1B]/80 leading-[1.7] pt-1">
            Preliminary macronutrient, dietary fibre, and ingredient composition estimates for our pilot bakery formulations.
        </p>
    </section>

    @if($products->isEmpty())
    <!-- ================= EMPTY STATE: NO NUTRITION FOUND ================= -->
    <div class="text-center py-20 sm:py-28 bg-white rounded-3xl border border-[#E8DDCF] shadow-sm space-y-4 max-w-xl mx-auto my-8 p-6">
        <div class="w-16 h-16 rounded-full bg-[#FAF0E4] border border-[#EAD2B9] text-[#C97D36] flex items-center justify-center mx-auto text-2xl shadow-xs">
            🔬
        </div>
        <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E]">No Nutrition Specifications Found</h2>
        <p class="text-xs sm:text-sm text-[#2A1F1B]/70 max-w-md mx-auto leading-relaxed">
            There are currently no active product formulations available in the database. Please add products through the Admin Portal to view their specifications.
        </p>
        <div class="pt-3">
            <a href="{{ route('admin') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full shadow-sm transition-all">
                <span>Go to Admin Portal</span>
                <span>→</span>
            </a>
        </div>
    </div>
    @else
    <!-- 2. MODERN & HIGH-VISIBILITY FORMULATION SWITCHER DOCK -->
    <section class="bg-white/95 backdrop-blur-md border border-[#DFD0BC] rounded-3xl p-4 sm:p-6 shadow-[0_10px_30px_rgba(61,38,30,0.06)] space-y-4" aria-label="Formulation selector">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#E8DDCF]/80">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-[#FAF0E4] border border-[#EAD2B9] text-[#C97D36] flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                    </svg>
                </span>
                <div>
                    <h2 class="font-serif text-base sm:text-lg text-[#3D261E] font-medium leading-tight">Choose a Formulation</h2>
                    <p class="text-[11px] text-[#2A1F1B]/60">Select any treat below to inspect its nutrition &amp; ingredients</p>
                </div>
            </div>
            <span class="text-[11px] font-semibold text-[#5E7252] bg-[#EEF3EB] border border-[#D4E0CD] px-3 py-1 rounded-full self-start sm:self-auto">
                {{ $products->count() }} {{ $products->count() === 1 ? 'Formulation' : 'Formulations' }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="formulationButtonContainer">
            @foreach($products as $index => $prod)
            <button type="button"
                onclick="selectNutritionProduct({{ $prod->id }})"
                id="btn-nutri-{{ $prod->id }}"
                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                class="nutri-switch-btn group flex items-center justify-between gap-3 p-3 rounded-2xl border-2 text-left transition-all duration-200 cursor-pointer {{ $index === 0 ? 'bg-[#3D261E] text-white border-[#3D261E] shadow-md ring-4 ring-[#C97D36]/15' : 'bg-[#FAF7F2] hover:bg-white text-[#3D261E] border-[#E5D4C0] hover:border-[#C97D36]/70 hover:shadow-sm' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <img
                        src="{{ asset($prod->image) }}"
                        alt="{{ $prod->name }}"
                        class="w-12 h-12 rounded-xl object-cover shrink-0 border border-[#E8DDCF]/60 bg-[#EFE6D8]"
                        onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                    <div class="min-w-0">
                        <span class="nutri-btn-title font-serif text-sm sm:text-[15px] font-medium block truncate {{ $index === 0 ? 'text-white' : 'text-[#3D261E]' }}">
                            {{ $prod->name }}
                        </span>
                        <span class="nutri-btn-meta text-[11px] font-medium block truncate mt-0.5 {{ $index === 0 ? 'text-[#EAD2B9]' : 'text-[#2A1F1B]/65' }}">
                            ~{{ $prod->calories }} kcal · {{ $prod->dietary_fiber }}g fibre · PKR {{ number_format($prod->price, 0) }}
                        </span>
                    </div>
                </div>
                <span class="nutri-btn-indicator w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all {{ $index === 0 ? 'bg-[#C97D36] text-white' : 'bg-white border border-[#E5D4C0] text-[#3D261E]/50 group-hover:border-[#C97D36] group-hover:text-[#C97D36]' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </span>
            </button>
            @endforeach
        </div>
    </section>

    <!-- 3. Grid: Left Spec Table & Right Photography + Ingredients -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 lg:gap-14 items-start">

        <!-- ================= LEFT COLUMN: NUTRITION SPECIFICATIONS BOX ================= -->
        <section class="lg:col-span-6 space-y-6">
            <div class="border-2 border-[#3D261E] p-5 sm:p-8 space-y-5 bg-[#FAF5ED] rounded-3xl shadow-sm">
                <!-- Title & Batch Label -->
                <div class="space-y-1 pb-4 border-b-8 border-[#3D261E]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Pilot Formulation Estimate</span>
                        <span id="spec-batch-badge" class="font-mono text-[10px] font-bold text-[#C97D36] bg-[#FAF0E4] border border-[#EAD2B9] px-2.5 py-0.5 rounded-full capitalize">
                            {{ $first->status ?? 'Approved' }}
                        </span>
                    </div>
                    <h2 id="spec-name" class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight">
                        {{ $first->name }}
                    </h2>
                    <p id="spec-desc" class="text-xs sm:text-[13px] text-[#2A1F1B]/75 leading-relaxed">
                        {{ $first->description ?? $first->tagline }}
                    </p>
                </div>

                <!-- Serving Size -->
                <div class="flex justify-between items-baseline py-2.5 border-b border-[#3D261E]/20 text-xs">
                    <span class="font-mono text-[11px] uppercase font-bold text-[#3D261E]">Serving Size</span>
                    <span id="spec-serving" class="font-mono text-xs font-semibold text-[#3D261E]">
                        {{ $first->serving_size ?? '1 Serving' }}
                    </span>
                </div>

                <!-- Calories -->
                <div class="flex justify-between items-baseline py-3 border-b-4 border-[#3D261E]">
                    <span class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E]">Calories (est.)</span>
                    <span id="spec-calories" class="font-mono text-3xl sm:text-4xl font-bold text-[#3D261E]">
                        {{ $first->calories }}
                    </span>
                </div>

                <!-- Macro Breakdown Table -->
                <div class="divide-y divide-[#3D261E]/15 text-xs text-[#2A1F1B]">
                    <div class="py-2.5 flex justify-between items-center font-medium bg-[#3D261E]/5 px-3 -mx-3 rounded-lg">
                        <span class="text-[#5E7252] font-bold text-[12.5px]">Estimated Dietary Fibre</span>
                        <span id="spec-fiber" class="font-mono font-bold text-sm text-[#5E7252]">
                            {{ $first->dietary_fiber }}g
                        </span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="font-medium text-[12.5px]">Resistant Starch / Prebiotic Est.</span>
                        <span id="spec-rs2" class="font-mono font-bold text-[#C97D36]">
                            {{ $first->rs2_starch }}g
                        </span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center pl-4 text-[#2A1F1B]/80">
                        <span class="text-[12px]">Total Sugars (est.)</span>
                        <span id="spec-sugars" class="font-mono">{{ $first->sugars }}g</span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="font-medium text-[12.5px]">Protein (est.)</span>
                        <span id="spec-protein" class="font-mono font-semibold text-[#3D261E]">{{ $first->protein }}g</span>
                    </div>
                </div>

                <p class="pt-2 font-mono text-[9.5px] text-[#2A1F1B]/65 leading-relaxed border-t border-[#3D261E]/20 uppercase">
                    Nutritional values are preliminary estimates based on standard ingredient composition. They are not laboratory-verified results.
                </p>

                <!-- PURCHASE SECTION -->
                <div class="pt-5 border-t-2 border-[#3D261E] space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#3D261E] font-mono uppercase">Quantity:</span>
                            <div class="flex items-center bg-white border border-[#3D261E]/30 rounded-full p-1 shadow-2xs">
                                <button type="button" onclick="changeNutriQty(-1)" class="w-7 h-7 flex items-center justify-center rounded-full text-base font-bold bg-[#FAF7F2] text-[#3D261E] hover:bg-[#FAF0E4] cursor-pointer transition-colors">-</button>
                                <span class="nutri-qty-display font-mono text-sm font-bold px-3 min-w-[28px] text-center">1</span>
                                <button type="button" onclick="changeNutriQty(1)" class="w-7 h-7 flex items-center justify-center rounded-full text-base font-bold bg-[#FAF7F2] text-[#3D261E] hover:bg-[#FAF0E4] cursor-pointer transition-colors">+</button>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="text-[10px] uppercase font-mono font-bold text-[#5E7252] block">Formulation Price</span>
                            <span class="spec-price-display font-serif text-2xl sm:text-3xl font-bold text-[#3D261E]">
                                PKR {{ number_format($first->price, 0) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <button type="button" onclick="handleAddToCart(false)" class="w-full py-3.5 px-5 rounded-full border-2 border-[#3D261E] bg-white hover:bg-[#FAF0E4] text-[#3D261E] text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all cursor-pointer shadow-xs active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                                <path d="M3 6h18"></path>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                            <span>Add to Cart</span>
                        </button>

                        <button type="button" onclick="handleAddToCart(true)" class="w-full py-3.5 px-5 rounded-full bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-md cursor-pointer active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Buy Now</span>
                        </button>
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-[#5E7252] pt-1 font-medium font-mono">
                        <span>✓ Food-Grade Packaging</span>
                        <span>✓ Self-Pickup Ready</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= RIGHT COLUMN: PHOTOGRAPHY & INGREDIENTS ================= -->
        <section class="lg:col-span-6 space-y-8">
            <div class="aspect-[16/10] overflow-hidden bg-[#EFE6D8] border border-[#3D261E]/15 rounded-3xl shadow-sm relative group">
                <img id="spec-image" alt="{{ $first->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ asset($first->image) }}" onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-[#E8DDCF] shadow-sm font-mono text-xs font-bold text-[#3D261E]">
                    Pilot Batch
                </div>
                <div class="absolute top-3 right-3 bg-[#C97D36] text-white px-3 py-1 rounded-full shadow-md font-mono text-xs font-bold">
                    <span class="spec-price-display">PKR {{ number_format($first->price, 0) }}</span>
                </div>
            </div>

            @php
            $rawIngredients = trim((string) ($first->ingredients ?? ''));
            $ingredientItems = $rawIngredients !== ''
                ? array_values(array_filter(array_map('trim', preg_split('/,(?![^(]*\))/', $rawIngredients))))
                : [];

            $rawAllergens = trim((string) ($first->allergens ?? ''));
            $allergenItems = $rawAllergens !== ''
                ? array_values(array_filter(array_map('trim', preg_split('/(?:,|;)(?![^(]*\))/', $rawAllergens))))
                : [];
            @endphp

            <!-- Ingredients & Allergens (Modern Editorial Cards) -->
            <div class="space-y-4">
                <div class="space-y-1">
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-[#5E7252] block">Formulation Breakdown</span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E]">Ingredients &amp; Allergens</h3>
                </div>

                <div class="space-y-3.5">
                    <!-- Card 1: Ingredients List -->
                    <div class="p-5 sm:p-6 bg-white border border-[#E8DDCF] rounded-3xl shadow-[0_6px_24px_rgba(61,38,30,0.04)] space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-[#EEF3EB] text-[#5E7252] flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                                    </svg>
                                </span>
                                <div>
                                    <h4 class="font-serif text-base font-medium text-[#3D261E] leading-tight">Ingredients List</h4>
                                    <p class="text-[11px] text-[#2A1F1B]/55">Core formulation components</p>
                                </div>
                            </div>
                            <span id="spec-ingredients-count" class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[#FAF7F2] text-[#3D261E] border border-[#E8DDCF]">
                                {{ count($ingredientItems) }} {{ count($ingredientItems) === 1 ? 'item' : 'items' }}
                            </span>
                        </div>

                        <div id="spec-ingredients" class="flex flex-wrap gap-2">
                            @forelse($ingredientItems as $ing)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FAF7F2] border border-[#E8DDCF] text-xs font-medium text-[#3D261E]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#5E7252] shrink-0"></span>
                                <span>{{ $ing }}</span>
                            </span>
                            @empty
                            <span class="text-xs text-[#2A1F1B]/60">No ingredients specified.</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Card 2: Allergen Notice -->
                    <div class="p-5 sm:p-6 bg-gradient-to-br from-[#FFF9F3] to-[#FDF2E9] border border-[#EAD2B9] rounded-3xl shadow-[0_6px_24px_rgba(61,38,30,0.03)] space-y-3.5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-white border border-[#EAD2B9] text-[#A96345] flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                        <path d="M12 8v4" />
                                        <path d="M12 16h.01" />
                                    </svg>
                                </span>
                                <div>
                                    <h4 class="font-serif text-base font-medium text-[#3D261E] leading-tight">Allergen Notice</h4>
                                    <p class="text-[11px] text-[#A96345] font-medium">Dietary &amp; sensitivity advisory</p>
                                </div>
                            </div>
                        </div>

                        <div id="spec-allergens" class="flex flex-wrap gap-2">
                            @forelse($allergenItems as $alg)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-[#E6C5A8] text-xs font-semibold text-[#A96345] shadow-2xs">
                                <span>{{ $alg }}</span>
                            </span>
                            @empty
                            <span class="text-xs text-[#2A1F1B]/75">None disclosed. Check ingredient labels for possible cross-contamination.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documentation Note -->
            <div class="border-t border-[#3A2721]/15 pt-6 space-y-2">
                <span class="font-mono text-[10.5px] uppercase tracking-wider font-bold text-[#A96345] block">Storage &amp; Shelf-Life Note</span>
                <p class="text-xs sm:text-[13.5px] text-[#2A1F1B]/80 leading-relaxed">
                    Store cooled baked items in clean, airtight food-grade packaging away from humidity and direct sunlight. Shelf life is not yet formally established and requires stability testing during storage.
                </p>
            </div>
        </section>
    </div>

    <!-- ================= MOBILE FIXED BOTTOM ACTION BAR ================= -->
    <div class="lg:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-[#E8DDCF] p-3 z-40 shadow-2xl flex items-center justify-between gap-3">
        <div class="min-w-0">
            <span id="mobileBarName" class="font-serif text-xs font-semibold text-[#3D261E] block truncate">{{ $first->name }}</span>
            <span class="spec-price-display font-mono text-xs font-bold text-[#C97D36]">PKR {{ number_format($first->price, 0) }}</span>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" onclick="handleAddToCart(false)" class="py-2.5 px-3.5 rounded-full border border-[#3D261E] bg-white text-[#3D261E] text-xs font-bold cursor-pointer">
                + Cart
            </button>
            <button type="button" onclick="handleAddToCart(true)" class="py-2.5 px-4 rounded-full bg-[#3D261E] text-white text-xs font-bold shadow-sm cursor-pointer">
                Buy Now
            </button>
        </div>
    </div>
    @endif

</div>

<script>
    const nutritionProducts = @json($products);
    let selectedProduct = (nutritionProducts && nutritionProducts.length > 0) ? nutritionProducts[0] : null;
    let currentQty = 1;

    function escapeHtmlNutri(str) {
        const div = document.createElement('div');
        div.textContent = String(str ?? '');
        return div.innerHTML;
    }

    function renderIngredientsAndAllergens(ingredientsStr, allergensStr) {
        const ingContainer = document.getElementById('spec-ingredients');
        const ingCount = document.getElementById('spec-ingredients-count');
        const algContainer = document.getElementById('spec-allergens');

        const ingList = String(ingredientsStr || '')
            .split(/,(?![^(]*\))/)
            .map(s => s.trim())
            .filter(Boolean);

        if (ingCount) {
            ingCount.textContent = `${ingList.length} ${ingList.length === 1 ? 'item' : 'items'}`;
        }

        if (ingContainer) {
            if (ingList.length === 0) {
                ingContainer.innerHTML = `<span class="text-xs text-[#2A1F1B]/60">No ingredients specified.</span>`;
            } else {
                ingContainer.innerHTML = ingList.map(ing => `
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FAF7F2] border border-[#E8DDCF] text-xs font-medium text-[#3D261E]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#5E7252] shrink-0"></span>
                        <span>${escapeHtmlNutri(ing)}</span>
                    </span>
                `).join('');
            }
        }

        const algList = String(allergensStr || '')
            .split(/(?:,|;)(?![^(]*\))/)
            .map(s => s.trim())
            .filter(Boolean);

        if (algContainer) {
            if (algList.length === 0) {
                algContainer.innerHTML = `<span class="text-xs text-[#2A1F1B]/75">None disclosed. Check ingredient labels for possible cross-contamination.</span>`;
            } else {
                algContainer.innerHTML = algList.map(alg => `
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-[#E6C5A8] text-xs font-semibold text-[#A96345] shadow-2xs">
                        <span>${escapeHtmlNutri(alg)}</span>
                    </span>
                `).join('');
            }
        }
    }

    window.changeNutriQty = function(delta) {
        currentQty = Math.max(1, currentQty + delta);
        document.querySelectorAll('.nutri-qty-display').forEach(el => el.textContent = currentQty);

        if (selectedProduct) {
            const unitPrice = parseFloat(selectedProduct.price) || 0;
            const total = unitPrice * currentQty;
            document.querySelectorAll('.spec-price-display').forEach(el => {
                el.textContent = `PKR ${total.toFixed(0)}`;
            });
        }
    };

    function selectNutritionProduct(id) {
        if (!nutritionProducts || nutritionProducts.length === 0) return;
        selectedProduct = nutritionProducts.find(p => p.id == id) || nutritionProducts[0];
        if (!selectedProduct) return;

        currentQty = 1;
        document.querySelectorAll('.nutri-qty-display').forEach(el => el.textContent = 1);

        document.querySelectorAll('.nutri-switch-btn').forEach(btn => {
            const isActive = btn.id === `btn-nutri-${id}`;
            btn.setAttribute('aria-pressed', String(isActive));
            btn.className = isActive
                ? 'nutri-switch-btn group flex items-center justify-between gap-3 p-3 rounded-2xl border-2 text-left transition-all duration-200 cursor-pointer bg-[#3D261E] text-white border-[#3D261E] shadow-md ring-4 ring-[#C97D36]/15'
                : 'nutri-switch-btn group flex items-center justify-between gap-3 p-3 rounded-2xl border-2 text-left transition-all duration-200 cursor-pointer bg-[#FAF7F2] hover:bg-white text-[#3D261E] border-[#E5D4C0] hover:border-[#C97D36]/70 hover:shadow-sm';

            const title = btn.querySelector('.nutri-btn-title');
            const meta = btn.querySelector('.nutri-btn-meta');
            const indicator = btn.querySelector('.nutri-btn-indicator');

            if (title) {
                title.className = isActive
                    ? 'nutri-btn-title font-serif text-sm sm:text-[15px] font-medium block truncate text-white'
                    : 'nutri-btn-title font-serif text-sm sm:text-[15px] font-medium block truncate text-[#3D261E]';
            }
            if (meta) {
                meta.className = isActive
                    ? 'nutri-btn-meta text-[11px] font-medium block truncate mt-0.5 text-[#EAD2B9]'
                    : 'nutri-btn-meta text-[11px] font-medium block truncate mt-0.5 text-[#2A1F1B]/65';
            }
            if (indicator) {
                indicator.className = isActive
                    ? 'nutri-btn-indicator w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all bg-[#C97D36] text-white'
                    : 'nutri-btn-indicator w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all bg-white border border-[#E5D4C0] text-[#3D261E]/50 group-hover:border-[#C97D36] group-hover:text-[#C97D36]';
            }
        });

        document.getElementById('spec-name').textContent = selectedProduct.name;
        document.getElementById('spec-desc').textContent = selectedProduct.description || selectedProduct.tagline || '';
        document.getElementById('spec-serving').textContent = selectedProduct.serving_size || '1 Serving';
        document.getElementById('spec-calories').textContent = selectedProduct.calories || 0;
        document.getElementById('spec-fiber').textContent = (selectedProduct.dietary_fiber || 0) + 'g';
        document.getElementById('spec-rs2').textContent = (selectedProduct.rs2_starch || 0) + 'g';
        document.getElementById('spec-protein').textContent = (selectedProduct.protein || 0) + 'g';
        document.getElementById('spec-sugars').textContent = (selectedProduct.sugars || 0) + 'g';
        document.getElementById('spec-batch-badge').textContent = selectedProduct.status || 'Approved';

        const price = parseFloat(selectedProduct.price) || 0;
        document.querySelectorAll('.spec-price-display').forEach(el => {
            el.textContent = `PKR ${price.toFixed(0)}`;
        });

        const mobileName = document.getElementById('mobileBarName');
        if (mobileName) mobileName.textContent = selectedProduct.name;

        const imgEl = document.getElementById('spec-image');
        if (imgEl && selectedProduct.image) {
            imgEl.src = selectedProduct.image.startsWith('http') ? selectedProduct.image : '/' + selectedProduct.image.replace(/^\//, '');
        }

        renderIngredientsAndAllergens(selectedProduct.ingredients, selectedProduct.allergens);
    }

    window.handleAddToCart = function(openDrawer = false) {
        if (!selectedProduct) return;

        const payload = {
            id: selectedProduct.id,
            name: selectedProduct.name,
            price: selectedProduct.price,
            image: selectedProduct.image ? (selectedProduct.image.startsWith('http') ? selectedProduct.image : '/' + selectedProduct.image.replace(/^\//, '')) : '/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp',
            fiber: selectedProduct.dietary_fiber
        };

        if (typeof window.addToCart === 'function') {
            for (let i = 0; i < currentQty; i++) {
                window.addToCart(payload, (i === currentQty - 1) && openDrawer);
            }
        } else {
            let cart = JSON.parse(localStorage.getItem('nutribake_cart') || '[]');
            const existing = cart.find(i => i.id == payload.id);
            if (existing) {
                existing.quantity += currentQty;
            } else {
                cart.push({
                    ...payload,
                    quantity: currentQty
                });
            }
            localStorage.setItem('nutribake_cart', JSON.stringify(cart));

            const badge = document.getElementById('navCartBadge');
            if (badge) {
                const total = cart.reduce((a, b) => a + b.quantity, 0);
                badge.textContent = total;
                badge.style.display = 'flex';
            }

            if (typeof toggleCartDrawer === 'function' && openDrawer) {
                toggleCartDrawer();
            } else {
                alert(`✓ ${currentQty}x ${payload.name} added to your basket!`);
            }
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const prodParam = urlParams.get('product');

        if (prodParam && nutritionProducts && nutritionProducts.length > 0) {
            const found = nutritionProducts.find(p => p.name.toLowerCase() === prodParam.toLowerCase());
            if (found) {
                selectNutritionProduct(found.id);
            }
        }
    });
</script>
@endsection