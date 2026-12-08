<!-- Signature Formulations -->
<div class="border-t border-[#E8DDCF] pt-16 space-y-12">
    <div class="max-w-2xl space-y-2">
        <span class="text-[11px] uppercase font-bold text-[#C97D36] bg-[#FAF0E4] px-3 py-1 rounded-full border border-[#EAD2B9] inline-block tracking-wider">Signature Formulations</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-normal text-[#3D261E] tracking-tight">Our Three Bakery Creations</h2>
        <p class="text-sm text-[#2A1F1B]/75 leading-relaxed">Formulated in controlled laboratory trials, thoroughly sensory tested, and standardized for maximum nutritional value and taste.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch">

        <!-- Golden Crumb Cupcakes -->
        <article class="group h-full rounded-3xl border border-[#E8DDCF] bg-white/90 flex flex-col overflow-hidden shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C97D36]/60 hover:shadow-xl">
            <div class="relative aspect-[16/10] overflow-hidden bg-[#FAF7F2]">
                <img src="{{ asset('assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp') }}" alt="Golden Crumb Cupcakes" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                <span class="absolute top-4 left-4 rounded-full bg-[#3D261E]/90 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#FAF5ED] backdrop-blur-sm">Cupcakes</span>
                <span class="absolute top-4 right-4 rounded-full bg-[#C97D36] px-3.5 py-1.5 text-xs font-bold text-white shadow-md">PKR 50</span>
            </div>

            <div class="flex flex-1 flex-col p-5 sm:p-6">
                <div class="space-y-2">
                    <h3 class="font-serif text-xl sm:text-2xl font-medium leading-tight text-[#3D261E]">Golden Crumb Cupcakes</h3>
                    <p class="text-sm font-semibold italic leading-relaxed text-[#C97D36]">Nutrient-dense baked items rich in fiber and essential nutrients.</p>
                </div>

                <p class="mt-4 text-sm leading-7 text-[#2A1F1B]/75">
                    Baked to golden tender perfection in fluted liners using unripe green banana composite flour and garnished with toasted white sesame seeds. Formulated with green banana RS2 resistant starch and organic inulin to nourish gut microbiome microflora without post-meal blood sugar surges.
                </p>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-[#E8DDCF] pt-5">
                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-[#5E7252]">Portion / Net Wt</span>
                        <p class="text-sm font-medium leading-relaxed text-[#3D261E]">1 Cupcake (65 g)</p>
                    </div>
                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-[#5E7252]">Shelf Life</span>
                        <p class="text-sm font-medium leading-relaxed text-[#3D261E]">7 days ambient, 14 days refrigerated</p>
                    </div>
                </div>

                <div class="mt-4 rounded-2xl border border-[#E8DDCF] bg-[#FAF7F2] p-4">
                    <span class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-[#C97D36]">Allergen Information</span>
                    <p class="text-xs leading-relaxed text-[#3D261E]/85">Contains: Almonds, sesame seeds, and eggs.</p>
                </div>

                <div class="mt-auto pt-6">
                    <a href="{{ route('nutrition') }}" class="flex w-full items-center justify-center gap-2 rounded-full bg-[#3D261E] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#C97D36] focus:outline-none focus:ring-2 focus:ring-[#C97D36] focus:ring-offset-2">
                        View Scientific Specs <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </article>

        <!-- Cocolina Cookies -->
        <article class="group h-full rounded-3xl border border-[#E8DDCF] bg-white/90 flex flex-col overflow-hidden shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C97D36]/60 hover:shadow-xl">
            <div class="relative aspect-[16/10] overflow-hidden bg-[#FAF7F2]">
                <img src="{{ asset('assets/images/nutribake_cookies_1789159094420-DReMtL44.jpg') }}" alt="Cocolina Cookies" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                <span class="absolute top-4 left-4 rounded-full bg-[#3D261E]/90 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#FAF5ED] backdrop-blur-sm">Cookies</span>
                <span class="absolute top-4 right-4 rounded-full bg-[#C97D36] px-3.5 py-1.5 text-xs font-bold text-white shadow-md">PKR 35</span>
            </div>

            <div class="flex flex-1 flex-col p-5 sm:p-6">
                <div class="space-y-2">
                    <h3 class="font-serif text-xl sm:text-2xl font-medium leading-tight text-[#3D261E]">Cocolina Cookies</h3>
                    <p class="text-sm font-semibold italic leading-relaxed text-[#C97D36]">Formulated with natural coconut, seeds, and low-glycemic sweeteners.</p>
                </div>

                <p class="mt-4 text-sm leading-7 text-[#2A1F1B]/75">
                    Crispy golden edges give way to a chewy, satisfying center. Each cookie is crafted from natural coconut flakes, whole rolled oats, calcium-rich stoneground sesame tahini, and slow-fermenting prebiotic fiber for steady metabolic balance.
                </p>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-[#E8DDCF] pt-5">
                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-[#5E7252]">Portion / Net Wt</span>
                        <p class="text-sm font-medium leading-relaxed text-[#3D261E]">2 Cookies (50 g)</p>
                    </div>
                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-[#5E7252]">Shelf Life</span>
                        <p class="text-sm font-medium leading-relaxed text-[#3D261E]">18 days ambient sealed, 1 month refrigerated</p>
                    </div>
                </div>

                <div class="mt-4 rounded-2xl border border-[#E8DDCF] bg-[#FAF7F2] p-4">
                    <span class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-[#C97D36]">Allergen Information</span>
                    <p class="text-xs leading-relaxed text-[#3D261E]/85">Contains: Sesame and coconut.</p>
                </div>

                <div class="mt-auto pt-6">
                    <a href="{{ route('nutrition') }}" class="flex w-full items-center justify-center gap-2 rounded-full bg-[#3D261E] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#C97D36] focus:outline-none focus:ring-2 focus:ring-[#C97D36] focus:ring-offset-2">
                        View Scientific Specs <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </article>

        <!-- Nutri Balls -->
        <article class="group h-full rounded-3xl border border-[#E8DDCF] bg-white/90 flex flex-col overflow-hidden shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-[#C97D36]/60 hover:shadow-xl">
            <div class="relative aspect-[16/10] overflow-hidden bg-[#FAF7F2]">
                <img src="{{ asset('assets/images/nutribake_nutriballs_1789159111855-CUMMIgFB.jpg') }}" alt="Nutri Balls" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                <span class="absolute top-4 left-4 rounded-full bg-[#3D261E]/90 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#FAF5ED] backdrop-blur-sm">Nutri Balls</span>
                <span class="absolute top-4 right-4 rounded-full bg-[#C97D36] px-3.5 py-1.5 text-xs font-bold text-white shadow-md">PKR 10</span>
            </div>

            <div class="flex flex-1 flex-col p-5 sm:p-6">
                <div class="space-y-2">
                    <h3 class="font-serif text-xl sm:text-2xl font-medium leading-tight text-[#3D261E]">Nutri Balls</h3>
                    <p class="text-sm font-semibold italic leading-relaxed text-[#C97D36]">Wholesome, naturally sweet energy bites made with dates, nuts, desi ghee &amp; chocolate coating.</p>
                </div>

                <p class="mt-4 text-sm leading-7 text-[#2A1F1B]/75">
                    Wholesome, naturally sweet energy bites made with dates, almonds, walnuts, mixed seeds and desi ghee, finished with a delicious coconut husk and chocolate coating. A convenient, satisfying snack with a rich nutty texture.
                </p>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-[#E8DDCF] pt-5">
                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-[#5E7252]">Portion / Net Wt</span>
                        <p class="text-sm font-medium leading-relaxed text-[#3D261E]">1 Nutri Ball (50 g)</p>
                    </div>
                    <div>
                        <span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-[#5E7252]">Shelf Life</span>
                        <p class="text-sm font-medium leading-relaxed text-[#3D261E]">Up to 3 months when refrigerated, subject to final shelf-life testing.</p>
                    </div>
                </div>

                <div class="mt-4 rounded-2xl border border-[#E8DDCF] bg-[#FAF7F2] p-4">
                    <span class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-[#C97D36]">Allergen Information</span>
                    <p class="text-xs leading-relaxed text-[#3D261E]/85">Contains: Almonds and walnuts. May contain other nuts and seeds.</p>
                </div>

                <div class="mt-auto pt-6">
                    <a href="{{ route('nutrition') }}" class="flex w-full items-center justify-center gap-2 rounded-full bg-[#3D261E] px-5 py-3 text-xs font-semibold text-white transition-colors hover:bg-[#C97D36] focus:outline-none focus:ring-2 focus:ring-[#C97D36] focus:ring-offset-2">
                        View Scientific Specs <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </article>

    </div>
</div>