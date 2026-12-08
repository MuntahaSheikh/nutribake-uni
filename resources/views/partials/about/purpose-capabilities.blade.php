<!-- Purpose & Capabilities -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
    <div class="lg:col-span-6 p-6 sm:p-8 rounded-3xl bg-white/90 border border-[#E8DDCF] shadow-sm space-y-5">
        <div class="space-y-2">
            <span class="text-[11px] uppercase font-bold text-[#5E7252] bg-[#EEF3EB] px-3 py-1 rounded-full border border-[#D4E0CD] inline-block tracking-wider">Our Purpose</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#3D261E] tracking-tight leading-tight">Why NutriBake?</h2>
        </div>
        <div class="space-y-4 text-sm text-[#2A1F1B]/80 leading-relaxed">
            <p class="font-serif text-base italic text-[#C97D36] p-4 rounded-2xl bg-[#FAF7F2] border border-[#E8DDCF]">
                "We believe better nutrition should not come at the cost of taste. NutriBake focuses on freshly baked products prepared with carefully selected ingredients, rather than relying on long shelf life processing and preservation. We also explore nutrition focused and therapeutic bakery products designed around specific dietary needs, including diabetic friendly product concepts."
            </p>
            <p>
                Conventional bakery items are heavily laden with refined white flour, added sugars, and hydrogenated fats while lacking essential dietary fiber and micronutrients. NutriBake transforms traditional baked favorites into accessible, health-conscious alternatives formulated around therapeutic dietary requirements, including diabetic-friendly and gut-nourishing concepts.
            </p>
        </div>
    </div>

    <div class="lg:col-span-6 p-6 sm:p-8 rounded-3xl bg-white/90 border border-[#E8DDCF] shadow-sm space-y-5">
        <div class="space-y-2">
            <span class="text-[11px] uppercase font-bold text-[#C97D36] bg-[#FAF0E4] px-3 py-1 rounded-full border border-[#EAD2B9] inline-block tracking-wider">Core Capabilities</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#3D261E] tracking-tight leading-tight">What We Do</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            @foreach([
            'Fresh & nutritious bakery products',
            'Healthy recipe and product development',
            'Therapeutic bakery concepts',
            'Nutrition focused ingredient selection',
            'Product formulation and testing',
            'Sensory evaluation and improvement',
            'Food safety and quality considerations'
            ] as $capability)
            <div class="flex items-start gap-3 p-3.5 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#5E7252] shrink-0 mt-0.5" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="m9 12 2 2 4-4"></path>
                </svg>
                <span class="text-xs sm:text-[13px] text-[#3D261E] font-medium leading-snug">{{ $capability }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>