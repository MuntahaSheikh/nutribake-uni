<!-- ================= 2. PRODUCTS SHOWCASE ================= -->
<section id="products-section" class="py-16 sm:py-20 lg:py-28 border-t border-[#E8DDCF] bg-[#FAF7F2]/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10 sm:pb-14 border-b border-[#E8DDCF]">
            <div class="space-y-3 max-w-xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#EEF3EB] border border-[#D4E0CD] text-[11px] font-bold text-[#5E7252]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#5E7252]">
                        <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path>
                    </svg>
                    <span>Artisan Functional Pastries</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-4xl lg:text-5xl font-normal text-[#3D261E] tracking-tight leading-[1.12] sm:leading-[1.08] break-words">
                    Formulations crafted for <span class="italic text-[#C97D36]">gut wellness &amp; pure delight</span>.
                </h2>
            </div>
            <a href="{{ route('products') }}" class="btn-sweet inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-[#3D261E] text-[#3D261E] hover:text-white border border-[#E6D9CC] text-xs font-semibold rounded-full shadow-sm self-start md:self-auto transition-all">
                <span>Explore All Treats</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="space-y-12 sm:space-y-16 lg:space-y-20 pt-10 sm:pt-14">
            @forelse($products as $index => $prod)
            <div id="product-{{ $prod->category }}" class="bg-white/85 rounded-3xl p-4 sm:p-10 border border-[#E8DDCF] shadow-[0_8px_32px_rgba(61,38,30,0.05)] grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                <div class="{{ $index % 2 == 1 ? 'lg:col-span-7 order-1 lg:order-2' : 'lg:col-span-7' }} group cursor-pointer relative overflow-hidden rounded-2xl bg-[#F6EFE6] border border-[#E6D9CC]" onclick="window.location.href='{{ route('nutrition') }}';">
                    <div class="aspect-[16/11] overflow-hidden">
                        <img alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" src="{{ asset($prod->image) }}" onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                    </div>
                    <div class="absolute top-4 left-4 flex items-center gap-1.5 px-3 py-1 bg-white/95 backdrop-blur-md rounded-full border border-[#E6D9CC] shadow-xs">
                        <span class="font-sans text-[9px] uppercase font-bold text-[#3D261E]">NutriBake</span>
                    </div>
                </div>

                <div class="{{ $index % 2 == 1 ? 'lg:col-span-5 order-2 lg:order-1' : 'lg:col-span-5' }} space-y-5">
                    <div class="space-y-2.5">
                        <span class="text-[11px] uppercase tracking-wider text-[#5E7252] font-bold px-3 py-1 rounded-full bg-[#EEF3EB] inline-block">0{{ $index + 1 }} • {{ ucfirst($prod->category) }}</span>
                        <h3 class="font-serif text-2xl sm:text-3xl text-[#3D261E] hover:text-[#C97D36] transition-colors leading-tight font-normal">{{ $prod->name }}</h3>
                        <p class="text-sm text-[#2A1F1B]/75 leading-relaxed">{{ $prod->description ?? $prod->tagline }}</p>
                    </div>
                    <div class="py-2.5 px-3 sm:px-4 bg-[#FDF7F0] rounded-2xl border border-[#F5E6D3] text-xs text-[#3D261E] flex flex-wrap sm:flex-nowrap items-center justify-between gap-1.5 font-medium">
                        <span class="text-[#5E7252] font-semibold">{{ $prod->dietary_fiber }}g Fiber</span>
                        <span>•</span>
                        <span>+{{ $prod->rs2_starch }}g RS2</span>
                        <span>•</span>
                        <span class="font-bold text-[#C97D36]">PKR {{ number_format($prod->price, 0) }}</span>
                    </div>
                    <div>
                        <a href="{{ route('nutrition') }}" class="btn-sweet inline-flex items-center gap-2 px-5 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-[#FAF7F2] text-xs font-semibold rounded-full shadow-sm transition-all">
                            <span>Taste Nutritions</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-xs text-stone-500 py-10">No products published in the showcase yet.</p>
            @endforelse
        </div>
    </div>
</section>