@extends('layouts.app')

@section('title', 'Personalized Recommendations | NutriBake')
@section('meta_description', 'Discover NutriBake pilot formulations matched to your dietary preferences, portion goals, and activity level.')

@push('styles')
<style>
  .choice-btn[aria-pressed="true"] {
    background: #3D261E;
    color: #FAF5ED;
    border-color: #3D261E;
  }

  .activity-btn[aria-pressed="true"] {
    border-color: #3D261E;
    background: rgba(61, 38, 30, .05);
    box-shadow: inset 0 0 0 1px #3D261E;
  }

  .check-option:has(input:checked) {
    border-color: #A96345;
    background: rgba(169, 99, 69, .07);
  }

  .step-label.active {
    color: #A96345;
    font-weight: 700;
  }

  .step-label.done {
    color: #5E7252;
  }
</style>
@endpush

@php
    if (!isset($products) || $products->isEmpty()) {
        $products = \App\Models\Product::where('status', 'Approved')->orWhereNull('status')->get();
        if ($products->isEmpty()) {
            $products = \App\Models\Product::all();
        }
    }

    // Dynamic Database Products Mapping with Accurate Allergen & Suitability Matrix
    $dbProducts = $products->map(function ($p) {
        $allergenText = strtolower($p->allergens ?? '');
        $ingredientsText = strtolower($p->ingredients ?? '');
        $combined = $allergenText . ' ' . $ingredientsText;

        $allergens = [];
        if (str_contains($combined, 'almond') || str_contains($combined, 'walnut') || str_contains($combined, 'tree nut')) {
            $allergens[] = 'nuts';
        }
        if (str_contains($combined, 'milk') || str_contains($combined, 'butter') || str_contains($combined, 'dairy') || str_contains($combined, 'ghee')) {
            $allergens[] = 'dairy';
        }
        if (str_contains($combined, 'egg')) {
            $allergens[] = 'eggs';
        }
        if (str_contains($combined, 'coconut')) {
            $allergens[] = 'coconut';
        }

        // Only flag gluten if wheat/semolina/all-purpose flour is actually present
        $hasGluten = str_contains($combined, 'semolina')
            || str_contains($combined, 'all-purpose flour')
            || (str_contains($allergenText, 'wheat') && !str_contains($allergenText, 'wheat-free'))
            || (str_contains($allergenText, 'gluten') && !str_contains($allergenText, 'gluten-free'));
        if ($hasGluten) {
            $allergens[] = 'gluten';
        }

        return [
            'id'             => $p->id,
            'name'           => $p->name,
            'category'       => $p->category,
            'price'          => (float) $p->price,
            'serving'        => $p->serving_size ?? '1 Serving',
            'calories'       => (float) $p->calories,
            'fiber'          => (float) $p->dietary_fiber,
            'protein'        => (float) ($p->protein ?? 0),
            'sugar'          => (float) ($p->sugars ?? 0),
            'image'          => asset($p->image ?: 'assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'),
            'note'           => $p->description ?: ($p->tagline ?: 'Pilot bakery formulation based on standard ingredient composition.'),
            'allergens_text' => $p->allergens ?: 'Check ingredient labels for allergens.',
            'allergens'      => array_values(array_unique($allergens)),
        ];
    });
@endphp

@section('content')
<div class="py-9 sm:py-16 px-4 sm:px-8 lg:px-12 max-w-4xl mx-auto w-full space-y-8 sm:space-y-12">

  <!-- Title & Intro Header -->
  <section class="max-w-2xl space-y-3">
    <span class="font-display text-[10px] sm:text-[11px] uppercase tracking-[0.2em] font-semibold text-[#5E7252] block">Diet &amp; Product Recommendations</span>
    <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-[#3D261E] tracking-tight leading-[1.04]">
      Find a bake that <span class="italic text-[#C97D36]">fits you</span>.
    </h1>
    <p class="text-sm sm:text-[15px] text-[#29211E]/80 leading-[1.8] pt-1">
      Recommendations are matched by portion size, estimated nutritional composition, ingredient profile, allergens, and your dietary preferences.
    </p>
  </section>

  <!-- Progress Step Tracker -->
  <div class="border-t border-b border-[#3D261E]/15 py-3 sm:py-4 overflow-x-auto no-scrollbar">
    <div class="flex items-center justify-between font-mono text-[9px] sm:text-[10px] uppercase tracking-wider min-w-[300px] gap-3">
      <span class="step-label active" data-step-label="0">01 • Profile</span>
      <span class="step-label text-[#29211E]/45" data-step-label="1">02 • Preferences</span>
      <span class="step-label text-[#29211E]/45" data-step-label="2">03 • Focus</span>
      <span class="step-label text-[#29211E]/45" data-step-label="3">04 • Your Match</span>
    </div>
    <div class="mt-3 h-1.5 rounded-full bg-[#E5D4C0] overflow-hidden">
      <div id="progress-bar" class="h-full bg-[#A96345] transition-all duration-300" style="width:25%"></div>
    </div>
  </div>

  <!-- Multi-Step Recommendation Wizard Form -->
  <form id="recommendation-form" class="space-y-8" onsubmit="return false;">

    <!-- Inline Validation Message -->
    <div id="wizardStepError" class="hidden p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-medium"></div>

    <!-- STEP 1: Profile (Age & Activity) -->
    <section class="wizard-step space-y-8" data-step="0">
      <div class="space-y-3">
        <label class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Age Range *</label>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <button type="button" class="choice-btn age-btn rounded-2xl border border-[#3D261E]/20 py-3.5 px-4 text-xs font-mono uppercase tracking-wider hover:border-[#3D261E] transition-colors cursor-pointer" aria-pressed="false" data-value="13–19">13 – 19</button>
          <button type="button" class="choice-btn age-btn rounded-2xl border border-[#3D261E]/20 py-3.5 px-4 text-xs font-mono uppercase tracking-wider hover:border-[#3D261E] transition-colors cursor-pointer" aria-pressed="false" data-value="20–35">20 – 35</button>
          <button type="button" class="choice-btn age-btn rounded-2xl border border-[#3D261E]/20 py-3.5 px-4 text-xs font-mono uppercase tracking-wider hover:border-[#3D261E] transition-colors cursor-pointer" aria-pressed="false" data-value="36–55">36 – 55</button>
          <button type="button" class="choice-btn age-btn rounded-2xl border border-[#3D261E]/20 py-3.5 px-4 text-xs font-mono uppercase tracking-wider hover:border-[#3D261E] transition-colors cursor-pointer" aria-pressed="false" data-value="55+">55+</button>
        </div>
      </div>

      <div class="space-y-3">
        <label class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Daily Activity &amp; Portion Preference *</label>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <button type="button" class="activity-btn rounded-2xl border border-[#3D261E]/15 p-5 text-left hover:border-[#3D261E]/40 transition-colors bg-white/50 cursor-pointer" aria-pressed="false" data-value="light">
            <span class="font-serif text-lg text-[#3D261E] block font-medium">Light / Portion-Controlled</span>
            <span class="text-xs sm:text-[13px] text-[#29211E]/75 mt-1 block leading-[1.7]">Smaller serving sizes (15 g–20 g) with moderate calories per portion.</span>
          </button>
          <button type="button" class="activity-btn rounded-2xl border border-[#3D261E]/15 p-5 text-left hover:border-[#3D261E]/40 transition-colors bg-white/50 cursor-pointer" aria-pressed="false" data-value="moderate">
            <span class="font-serif text-lg text-[#3D261E] block font-medium">Moderate Daily Routine</span>
            <span class="text-xs sm:text-[13px] text-[#29211E]/75 mt-1 block leading-[1.7]">Balanced snack options combining dietary fibre and plant or bakery energy.</span>
          </button>
          <button type="button" class="activity-btn rounded-2xl border border-[#3D261E]/15 p-5 text-left hover:border-[#3D261E]/40 transition-colors bg-white/50 cursor-pointer" aria-pressed="false" data-value="athletic">
            <span class="font-serif text-lg text-[#3D261E] block font-medium">Active / Higher Energy</span>
            <span class="text-xs sm:text-[13px] text-[#29211E]/75 mt-1 block leading-[1.7]">Higher carbohydrate, healthy fat, and protein density per serving.</span>
          </button>
        </div>
      </div>
    </section>

    <!-- STEP 2: Dietary Preferences & Allergen Screening -->
    <section class="wizard-step space-y-8" data-step="1" hidden>
      <div class="space-y-3">
        <label class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Dietary Suitability &amp; Allergen Filters</label>
        <p class="text-sm leading-relaxed text-[#29211E]/70">Select any dietary requirements or allergens to avoid so we only match compatible bakes.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="checkbox" name="diet" value="vegetarian" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Vegetarian</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">All three pilot formulations are vegetarian-friendly.</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="checkbox" name="diet" value="dairy-free" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Dairy-free (No milk / butter)</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Excludes Cocolina Cookies and Banana Flour Cupcakes.</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="checkbox" name="diet" value="egg-free" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Egg-free</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Filters out formulations containing eggs (cupcakes).</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="checkbox" name="diet" value="gluten-aware" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Avoid wheat / semolina</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Excludes semolina cookies and prioritizes wheat-free ingredients.</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="checkbox" name="diet" value="nut-aware" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Tree-nut allergy (Almonds / Walnuts)</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Excludes NutriBalls containing almonds and walnuts.</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="checkbox" name="diet" value="lower-sugar" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Moderate / Lower Sugar per Serving</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Favors smaller-portion items with lower total sugar grams.</span>
            </span>
          </label>
        </div>
        <p class="text-[11px] leading-relaxed text-[#A96345]">
          Note: Always verify ingredient labels for possible cross-contamination. Banana flour cupcakes are only gluten-free if certified gluten-free banana flour is sourced and cross-contamination is controlled.
        </p>
      </div>
    </section>

    <!-- STEP 3: Primary Nutrition Focus -->
    <section class="wizard-step space-y-8" data-step="2" hidden>
      <div class="space-y-3">
        <label class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Primary Nutrition Focus</label>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="radio" name="focus" value="fiber" checked class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Higher Dietary Fibre</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Prioritize higher estimated dietary fibre per serving (up to ~2 g).</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="radio" name="focus" value="protein" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Protein Contribution</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Prioritize higher estimated protein per serving (1.1 g–1.8 g).</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="radio" name="focus" value="lower-calorie" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Portion-Controlled Energy</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Favor lighter portion energy (73–82 kcal per serving).</span>
            </span>
          </label>

          <label class="check-option flex items-start gap-3 rounded-2xl border border-[#3D261E]/15 p-4 cursor-pointer transition-colors bg-white/50">
            <input type="radio" name="focus" value="energy" class="mt-1 accent-[#A96345]">
            <span>
              <span class="block text-sm font-semibold text-[#3D261E]">Bakery Treat &amp; Satiety</span>
              <span class="block text-xs text-[#29211E]/65 mt-1">Soft baked indulgence or sustained energy bite.</span>
            </span>
          </label>
        </div>
      </div>

      <div class="space-y-3">
        <label for="fiber-goal" class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Minimum Target Fibre (per single serving)</label>
        <div class="flex items-center gap-4">
          <input id="fiber-goal" type="range" min="0.5" max="2.0" step="0.1" value="0.8" class="w-full accent-[#A96345] cursor-pointer">
          <span id="fiber-goal-value" class="font-mono text-sm font-semibold text-[#A96345] min-w-[56px]">0.8 g</span>
        </div>
        <p class="text-xs text-[#29211E]/65 leading-relaxed">
          Matches estimated dietary fibre per serving across our pilot formulations (0.8 g to 2.0 g per serving).
        </p>
      </div>
    </section>

    <!-- STEP 4: Single Best-Matched Product Spotlight -->
    <section class="wizard-step space-y-6" data-step="3" hidden>
      <div class="space-y-2 text-center max-w-xl mx-auto">
        <span class="text-xs font-semibold uppercase tracking-widest text-[#5E7252] block">Your Personalized Match</span>
        <h2 class="font-serif text-2xl sm:text-4xl text-[#3D261E] font-normal">Recommended For You</h2>
        <p class="text-sm text-[#29211E]/70 leading-relaxed">Selected from our pilot formulations based on your preferences, portion focus, and allergen screening.</p>
      </div>

      <!-- Dynamically populated single matched spotlight card (never stretched) -->
      <div id="recommendation-results" class="w-full"></div>

      <!-- Mandatory Preliminary Estimate & Medical Disclaimer -->
      <div class="max-w-3xl mx-auto rounded-2xl bg-amber-50 border border-amber-200 p-4 sm:p-5 text-xs text-amber-950 leading-relaxed">
        <strong>Important Notice:</strong> Nutritional values shown are preliminary estimates based on standard ingredient composition and recipe quantities—they are <strong>not laboratory-verified results</strong> and do not constitute medical advice. None of these pilot formulations should be claimed as diabetic-friendly, low-calorie, or low-sugar without formal nutritional assessment.
      </div>

      <div class="max-w-3xl mx-auto flex items-center justify-between pt-2">
        <button type="button" id="start-over" class="text-xs font-semibold text-[#A96345] underline underline-offset-4 hover:text-[#3D261E] transition-colors cursor-pointer">← Retake Quiz</button>
        <a href="{{ route('products') }}" class="text-xs font-semibold text-[#3D261E] hover:text-[#C97D36] transition-colors">Explore All Bakes →</a>
      </div>
    </section>

    <!-- Navigation Buttons -->
    <div class="pt-4 flex items-center justify-between gap-3 border-t border-[#3D261E]/10">
      <button type="button" id="back-button" class="rounded-full px-5 py-3 border border-[#3D261E]/20 hover:border-[#3D261E] text-[#3D261E] text-[10px] sm:text-[11px] font-mono uppercase tracking-wider font-semibold transition-colors cursor-pointer" hidden>← Back</button>
      <span id="step-hint" class="text-[10px] sm:text-xs text-[#29211E]/50">Step 1 of 4 · Your profile</span>
      <button type="button" id="continue-button" class="ml-auto rounded-full px-6 sm:px-7 py-3 bg-[#3D261E] hover:bg-[#C97D36] text-[#FAF5ED] text-[10px] sm:text-[11px] font-mono uppercase tracking-wider font-semibold transition-colors flex items-center gap-2 shadow-sm cursor-pointer">
        Continue <span aria-hidden="true">→</span>
      </button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  (() => {
    const dbProductsRaw = @json($dbProducts);

    const fallbackProducts = [
      {
        id: 1,
        name: 'NutriBalls',
        price: 180,
        serving: '20 g (1 ball)',
        calories: 80,
        fiber: 1.8,
        protein: 1.7,
        sugar: 7.0,
        image: "{{ asset('assets/images/nutribake_nutriballs_1789159111855-CUMMIgFB.jpg') }}",
        note: 'Dates, almonds, walnuts, mixed seeds, and crushed coconut prepared without baking.',
        allergens_text: 'Tree nuts (almonds and walnuts); seeds depending on formulation.',
        allergens: ['nuts', 'coconut']
      },
      {
        id: 2,
        name: 'Cocolina Cookies',
        price: 150,
        serving: '15 g (1 cookie)',
        calories: 73,
        fiber: 0.8,
        protein: 1.1,
        sugar: 2.7,
        image: "{{ asset('assets/images/nutribake_cookies_1789159094420-DReMtL44.jpg') }}",
        note: 'Coconut and semolina-based cookie with cardamom aroma and a crisp, crumbly bite.',
        allergens_text: 'Wheat (gluten), Milk, Coconut.',
        allergens: ['gluten', 'dairy', 'coconut']
      },
      {
        id: 3,
        name: 'Banana Flour Cupcakes',
        price: 220,
        serving: '40 g (1 cupcake)',
        calories: 168,
        fiber: 0.8,
        protein: 1.8,
        sugar: 11.2,
        image: "{{ asset('assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp') }}",
        note: 'Soft vanilla cupcake formulation made with banana flour replacing conventional wheat flour.',
        allergens_text: 'Milk, Eggs (wheat-free only if certified banana flour is used).',
        allergens: ['dairy', 'eggs']
      }
    ];

    const products = (dbProductsRaw && dbProductsRaw.length > 0) ? dbProductsRaw : fallbackProducts;

    const steps = [...document.querySelectorAll('.wizard-step')];
    const labels = [...document.querySelectorAll('[data-step-label]')];
    const continueBtn = document.getElementById('continue-button');
    const backBtn = document.getElementById('back-button');
    const hint = document.getElementById('step-hint');
    const progress = document.getElementById('progress-bar');
    const fiberSlider = document.getElementById('fiber-goal');
    const fiberValue = document.getElementById('fiber-goal-value');
    const stepError = document.getElementById('wizardStepError');
    let currentStep = 0;

    const state = {
      age: '',
      activity: '',
      diets: [],
      focus: 'fiber',
      fiberGoal: 0.8
    };

    function escapeHtml(str) {
      const div = document.createElement('div');
      div.textContent = String(str ?? '');
      return div.innerHTML;
    }

    function hideError() {
      stepError?.classList.add('hidden');
    }

    function showError(msg) {
      if (!stepError) return;
      stepError.textContent = msg;
      stepError.classList.remove('hidden');
    }

    document.querySelectorAll('.age-btn').forEach(btn => btn.addEventListener('click', () => {
      document.querySelectorAll('.age-btn').forEach(b => b.setAttribute('aria-pressed', 'false'));
      btn.setAttribute('aria-pressed', 'true');
      state.age = btn.dataset.value;
      hideError();
    }));

    document.querySelectorAll('.activity-btn').forEach(btn => btn.addEventListener('click', () => {
      document.querySelectorAll('.activity-btn').forEach(b => b.setAttribute('aria-pressed', 'false'));
      btn.setAttribute('aria-pressed', 'true');
      state.activity = btn.dataset.value;
      hideError();
    }));

    fiberSlider?.addEventListener('input', () => {
      state.fiberGoal = Number(fiberSlider.value);
      fiberValue.textContent = state.fiberGoal.toFixed(1) + ' g';
    });

    function showStep(index) {
      currentStep = index;
      hideError();
      steps.forEach((step, i) => step.hidden = (i !== index));
      labels.forEach((label, i) => {
        label.classList.toggle('active', i === index);
        label.classList.toggle('done', i < index);
        label.classList.toggle('text-[#29211E]/45', i > index);
      });
      progress.style.width = ((index + 1) * 25) + '%';
      backBtn.hidden = (index === 0 || index === 3);
      continueBtn.hidden = (index === 3);
      hint.hidden = (index === 3);
      hint.textContent = [
        'Step 1 of 4 · Your profile',
        'Step 2 of 4 · Your preferences',
        'Step 3 of 4 · Your nutrition focus'
      ][index] || '';

      continueBtn.innerHTML = index === 2
        ? 'Find my match <span aria-hidden="true">→</span>'
        : 'Continue <span aria-hidden="true">→</span>';
    }

    function getBestMatch() {
      state.diets = [...document.querySelectorAll('input[name="diet"]:checked')].map(input => input.value);
      state.focus = document.querySelector('input[name="focus"]:checked')?.value || 'fiber';

      const scored = products.map(p => {
        let score = 0;
        const fiber = Number(p.fiber || 0);
        const protein = Number(p.protein || 0);
        const sugar = Number(p.sugar || 0);
        const calories = Number(p.calories || 0);
        const allergens = p.allergens || [];
        const conflicts = [];
        const matchReasons = [];

        if (state.focus === 'fiber') {
          score += fiber * 10;
          matchReasons.push('Fibre Focus');
        }
        if (state.focus === 'protein') {
          score += protein * 10;
          matchReasons.push('Protein Contribution');
        }
        if (state.focus === 'lower-calorie') {
          score += Math.max(0, (200 - calories)) / 8;
          matchReasons.push('Portion Energy');
        }
        if (state.focus === 'energy') {
          score += (calories / 25) + (protein * 2);
          matchReasons.push('Satiety & Energy');
        }

        if (state.activity === 'light') {
          score += Math.max(0, (200 - calories)) / 12;
        } else if (state.activity === 'moderate') {
          score += fiber * 3 + protein * 2;
        } else if (state.activity === 'athletic') {
          score += protein * 4 + calories / 30;
        }

        if (fiber >= state.fiberGoal) {
          score += 12;
          matchReasons.push(`Meets ${state.fiberGoal.toFixed(1)}g Fibre Target`);
        }

        if (state.diets.includes('lower-sugar')) {
          score += Math.max(0, 15 - sugar) * 1.5;
        }

        // Strict allergen / dietary suitability screening
        if (state.diets.includes('nut-aware') && allergens.includes('nuts')) conflicts.push('Contains tree nuts');
        if (state.diets.includes('dairy-free') && allergens.includes('dairy')) conflicts.push('Contains dairy');
        if (state.diets.includes('egg-free') && allergens.includes('eggs')) conflicts.push('Contains eggs');
        if (state.diets.includes('gluten-aware') && allergens.includes('gluten')) conflicts.push('Contains wheat / semolina');

        return { ...p, score, conflicts, matchReasons };
      });

      // Keep only compatible products with zero allergen/dietary conflicts
      const compatible = scored
        .filter(p => p.conflicts.length === 0)
        .sort((a, b) => b.score - a.score);

      return {
        bestMatch: compatible[0] || null,
        allScored: scored
      };
    }

    function renderResults() {
      const { bestMatch, allScored } = getBestMatch();
      const target = document.getElementById('recommendation-results');
      if (!target) return;

      if (!bestMatch) {
        const conflictSummary = allScored
          .map(p => `${p.name}: ${p.conflicts.join(', ')}`)
          .join(' · ');

        target.innerHTML = `
          <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-[#DFD0BC] p-7 sm:p-9 text-center space-y-4 shadow-[0_12px_36px_rgba(61,38,30,0.06)]">
            <div class="w-12 h-12 rounded-2xl bg-[#FDF1EB] text-[#A96345] flex items-center justify-center mx-auto">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" x2="12" y1="8" y2="12" />
                <line x1="12" x2="12.01" y1="16" y2="16" />
              </svg>
            </div>
            <div class="space-y-1.5">
              <h3 class="font-serif text-2xl text-[#3D261E]">No Exact Match Under Current Filters</h3>
              <p class="text-xs sm:text-sm text-[#2A1F1B]/70 max-w-md mx-auto leading-relaxed">
                Your selected dietary restrictions exclude every current pilot formulation (${escapeHtml(conflictSummary)}).
              </p>
            </div>
            <div class="pt-2">
              <button type="button" id="adjustPreferencesBtn" class="px-6 py-2.5 rounded-full bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold transition-colors cursor-pointer">
                ← Adjust Preferences
              </button>
            </div>
          </div>
        `;

        document.getElementById('adjustPreferencesBtn')?.addEventListener('click', () => showStep(1));
        return;
      }

      const p = bestMatch;
      const priceLabel = p.price ? `PKR ${Math.round(Number(p.price)).toLocaleString()}` : '';
      const reasonsHtml = (p.matchReasons || []).slice(0, 2).map(r => `
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EEF3EB] border border-[#D4E0CD] text-[11px] font-semibold text-[#5E7252]">
          ✓ ${escapeHtml(r)}
        </span>
      `).join('');

      target.innerHTML = `
        <article class="max-w-3xl mx-auto bg-white rounded-3xl border border-[#DFD0BC] shadow-[0_14px_40px_rgba(61,38,30,0.08)] overflow-hidden grid grid-cols-1 md:grid-cols-12">
          <!-- Left Photo Column (Clean Proportions, Never Stretched) -->
          <div class="md:col-span-5 relative bg-[#FAF7F2] aspect-[4/3] md:aspect-auto md:min-h-[320px] overflow-hidden">
            <img
              src="${escapeHtml(p.image)}"
              alt="${escapeHtml(p.name)}"
              class="w-full h-full object-cover"
              onerror="this.src='{{ asset('assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp') }}'">
            <div class="absolute top-3.5 left-3.5">
              <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#5E7252] text-white text-[11px] font-semibold shadow-sm">
                ★ Best Match
              </span>
            </div>
            ${priceLabel ? `
            <div class="absolute bottom-3.5 left-3.5">
              <span class="px-3 py-1 rounded-full bg-white/95 text-[#3D261E] text-xs font-bold shadow-sm border border-[#E8DDCF]">
                ${escapeHtml(priceLabel)}
              </span>
            </div>` : ''}
          </div>

          <!-- Right Details Column -->
          <div class="md:col-span-7 p-6 sm:p-7 flex flex-col justify-between space-y-5">
            <div class="space-y-3">
              <div class="flex items-center gap-2 flex-wrap">
                ${reasonsHtml}
              </div>

              <div>
                <h3 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-medium leading-tight">${escapeHtml(p.name)}</h3>
                <p class="text-xs text-[#A96345] font-medium mt-1">Recommended Serving: ${escapeHtml(p.serving)}</p>
              </div>

              <p class="text-xs sm:text-[13px] text-[#2A1F1B]/75 leading-relaxed">
                ${escapeHtml(p.note)}
              </p>
            </div>

            <!-- Macro Summary Cards -->
            <div class="space-y-3">
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center">
                <div class="p-2.5 rounded-2xl bg-[#FAF7F2] border border-[#E8DDCF]">
                  <span class="block text-[10px] font-medium text-[#2A1F1B]/55">Calories</span>
                  <span class="font-serif text-base font-semibold text-[#3D261E] block mt-0.5">~${escapeHtml(p.calories)}</span>
                </div>
                <div class="p-2.5 rounded-2xl bg-[#EEF3EB] border border-[#D4E0CD]">
                  <span class="block text-[10px] font-medium text-[#5E7252]">Fibre (est.)</span>
                  <span class="font-serif text-base font-semibold text-[#4E6342] block mt-0.5">${escapeHtml(p.fiber)}g</span>
                </div>
                <div class="p-2.5 rounded-2xl bg-[#FAF7F2] border border-[#E8DDCF]">
                  <span class="block text-[10px] font-medium text-[#2A1F1B]/55">Protein</span>
                  <span class="font-serif text-base font-semibold text-[#3D261E] block mt-0.5">${escapeHtml(p.protein)}g</span>
                </div>
                <div class="p-2.5 rounded-2xl bg-[#FAF7F2] border border-[#E8DDCF]">
                  <span class="block text-[10px] font-medium text-[#2A1F1B]/55">Sugars</span>
                  <span class="font-serif text-base font-semibold text-[#3D261E] block mt-0.5">${escapeHtml(p.sugar)}g</span>
                </div>
              </div>

              <p class="text-[11px] text-[#A96345] bg-[#FDF7F0] border border-[#EAD2B9]/70 px-3 py-2 rounded-xl">
                <strong>Allergens:</strong> ${escapeHtml(p.allergens_text)}
              </p>
            </div>

            <!-- Action Buttons -->
            <div class="pt-3 border-t border-[#E8DDCF] flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
              <a href="{{ route('nutrition') }}?product=${encodeURIComponent(p.name)}" class="flex-1 py-2.5 px-4 rounded-full bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold text-center transition-colors shadow-xs">
                View Nutrition &amp; Recipe →
              </a>
              <button type="button" id="matchAddToCartBtn" class="py-2.5 px-4 rounded-full border border-[#3D261E] bg-white hover:bg-[#FAF0E4] text-[#3D261E] text-xs font-semibold transition-colors cursor-pointer">
                + Add to Basket
              </button>
            </div>
          </div>
        </article>
      `;

      document.getElementById('matchAddToCartBtn')?.addEventListener('click', () => {
        if (typeof window.addToCart === 'function') {
          window.addToCart({
            id: p.id,
            name: p.name,
            price: p.price || 180,
            image: p.image,
            fiber: p.fiber
          }, true);
        } else {
          window.location.href = "{{ route('nutrition') }}?product=" + encodeURIComponent(p.name);
        }
      });
    }

    continueBtn.addEventListener('click', () => {
      if (currentStep === 0) {
        if (!state.age || !state.activity) {
          showError('Please select both your age range and daily activity preference to continue.');
          return;
        }
        showStep(1);
      } else if (currentStep === 1) {
        showStep(2);
      } else if (currentStep === 2) {
        renderResults();
        showStep(3);
      }
      if (currentStep > 0) {
        window.scrollTo({ top: 120, behavior: 'smooth' });
      }
    });

    backBtn.addEventListener('click', () => {
      if (currentStep > 0) showStep(currentStep - 1);
    });

    document.getElementById('start-over').addEventListener('click', () => {
      state.age = '';
      state.activity = '';
      state.diets = [];
      state.focus = 'fiber';
      state.fiberGoal = 0.8;
      document.querySelectorAll('.age-btn, .activity-btn').forEach(btn => btn.setAttribute('aria-pressed', 'false'));
      document.querySelectorAll('input[name="diet"]').forEach(input => input.checked = false);
      document.querySelector('input[name="focus"][value="fiber"]').checked = true;
      if (fiberSlider) fiberSlider.value = '0.8';
      if (fiberValue) fiberValue.textContent = '0.8 g';
      showStep(0);
      window.scrollTo({ top: 120, behavior: 'smooth' });
    });
  })();
</script>
@endpush