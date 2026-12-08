<!-- Dashboard Overview Header & Quick Stat Counters -->
<div id="admin-section-overview" class="admin-panel space-y-8 animate-in fade-in duration-150">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8DDCF] pb-4">
        <div>
            <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight">Dashboard Overview</h2>
            <p class="text-xs text-[#2A1F1B]/60 mt-1">Real-time summary of active products, pending dispatches, sensory trials, and user accounts.</p>
        </div>
        <div class="flex items-center gap-2.5 self-start sm:self-center">
            <!-- Go to Website Button -->
            <a href="{{ url('/') }}" class="px-4 py-2.5 bg-white border border-[#E8DDCF] hover:bg-[#FAF0E4] text-[#3D261E] rounded-xl text-xs font-semibold flex items-center gap-2 transition-colors shadow-2xs">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                    <path d="M15 3h6v6"></path>
                    <path d="M10 14 21 3"></path>
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                </svg>
                <span>Go to Website</span>
            </a>

            <!-- Add Product Button -->
            <button type="button" onclick="openProductModal()" class="px-4 py-2.5 bg-[#3D261E] hover:bg-[#2A1A14] text-white rounded-xl text-xs font-semibold flex items-center gap-2 transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14"></path>
                    <path d="M12 5v14"></path>
                </svg>
                <span>Add Product</span>
            </button>
        </div>
    </div>

    <!-- 5 Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        <button type="button" onclick="switchAdminTab('formulation')" class="p-4 bg-white border border-[#E8DDCF] rounded-2xl text-left hover:border-[#C97D36] hover:shadow-xs transition-all group">
            <div class="flex items-center justify-between text-[#C97D36]">
                <div class="w-8 h-8 rounded-xl bg-[#FAF0E4] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"></path>
                        <path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"></path>
                    </svg>
                </div>
                <span class="text-xs opacity-40 group-hover:opacity-100 transition-opacity">→</span>
            </div>
            <div class="mt-3">
                <span class="text-2xl font-serif text-[#3D261E] block font-medium">3</span>
                <span class="text-xs font-semibold text-[#2A1F1B]/70 block">Products</span>
                <span class="text-[10px] text-[#5E7252] font-semibold mt-0.5 block">Catalog Active</span>
            </div>
        </button>

        <a href="{{ route('userportal') }}" class="p-4 bg-white border border-[#E8DDCF] rounded-2xl text-left hover:border-[#C86B52] hover:shadow-xs transition-all group">
            <div class="flex items-center justify-between text-[#C86B52]">
                <div class="w-8 h-8 rounded-xl bg-[#FAF0E4] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path>
                    </svg>
                </div>
                <span class="text-xs opacity-40 group-hover:opacity-100 transition-opacity">→</span>
            </div>
            <div class="mt-3">
                <span class="text-2xl font-serif text-[#3D261E] block font-medium">3</span>
                <span class="text-xs font-semibold text-[#2A1F1B]/70 block">Orders</span>
                <span class="text-[10px] text-[#C97D36] font-semibold mt-0.5 block">1 Pending</span>
            </div>
        </a>

        <div class="p-4 bg-white border border-[#E8DDCF] rounded-2xl text-left hover:border-[#5E7252] hover:shadow-xs transition-all group">
            <div class="flex items-center justify-between text-[#5E7252]">
                <div class="w-8 h-8 rounded-xl bg-[#EEF3EB] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="6"></circle>
                    </svg>
                </div>
                <span class="text-xs opacity-40 group-hover:opacity-100 transition-opacity">→</span>
            </div>
            <div class="mt-3">
                <span class="text-2xl font-serif text-[#3D261E] block font-medium">4</span>
                <span class="text-xs font-semibold text-[#2A1F1B]/70 block">Sensory Trials</span>
                <span class="text-[10px] text-[#5E7252] font-semibold mt-0.5 block">96% Avg Score</span>
            </div>
        </div>

        <div class="p-4 bg-white border border-[#E8DDCF] rounded-2xl text-left hover:border-[#3D261E] hover:shadow-xs transition-all group">
            <div class="flex items-center justify-between text-[#3D261E]">
                <div class="w-8 h-8 rounded-xl bg-[#FAF0E4] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                    </svg>
                </div>
                <span class="text-xs opacity-40 group-hover:opacity-100 transition-opacity">→</span>
            </div>
            <div class="mt-3">
                <span class="text-2xl font-serif text-[#3D261E] block font-medium">1</span>
                <span class="text-xs font-semibold text-[#2A1F1B]/70 block">Registered User</span>
                <span class="text-[10px] text-[#2A1F1B]/60 font-medium mt-0.5 block">1 Active Admin</span>
            </div>
        </div>

        <div class="p-4 bg-white border border-[#E8DDCF] rounded-2xl text-left hover:border-amber-600 hover:shadow-xs transition-all group col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between text-amber-600">
                <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.268 21a2 2 0 0 0 3.464 0"></path>
                        <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"></path>
                    </svg>
                </div>
                <span class="text-xs opacity-40 group-hover:opacity-100 transition-opacity">→</span>
            </div>
            <div class="mt-3">
                <span class="text-2xl font-serif text-[#3D261E] block font-medium">3</span>
                <span class="text-xs font-semibold text-[#2A1F1B]/70 block">Alerts</span>
                <span class="text-[10px] text-amber-700 font-semibold mt-0.5 block">Active Notices</span>
            </div>
        </div>
    </div>

    <!-- 3 Overview Cards Section -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <h3 class="font-serif text-xl sm:text-2xl text-[#3D261E] font-normal">Active Products Showcase</h3>
                <span class="px-2.5 py-0.5 bg-[#FAF0E4] text-[#3D261E] rounded-full text-xs font-bold border border-[#E8DDCF]">
                    {{ isset($products) ? $products->count() : 0 }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @if(isset($products) && $products->count() > 0)
            @foreach($products as $prod)
            <div class="bg-white border border-[#E8DDCF] rounded-2xl p-4 flex flex-col justify-between hover:shadow-xs transition-all">
                <div class="space-y-3">
                    <div class="relative aspect-[16/10] w-full overflow-hidden rounded-xl bg-[#FAF0E4] border border-[#E8DDCF]">
                        <img alt="{{ $prod->name }}" class="w-full h-full object-cover" src="{{ asset($prod->image) }}">
                        <div class="absolute top-2.5 left-2.5">
                            <span class="px-2.5 py-0.5 bg-white/95 text-[10.5px] rounded-full font-semibold text-[#3D261E] border border-[#E8DDCF] capitalize">
                                {{ $prod->category }}
                            </span>
                        </div>
                        <div class="absolute top-2.5 right-2.5">
                            <span class="px-2.5 py-0.5 bg-[#C97D36] text-[11px] font-bold text-white rounded-full">
                                PKR {{ number_format($prod->price, 0) }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg font-medium text-[#3D261E]">{{ $prod->name }}</h4>
                        <p class="text-xs text-[#2A1F1B]/70 line-clamp-2 mt-1">{{ $prod->description ?? $prod->tagline }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-[10px] bg-[#EEF3EB] text-[#5E7252] font-bold px-2 py-0.5 rounded-full">+{{ $prod->dietary_fiber }}g Fiber</span>
                            <span class="text-[10px] bg-[#FAF0E4] text-[#C97D36] font-bold px-2 py-0.5 rounded-full">{{ $prod->calories }} kcal</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @else
            <p class="text-xs text-stone-500 col-span-3">No products added yet. Click "+ Add Product" to create one.</p>
            @endif
        </div>
    </div>
</div>