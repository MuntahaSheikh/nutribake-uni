@extends('layouts.app')

@section('title', 'NutriBake — The Bakery Collection')
@section('meta_description', 'Explore NutriBake pilot bakery formulations sold in packets (1 packet = 6 pieces): NutriBalls, Cocolina Cookies, and Banana Flour Cupcakes.')

@section('content')
@php
$initialSavedIds = $savedProductIds ?? [];
@endphp

<div id="products"
    class="py-12 sm:py-24 px-4 sm:px-8 lg:px-12 max-w-7xl mx-auto space-y-12 sm:space-y-16"
    data-authenticated="{{ Auth::check() ? 'true' : 'false' }}"
    data-toggle-url-template="{{ Auth::check() ? route('saved-treats.toggle', ['id' => '__ID__']) : '' }}">

    <!-- Title & Description Header -->
    <div class="max-w-3xl space-y-3">
        <span class="font-display text-[11px] uppercase tracking-[0.2em] font-semibold text-[#5E7252] block">Pilot Formulations · Packet System</span>
        <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-[#3D261E] tracking-tight leading-[1.04] break-words">
            The Bakery <span class="italic">Collection</span>.
        </h1>
        <p class="text-sm sm:text-[15px] text-[#29211E]/80 leading-[1.7] pt-1">
            All treats are sold by the packet (<strong>1 Packet = 6 Pieces</strong>). Order a minimum of <strong>1 packet (6 pieces)</strong> and up to <strong>5 packets (30 pieces)</strong> per order.
        </p>
    </div>

    <!-- Filter & Search Controls Bar -->
    <section class="bg-white/85 backdrop-blur-sm border border-[#E8DDCF] rounded-3xl p-4 sm:p-7 shadow-sm space-y-5 sm:space-y-6" aria-label="Product filters">
        <div class="flex flex-col sm:flex-row gap-4 items-stretch sm:items-center justify-between">
            <div class="relative w-full sm:max-w-md">
                <svg class="w-4 h-4 text-[#3D261E]/50 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.34-4.34" />
                </svg>
                <input id="productSearch" placeholder="Search treats by name or category..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-[#E6D9CC] rounded-full text-xs sm:text-sm text-[#2A1F1B] placeholder-[#2A1F1B]/45 focus:outline-none focus:border-[#C97D36] focus:ring-2 focus:ring-[#C97D36]/15 shadow-sm" type="search">
            </div>

            <div class="flex items-center gap-2.5 self-start sm:self-auto text-xs text-[#2A1F1B]/75">
                <span class="text-[#C97D36]">☷</span>
                <label for="sortProducts" class="text-xs font-semibold text-[#3D261E]">Sort by:</label>
                <select id="sortProducts" class="py-1.5 px-3 bg-white border border-[#E6D9CC] rounded-full text-xs text-[#3D261E] font-medium focus:outline-none focus:border-[#C97D36] cursor-pointer shadow-sm">
                    <option value="fiber">Highest Dietary Fibre</option>
                    <option value="price">Lowest Price</option>
                    <option value="name">Name (A–Z)</option>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 pt-4 border-t border-[#F0E6DA]">
            <span class="text-[#3D261E]/70 text-xs font-semibold mr-1">Category:</span>
            <button type="button" data-category="all" class="category-filter px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold bg-[#3D261E] text-[#FAF5ED] shadow-sm transition-all cursor-pointer">All Formulations ({{ $products->count() }})</button>
            <button type="button" data-category="cupcakes" class="category-filter px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold bg-white hover:bg-[#FAF0E4] text-[#2A1F1B]/80 border border-[#E6D9CC] transition-all cursor-pointer">Cupcakes</button>
            <button type="button" data-category="cookies" class="category-filter px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold bg-white hover:bg-[#FAF0E4] text-[#2A1F1B]/80 border border-[#E6D9CC] transition-all cursor-pointer">Cookies</button>
            <button type="button" data-category="nutriballs" class="category-filter px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold bg-white hover:bg-[#FAF0E4] text-[#2A1F1B]/80 border border-[#E6D9CC] transition-all cursor-pointer">NutriBalls</button>
            <button type="button" id="savedFilter" data-category="saved" class="category-filter ml-auto px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white hover:bg-[#FDF1EB] text-[#C86B52] border border-[#E6D9CC] transition-all cursor-pointer">♥ Saved (<span id="savedCount">{{ count($initialSavedIds) }}</span>)</button>
        </div>
    </section>

    <!-- Classy, Clean Product Grid -->
    <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7 lg:gap-9">
        @forelse($products as $product)
        @php
            $isSaved = in_array($product->id, $initialSavedIds);
            $stockQty = (int) ($product->stock_quantity ?? 0);
            $stockPcs = $stockQty * 6;
            $stockBadgeHoverClass = $stockQty > 5
                ? 'group-hover:bg-[#FDF3E7] group-hover:border-[#E8C59B] group-hover:text-[#8A4C16]'
                : ($stockQty > 0
                    ? 'group-hover:bg-[#FDF0EC] group-hover:border-[#EABBAE] group-hover:text-[#983D27]'
                    : 'group-hover:bg-[#F9EAE8] group-hover:border-[#DFB4AE] group-hover:text-[#863028]');
            $stockIconHoverClass = $stockQty > 5
                ? 'group-hover:text-[#C97D36]'
                : ($stockQty > 0 ? 'group-hover:text-[#C86B52]' : 'group-hover:text-[#B84339]');
        @endphp
        <article class="product-card group p-5 flex flex-col justify-between bg-white rounded-3xl border border-[#E6D9CC] shadow-[0_6px_24px_rgba(61,38,30,0.04)] hover:shadow-[0_18px_40px_rgba(61,38,30,0.09)] hover:border-[#C97D36]/45 transition-all duration-300 hover:-translate-y-1"
            data-id="{{ $product->id }}"
            data-stock="{{ $stockQty }}"
            data-category="{{ strtolower($product->category) }}"
            data-name="{{ $product->name }}"
            data-search="{{ strtolower($product->name . ' ' . $product->category . ' ' . $product->description . ' ' . $product->tagline) }}"
            data-fiber="{{ $product->dietary_fiber }}"
            data-price="{{ $product->price }}"
            data-image="{{ asset($product->image) }}"
            data-url="{{ route('nutrition') }}?product={{ urlencode($product->name) }}"
            data-saved="{{ $isSaved ? 'true' : 'false' }}">

            <div class="space-y-4">
                <!-- Clean Image Container (2 minimalist overlays only) -->
                <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-[#F6EFE6]">
                    <img alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy" src="{{ asset($product->image) }}" onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">

                    <!-- Top-Left Category & Pack Pill -->
                    <div class="absolute top-3 left-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FAF5ED]/92 backdrop-blur-md text-[10.5px] tracking-[0.02em] rounded-full font-semibold text-[#3D261E] border border-[#E4D3BF]/90 group-hover:bg-[#3D261E] group-hover:border-[#3D261E] group-hover:text-[#FAF5ED] transition-all duration-300 shadow-sm capitalize">
                            <span>{{ $product->category }}</span>
                            <span class="text-[#9C6D51]/60 group-hover:text-[#FAF5ED]/35 transition-colors duration-300">•</span>
                            <span class="text-[#8F5330] group-hover:text-[#E5A96D] transition-colors duration-300">6 pcs / pkt</span>
                        </span>
                    </div>

                    <!-- Top-Right Save Heart -->
                    <button
                        type="button"
                        class="save-button absolute top-3 right-3 w-9 h-9 rounded-full flex items-center justify-center shadow-sm transition-all cursor-pointer {{ $isSaved ? 'bg-[#C86B52] text-white' : 'bg-white/95 text-[#C86B52] hover:bg-[#C86B52] hover:text-white' }}"
                        aria-label="Save {{ $product->name }}"
                        aria-pressed="{{ $isSaved ? 'true' : 'false' }}">♥</button>
                </div>

                <!-- Product Title, Packet Price & Short Copy -->
                <div class="space-y-2.5 px-0.5">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="font-serif text-xl sm:text-[22px] text-[#3D261E] group-hover:text-[#C97D36] transition-colors leading-snug font-medium">
                            {{ $product->name }}
                        </h2>
                        <div class="text-right shrink-0">
                            <span class="font-serif text-lg font-bold text-[#3D261E] block leading-none">PKR {{ number_format($product->price, 0) }}</span>
                            <span class="text-[10px] font-medium text-[#2A1F1B]/55 block mt-0.5">per packet</span>
                        </div>
                    </div>

                    <p class="text-[13px] text-[#2A1F1B]/70 line-clamp-2 leading-relaxed">
                        {{ $product->description ?? $product->tagline }}
                    </p>

                    <!-- Clean 2-Pill Status Row (Fibre + Stock with Premium Icons) -->
                    <div class="flex items-center justify-between gap-2 pt-1.5 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-[0.01em] px-2.5 py-1 rounded-full border bg-[#FAF3EB] border-[#E6D7C5] text-[#5B3D2C] shadow-[0_1px_2px_rgba(61,38,30,0.03)] group-hover:bg-[#EDF3E9] group-hover:border-[#BDD0B3] group-hover:text-[#3A4D30] transition-all duration-300">
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#9B6B4D] group-hover:text-[#5E7252] transition-colors duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                            <span>{{ $product->dietary_fiber }}g Fibre</span>
                        </span>

                        <span class="product-stock-badge inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-[0.01em] px-2.5 py-1 rounded-full border bg-[#FAF3EB] border-[#E6D7C5] text-[#5B3D2C] shadow-[0_1px_2px_rgba(61,38,30,0.03)] transition-all duration-300 {{ $stockBadgeHoverClass }}">
                            <svg class="stock-icon w-3.5 h-3.5 shrink-0 text-[#9B6B4D] transition-colors duration-300 {{ $stockIconHoverClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16.5 9.4 7.55 4.24" />
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                <polyline points="3.29 7 12 12 20.71 7" />
                                <line x1="12" y1="22" x2="12" y2="12" />
                            </svg>
                            <span class="stock-text">{{ $stockQty > 0 ? "{$stockQty} " . ($stockQty === 1 ? 'pkt' : 'pkts') . " ({$stockPcs} pcs)" : 'Out of stock' }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card Footer Actions -->
            <div class="pt-4 mt-5 border-t border-[#F0E6DA] flex items-center justify-between gap-3">
                <a href="{{ route('nutrition') }}?product={{ urlencode($product->name) }}" class="text-xs font-semibold text-[#A96345] hover:text-[#3D261E] inline-flex items-center gap-1 transition-colors">
                    <span>View Details</span>
                    <span aria-hidden="true">→</span>
                </a>

                <button type="button"
                    onclick="addToCart({ id: {{ $product->id }}, name: '{{ addslashes($product->name) }}', price: {{ $product->price }}, image: '{{ asset($product->image) }}', fiber: '{{ $product->dietary_fiber }}', stock: {{ $stockQty }} }, true)"
                    {{ $stockQty <= 0 ? 'disabled' : '' }}
                    class="add-to-cart-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#3D261E] hover:bg-[#C97D36] disabled:bg-stone-300 disabled:text-stone-500 disabled:cursor-not-allowed text-white font-semibold text-xs transition-all shadow-xs cursor-pointer">
                    <span>{{ $stockQty <= 0 ? 'Sold Out' : '+ Add Packet' }}</span>
                </button>
            </div>
        </article>
        @empty
        <div class="col-span-3 text-center py-16 bg-white border border-[#E8DDCF] rounded-3xl text-stone-500 text-xs">
            No products found in the catalog.
        </div>
        @endforelse
    </div>

    <!-- Packet Rules & PDF Composition Banners -->
    <section class="border-t border-[#3A2721]/15 pt-10 sm:pt-12">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-[#EEF3EB] border border-[#D4E0CD] p-5 shadow-xs">
                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#5E7252]">Packet Packing</span>
                <p class="font-serif text-2xl text-[#3D261E] mt-2">1 Packet = 6 Pieces</p>
                <p class="text-xs text-[#29211E]/70 mt-1">Min 1 packet (6 pcs) · Max 5 packets (30 pcs) per order</p>
            </div>
            <div class="rounded-2xl bg-[#FAF0E4] border border-[#EAD2B9] p-5 shadow-xs">
                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#C97D36]">NutriBalls (20 g)</span>
                <p class="font-serif text-2xl text-[#3D261E] mt-2">1.6–2 g Fibre</p>
                <p class="text-xs text-[#29211E]/70 mt-1">No-bake dates, almonds, walnuts, seeds &amp; coconut</p>
            </div>
            <div class="rounded-2xl bg-[#FDF1EB] border border-[#F2D3C8] p-5 shadow-xs">
                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-[#C86B52]">Preliminary Estimates</span>
                <p class="font-serif text-2xl text-[#3D261E] mt-2">Pilot Formulations</p>
                <p class="text-xs text-[#29211E]/70 mt-1">Full nutrition &amp; allergen breakdown available on View Details</p>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productsRoot = document.getElementById('products');
        const isAuthenticated = productsRoot?.dataset.authenticated === 'true';
        const toggleUrlTemplate = productsRoot?.dataset.toggleUrlTemplate || '';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const cards = [...document.querySelectorAll('.product-card')];
        const search = document.getElementById('productSearch');
        const sort = document.getElementById('sortProducts');
        const filters = [...document.querySelectorAll('.category-filter')];
        let active = 'all';

        function syncProductCardStocks() {
            const cart = JSON.parse(localStorage.getItem('nutribake_cart') || '[]');
            const totalInCart = cart.reduce((acc, i) => acc + (parseInt(i.quantity, 10) || 0), 0);
            const orderLimitReached = totalInCart >= 5;

            cards.forEach(card => {
                const id = card.dataset.id;
                const baseStock = parseInt(card.dataset.stock || '0', 10);
                const inCartItem = cart.find(item => String(item.id) === String(id));
                const inCartQty = inCartItem ? (parseInt(inCartItem.quantity, 10) || 0) : 0;
                const remaining = Math.max(0, baseStock - inCartQty);
                const remainingPcs = remaining * 6;

                const stockBadge = card.querySelector('.product-stock-badge');
                const stockIcon = card.querySelector('.stock-icon');
                const stockText = card.querySelector('.stock-text');
                const addBtn = card.querySelector('.add-to-cart-btn');

                if (stockBadge && stockIcon && stockText) {
                    const baseBadgeClasses = 'product-stock-badge inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-[0.01em] px-2.5 py-1 rounded-full border bg-[#FAF3EB] border-[#E6D7C5] text-[#5B3D2C] shadow-[0_1px_2px_rgba(61,38,30,0.03)] transition-all duration-300';
                    const baseIconClasses = 'stock-icon w-3.5 h-3.5 shrink-0 text-[#9B6B4D] transition-colors duration-300';

                    if (remaining <= 0) {
                        stockText.textContent = 'Out of stock';
                        stockBadge.className = `${baseBadgeClasses} group-hover:bg-[#F9EAE8] group-hover:border-[#DFB4AE] group-hover:text-[#863028]`;
                        stockIcon.setAttribute('class', `${baseIconClasses} group-hover:text-[#B84339]`);
                    } else if (remaining <= 5) {
                        stockText.textContent = `Only ${remaining} ${remaining === 1 ? 'pkt' : 'pkts'} (${remainingPcs} pcs)`;
                        stockBadge.className = `${baseBadgeClasses} group-hover:bg-[#FDF0EC] group-hover:border-[#EABBAE] group-hover:text-[#983D27]`;
                        stockIcon.setAttribute('class', `${baseIconClasses} group-hover:text-[#C86B52]`);
                    } else {
                        stockText.textContent = `${remaining} pkts (${remainingPcs} pcs)`;
                        stockBadge.className = `${baseBadgeClasses} group-hover:bg-[#FDF3E7] group-hover:border-[#E8C59B] group-hover:text-[#8A4C16]`;
                        stockIcon.setAttribute('class', `${baseIconClasses} group-hover:text-[#C97D36]`);
                    }
                }

                if (addBtn) {
                    addBtn.disabled = remaining <= 0 || orderLimitReached;
                    const span = addBtn.querySelector('span');
                    if (span) {
                        span.textContent = remaining <= 0
                            ? 'Sold Out'
                            : (orderLimitReached ? 'Max 5 Pkts' : '+ Add Packet');
                    }
                }
            });
        }

        window.addEventListener('nutribake:cart-updated', syncProductCardStocks);
        syncProductCardStocks();

        function applyButtonState(card, btn, isSaved) {
            card.dataset.saved = String(isSaved);
            btn.setAttribute('aria-pressed', String(isSaved));
            btn.classList.toggle('bg-[#C86B52]', isSaved);
            btn.classList.toggle('text-white', isSaved);
            btn.classList.toggle('bg-white/95', !isSaved);
            btn.classList.toggle('text-[#C86B52]', !isSaved);
        }

        function refreshSavedCount() {
            const savedCount = cards.filter(c => c.dataset.saved === 'true').length;
            const countEl = document.getElementById('savedCount');
            if (countEl) countEl.textContent = savedCount;
        }

        if (!isAuthenticated) {
            try {
                const guestSaved = JSON.parse(localStorage.getItem('nutribake_guest_saved_treats') || '[]');
                const guestIds = new Set(guestSaved.map(item => String(item.id)));
                cards.forEach(card => {
                    const btn = card.querySelector('.save-button');
                    if (btn && guestIds.has(String(card.dataset.id))) {
                        applyButtonState(card, btn, true);
                    }
                });
                refreshSavedCount();
            } catch (e) {}
        }

        function filterProducts() {
            const term = (search?.value || '').trim().toLowerCase();
            const grid = document.getElementById('productGrid');

            const sorted = [...cards].sort((a, b) => {
                const k = sort.value;
                if (k === 'name') {
                    return a.dataset.name.localeCompare(b.dataset.name);
                }
                if (k === 'price') {
                    return +a.dataset[k] - +b.dataset[k];
                }
                return +b.dataset[k] - +a.dataset[k];
            });
            sorted.forEach(c => grid.appendChild(c));

            cards.forEach(c => {
                const matchesCategory = (active === 'all') || (active === 'saved' ? c.dataset.saved === 'true' : c.dataset.category === active);
                const matchesSearch = (c.dataset.name + ' ' + c.dataset.search).toLowerCase().includes(term);
                c.hidden = !(matchesCategory && matchesSearch);
            });
        }

        search?.addEventListener('input', filterProducts);
        sort?.addEventListener('change', filterProducts);

        filters.forEach(btn => btn.addEventListener('click', () => {
            active = btn.dataset.category;
            filters.forEach(b => {
                const on = (b === btn);
                if (on) {
                    b.className = 'category-filter px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold bg-[#3D261E] text-[#FAF5ED] shadow-sm transition-all cursor-pointer';
                } else if (b.dataset.category === 'saved') {
                    b.className = 'category-filter ml-auto px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white hover:bg-[#FDF1EB] text-[#C86B52] border border-[#E6D9CC] transition-all cursor-pointer';
                } else {
                    b.className = 'category-filter px-3.5 sm:px-4 py-1.5 rounded-full text-xs font-semibold bg-white hover:bg-[#FAF0E4] text-[#2A1F1B]/80 border border-[#E6D9CC] transition-all cursor-pointer';
                }
            });
            filterProducts();
        }));

        window.addEventListener('nutribake:saved-updated', function(e) {
            const savedIds = new Set((e.detail?.savedIds || []).map(String));
            cards.forEach(card => {
                const btn = card.querySelector('.save-button');
                if (btn) {
                    applyButtonState(card, btn, savedIds.has(String(card.dataset.id)));
                }
            });
            refreshSavedCount();
            filterProducts();
        });

        document.querySelectorAll('.save-button').forEach(btn => btn.addEventListener('click', async function(e) {
            e.stopPropagation();
            const card = btn.closest('.product-card');
            if (!card) return;

            const productId = card.dataset.id;
            const currentlySaved = card.dataset.saved === 'true';
            const nextSaved = !currentlySaved;

            applyButtonState(card, btn, nextSaved);
            refreshSavedCount();
            filterProducts();

            if (isAuthenticated && toggleUrlTemplate) {
                btn.disabled = true;
                try {
                    const url = toggleUrlTemplate.replace('__ID__', encodeURIComponent(productId));
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();

                    if (response.ok && data.success) {
                        applyButtonState(card, btn, !!data.saved);
                        refreshSavedCount();
                        filterProducts();

                        if (typeof window.syncSavedTreatsDropdown === 'function') {
                            window.syncSavedTreatsDropdown(data.saved_treats || []);
                        }
                        if (typeof showToast === 'function') {
                            showToast('success', data.saved ? 'Treat Saved' : 'Treat Removed', data.message);
                        }
                    } else {
                        throw new Error('Toggle failed');
                    }
                } catch (err) {
                    applyButtonState(card, btn, currentlySaved);
                    refreshSavedCount();
                    filterProducts();
                } finally {
                    btn.disabled = false;
                }
            } else {
                let guestSaved = [];
                try {
                    guestSaved = JSON.parse(localStorage.getItem('nutribake_guest_saved_treats') || '[]');
                } catch (err) {
                    guestSaved = [];
                }

                if (nextSaved) {
                    if (!guestSaved.some(item => String(item.id) === String(productId))) {
                        guestSaved.unshift({
                            id: Number(productId),
                            name: card.dataset.name,
                            price: parseFloat(card.dataset.price) || 0,
                            dietary_fiber: card.dataset.fiber,
                            calories: card.dataset.calories,
                            image: card.dataset.image,
                            nutrition_url: card.dataset.url
                        });
                    }
                } else {
                    guestSaved = guestSaved.filter(item => String(item.id) !== String(productId));
                }

                localStorage.setItem('nutribake_guest_saved_treats', JSON.stringify(guestSaved));
                if (typeof window.syncSavedTreatsDropdown === 'function') {
                    window.syncSavedTreatsDropdown(guestSaved);
                }
            }
        }));
    });
</script>
@endpush