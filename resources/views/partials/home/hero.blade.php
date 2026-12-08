<!-- ================= 1. HERO SECTION ================= -->
<section aria-label="NutriBake Hero" class="relative w-full bg-[#FAF7F2] border-b border-[#E8DDCF]/60 flex flex-col justify-center min-h-[85vh] lg:min-h-[calc(90vh-76px)] xl:min-h-[calc(92vh-76px)] py-10 sm:py-14 lg:py-16 overflow-hidden">
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-tr from-[#F4E3D0]/40 via-[#F7EDE1]/30 to-transparent rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 w-full relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 lg:gap-14 xl:gap-20 items-center">

            <!-- Left Hero Column -->
            <div class="lg:col-span-5 flex flex-col justify-center space-y-6 sm:space-y-8">
                <div class="space-y-3.5">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('products') }}" class="group inline-flex items-center justify-center cursor-pointer" title="NutriBake Official Insignia">
                            <div class="relative w-8 h-8 rounded-xl flex items-center justify-center border border-[#3A2721]/15 bg-[#FAF5ED] shadow-sm shrink-0 p-1 transition-transform duration-300 group-hover:scale-105">
                                <img alt="NutriBake Logo" class="w-full h-full object-contain" src="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}" onerror="this.onerror=null;this.src='{{ asset('NB-logo.png') }}'">
                            </div>
                        </a>
                        <!-- Dynamic CMS Badge -->
                        <span class="font-sans text-[11px] tracking-wider uppercase font-semibold text-[#3D261E]/80 whitespace-nowrap">{{ $cms->badge_text ?? 'NutriBake Botanical Bakery' }}</span>
                        <span class="h-px w-6 bg-[#C97D36]/40 shrink-0" aria-hidden="true"></span>
                    </div>

                    <!-- Pill Tags -->
                    <div class="flex flex-nowrap items-center gap-2 text-xs font-medium overflow-x-auto no-scrollbar py-0.5">
                        <button type="button" onclick="scrollToProduct('product-cupcakes')" class="shrink-0 whitespace-nowrap bg-[#EEF3EB] text-[#556948] px-3 py-1 rounded-full border border-[#D4E0CD] hover:bg-[#E3EBDC] transition-all shadow-sm cursor-pointer">
                            🧁 Golden Cupcakes
                        </button>
                        <button type="button" onclick="scrollToProduct('product-cookies')" class="shrink-0 whitespace-nowrap bg-[#FAF0E4] text-[#A6672C] px-3 py-1 rounded-full border border-[#EAD2B9] hover:bg-[#F5E6D3] transition-all shadow-sm cursor-pointer">
                            🍪 Cocolina Cookies
                        </button>
                        <button type="button" onclick="scrollToProduct('product-nutriballs')" class="shrink-0 whitespace-nowrap bg-[#FDF1EB] text-[#B35E44] px-3 py-1 rounded-full border border-[#F2D3C8] hover:bg-[#F9E5DC] transition-all shadow-sm cursor-pointer">
                            ✨ Vitality NutriBalls
                        </button>
                    </div>
                </div>

                <!-- Dynamic CMS Headlines -->
                <h1 class="font-serif text-3xl xs:text-4xl sm:text-6xl lg:text-[4.25rem] xl:text-[5.15rem] text-[#3D261E] font-normal tracking-[-0.035em] leading-[1.04] sm:leading-[0.98] break-words">
                    {{ $cms->headline_primary ?? 'Better Nutrition.' }}<br>
                    <span class="italic font-light text-[#C97D36]">{{ $cms->headline_highlight ?? 'Baked with Love.' }}</span>
                </h1>

                <!-- Dynamic CMS Description -->
                <p class="text-sm sm:text-[15.5px] text-[#2A1F1B]/80 font-normal leading-[1.7] max-w-md">
                    {{ $cms->description ?? 'Pure prebiotic bakes crafted with sweet green banana flour, wholesome California almonds, and natural dietary fiber.' }}
                </p>

                <!-- Dynamic CTAs -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5 pt-1">
                    <a href="{{ route('products') }}" class="btn-sweet group w-full sm:w-auto justify-center px-7 sm:px-8 py-3.5 bg-[#3D261E] hover:bg-[#C97D36] text-[#FAF7F2] text-xs font-semibold tracking-wide transition-all inline-flex items-center gap-2.5 shadow-md active:scale-95">
                        <span>{{ $cms->cta_button_text ?? 'Taste the Bakes' }}</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('about') }}" class="btn-sweet group w-full sm:w-auto justify-center px-6 py-3.5 bg-white/80 hover:bg-white text-[#3D261E] hover:text-[#C97D36] border border-[#E6D9CC] text-xs font-semibold tracking-wide transition-all inline-flex items-center gap-2 shadow-sm hover:border-[#C97D36]">
                        <span>Our Bakery Story</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-300 group-hover:translate-x-1 text-[#C97D36]" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Dynamic Sensory Promise Cards from CMS (Single-Word Box Labels) -->
                @php
                $card1Short = rtrim(explode(' ', trim($cms->card1_title ?: 'Pure'))[0], ',:.-');
                $card2Short = rtrim(explode(' ', trim($cms->card2_title ?: 'Prebiotic'))[0], ',:.-');
                @endphp
                <!-- Dynamic Sensory Promise Cards from CMS -->
                <div class="pt-3 border-t border-[#E8DDCF]/70">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-[11px] font-semibold text-[#3D261E] flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]" aria-hidden="true">
                                <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path>
                            </svg>
                            <span>Our Sensory Promise</span>
                        </span>
                        <span class="text-[10px] text-[#2A1F1B]/55 font-medium">Select to explore</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2" id="promiseOptions">
                        <button type="button" data-title="{{ $cms->card1_title }}" data-desc="{{ $cms->card1_desc }}" data-icon="{{ $cms->card1_icon }}" class="promise-btn p-2.5 rounded-2xl flex flex-col items-center justify-center text-center transition-all border bg-white border-[#C97D36] shadow-sm ring-1 ring-[#C97D36]/20 cursor-pointer">
                            <span class="text-base block leading-none">{{ $cms->card1_icon }}</span>
                            <span class="text-[11px] font-semibold tracking-tight text-[#3D261E] block mt-1.5">Pure</span>
                        </button>
                        <button type="button" data-title="{{ $cms->card2_title }}" data-desc="{{ $cms->card2_desc }}" data-icon="{{ $cms->card2_icon }}" class="promise-btn p-2.5 rounded-2xl flex flex-col items-center justify-center text-center transition-all border bg-white/70 hover:bg-white border-[#E8DDCF]/80 cursor-pointer">
                            <span class="text-base block leading-none">{{ $cms->card2_icon }}</span>
                            <span class="text-[11px] font-semibold tracking-tight text-[#3D261E] block mt-1.5">Prebiotic</span>
                        </button>
                        <button type="button" data-title="Melt-in-Mouth Softness" data-desc="Thoughtfully tested recipes aim to balance soft crumb, texture, and aroma." data-icon="🧁" class="promise-btn p-2.5 rounded-2xl flex flex-col items-center justify-center text-center transition-all border bg-white/70 hover:bg-white border-[#E8DDCF]/80 cursor-pointer">
                            <span class="text-base block leading-none">🧁</span>
                            <span class="text-[11px] font-semibold tracking-tight text-[#3D261E] block mt-1.5">Velvety</span>
                        </button>
                        <button type="button" data-title="Baked with Whole Heart" data-desc="Every batch is developed with care for flavor, texture, and ingredient quality." data-icon="💛" class="promise-btn p-2.5 rounded-2xl flex flex-col items-center justify-center text-center transition-all border bg-white/70 hover:bg-white border-[#E8DDCF]/80 cursor-pointer">
                            <span class="text-base block leading-none">💛</span>
                            <span class="text-[11px] font-semibold tracking-tight text-[#3D261E] block mt-1.5">Crafted</span>
                        </button>
                    </div>

                    <div id="promiseDetail" class="mt-2.5 p-3.5 rounded-2xl bg-white/95 border border-[#E8DDCF] text-xs text-[#2A1F1B]/85 flex items-start gap-2.5 shadow-sm">
                        <span id="promiseIcon" class="text-lg shrink-0">{{ $cms->card1_icon }}</span>
                        <div>
                            <strong id="promiseTitle" class="text-[#3D261E] block font-semibold">{{ $cms->card1_title }}</strong>
                            <p id="promiseDesc" class="text-[12px] leading-relaxed text-[#2A1F1B]/75 mt-0.5">{{ $cms->card1_desc }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Image Column -->
            <div class="lg:col-span-7 relative flex flex-col justify-center">
                <div class="relative flex items-center">
                    <div class="hidden lg:flex items-center justify-center pr-4 xl:pr-6 select-none" aria-hidden="true">
                        <span class="[writing-mode:vertical-rl] rotate-180 font-sans text-[9.5px] uppercase tracking-wider font-semibold text-[#3D261E]/45 whitespace-nowrap">BAKED WITH PURPOSE &amp; HEART · PREBIOTIC DELIGHT</span>
                    </div>
                    <div class="relative w-full overflow-hidden rounded-3xl bg-[#F6EFE6] border border-[#E6D9CC] shadow-[0_16px_40px_-8px_rgba(61,38,30,0.10)] transition-all hover:shadow-[0_24px_50px_-8px_rgba(61,38,30,0.14)]">
                        <div class="aspect-[4/3] sm:aspect-[16/11] lg:aspect-[4/3] xl:aspect-[16/11] w-full overflow-hidden relative">
                            <img alt="Artisanal functional NutriBake muffin and loaf composition" class="w-full h-full object-cover contrast-[1.01] transition-all duration-1000 hover:scale-[1.015]" src="{{ asset('assets/images/hero_bakery_still_life_1788459814680-wVSPd7uR.jpg') }}">

                            <div class="absolute top-4 left-4 sm:top-5 sm:left-5 bg-white/95 backdrop-blur-md px-3 py-2 rounded-2xl border border-[#E6D9CC] shadow-md flex items-center gap-2.5">
                                <div class="w-5 h-5 shrink-0">
                                    <img alt="NutriBake Logo" class="w-full h-full object-contain" src="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}" onerror="this.onerror=null;this.src='{{ asset('NB-logo.png') }}'">
                                </div>
                                <div class="flex flex-col text-left">
                                    <span class="font-sans text-[10px] uppercase tracking-wider font-bold text-[#3D261E] leading-none">NutriBake</span>
                                    <span class="text-[8.5px] text-[#5E7252] font-semibold leading-none mt-0.5 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#5E7252] inline-block"></span>Official Hearth Recipe
                                    </span>
                                </div>
                            </div>

                            <div class="absolute top-4 right-4 sm:top-5 sm:right-5 bg-white/95 backdrop-blur-md px-3 py-1.5 rounded-full border border-[#E6D9CC] text-[#3D261E] shadow-sm flex items-center gap-1.5">
                                <span class="text-xs">✨</span>
                                <span class="text-[10px] font-semibold tracking-wide">Fresh Daily Batches</span>
                            </div>
                        </div>

                        <div class="p-4 sm:p-5 bg-white/95 border-t border-[#E6D9CC] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-0.5">
                                <span class="text-[9.5px] uppercase tracking-wider font-bold text-[#C97D36] block">HONEST ARTISAN INGREDIENTS</span>
                                <p class="font-serif text-base text-[#3D261E] font-medium">Unripe Banana Flour · Whole Almonds · Defatted Coconut</p>
                            </div>
                            <div class="text-[11px] text-[#5E7252] font-semibold flex items-center gap-2 bg-[#EEF3EB] px-3 py-1.5 rounded-full border border-[#D4E0CD] self-start sm:self-auto">
                                <span class="w-2 h-2 rounded-full bg-[#5E7252] animate-pulse"></span>
                                <span>Type-2 Prebiotic Resistant Starch</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-[#2A1F1B]/65 px-2">
                    <span class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="#C86B52" stroke="none" class="text-[#C86B52]">
                            <path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"></path>
                        </svg>
                        <span>Crafted with wholesome care</span>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#5E7252]">
                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        <span>University of Sindh Tested Assays</span>
                    </span>
                </div>
            </div>

        </div>
    </div>
</section>