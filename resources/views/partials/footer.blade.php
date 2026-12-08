<footer class="bg-[#29211E] text-[#FAF5ED] py-8 sm:py-10 border-t border-[#3A2721]">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 space-y-6 sm:space-y-8">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-8 pb-6 sm:pb-8 border-b border-[#FAF5ED]/10">
            <div class="space-y-3 max-w-lg">
                <a href="{{ url('/') }}" class="group inline-flex items-center gap-3" aria-label="NutriBake Laboratory">
                    <span class="relative w-14 h-14 rounded-xl flex items-center justify-center border border-[#FAF5ED]/20 bg-[#3A2721] p-1 transition-transform group-hover:scale-105">
                        <img alt="NutriBake Logo" class="w-full h-full object-contain" src="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}" onerror="this.onerror=null;this.src='{{ asset('NB-logo-BYZfbC-A.webp') }}'">
                    </span>
                    <span class="flex flex-col text-left">
                        <span class="flex items-baseline gap-1.5">
                            <span class="font-serif text-3xl tracking-[-0.02em] text-[#FAF5ED] leading-none transition-colors group-hover:text-[#A96345]">
                                Nutri<span class="italic font-light text-[#D88D6A] pl-0.5">Bake</span>
                            </span>
                            <span class="font-mono text-[8.5px] uppercase tracking-wider font-semibold text-[#657258] bg-[#657258]/10 border border-[#657258]/25 px-1.5 py-0.5 rounded">LAB</span>
                        </span>
                        <span class="text-[8.5px] sm:text-[9.5px] uppercase tracking-[0.18em] font-semibold text-[#FAF5ED]/70 mt-1">Therapeutic Nutrition &amp; Confectionery Lab</span>
                    </span>
                </a>
                <p class="text-xs sm:text-sm text-[#FAF5ED]/70 leading-relaxed font-normal pt-1">
                    Functional bakery products crafted with thoughtful ingredients, prebiotic dietary fiber, and authentic craftsmanship. Specializing in gut-friendly cupcakes, cookies, and nutriballs.
                </p>
            </div>

            <div class="flex flex-row flex-wrap sm:flex-nowrap gap-10 sm:gap-16">
                <!-- Navigation Tabs -->
                <div class="space-y-3">
                    <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#A96345] block">Tabs</span>
                    <nav class="flex flex-col gap-2 text-[12px] font-medium text-[#FAF5ED]/80">
                        <a class="text-left hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('products') }}">Products</a>
                        <a class="text-left hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('nutrition') }}">Nutrition</a>
                        <a class="text-left hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('recommendations') }}">Recommendations</a>
                        <a class="text-left hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('about') }}">About</a>
                        <a class="text-left hover:text-[#FAF5ED] transition-colors py-0.5 {{ Request::routeIs('contact') ? 'text-[#C97D36] font-semibold' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </nav>
                </div>

                <!-- Portals & Quick Links -->
                <div class="space-y-3">
                    <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#A96345] block">Portals</span>
                    <div class="flex flex-col gap-2 text-[12px] font-medium text-[#FAF5ED]/80">
                        <a class="hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('userportal') }}">User Portal</a>
                        <a class="hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('admin') }}">Admin Portal</a>
                        <a class="hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('about') }}#supervisors-mentors-section">Academic Leadership</a>
                        <a class="hover:text-[#FAF5ED] transition-colors py-0.5" href="{{ route('contact') }}">Contact Liaison</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-2">
            <p class="text-[11.5px] text-[#FAF5ED]/60">© {{ date('Y') }} NutriBake · Nutrition Meets Baking. All rights reserved.</p>
        </div>
    </div>
</footer>