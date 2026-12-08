<!-- Formulation Table and Management Panel -->
<div id="admin-section-formulation" class="admin-panel space-y-6 hidden animate-in fade-in duration-150">
    <!-- Table Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#E8DDCF] pb-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight">Products Formulation Catalog</h2>
                <span class="px-2.5 py-0.5 bg-[#FAF0E4] text-[#3D261E] rounded-full text-xs font-bold border border-[#E8DDCF]" id="totalCatalogBadge">
                    {{ isset($products) ? $products->count() : 0 }}
                </span>
            </div>
            <p class="text-xs text-[#2A1F1B]/60 mt-1">Manage pilot monographs, packet pricing (1 packet = 6 pieces), stock packets, and status.</p>
        </div>
        <button type="button" onclick="openProductModal()" class="px-4 py-2.5 bg-[#3D261E] hover:bg-[#2A1A14] text-white rounded-xl text-xs font-semibold flex items-center gap-2 transition-colors shadow-sm self-start sm:self-center cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"></path>
                <path d="M12 5v14"></path>
            </svg>
            <span>Add Product</span>
        </button>
    </div>

    <!-- Search & Filters Strip -->
    <div class="flex flex-col sm:flex-row gap-3 justify-between items-stretch sm:items-center">
        <div class="relative flex-1 max-w-md">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#3D261E]/40">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.34-4.34"></path>
            </svg>
            <input id="adminTableSearch" placeholder="Search by name, category, status or ingredients..." class="w-full pl-10 pr-4 py-2 bg-white border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] placeholder-[#2A1F1B]/40 focus:outline-none focus:border-[#C97D36]" type="text">
        </div>

        <div class="flex items-center gap-2 overflow-x-auto">
            <div class="flex items-center gap-1 p-1 bg-white rounded-xl border border-[#E8DDCF] text-xs font-semibold" id="categoryFilterContainer">
                <button type="button" class="admin-cat-filter px-3 py-1.5 rounded-lg whitespace-nowrap capitalize transition-all bg-[#3D261E] text-white shadow-2xs cursor-pointer" data-category="all">All</button>
                <button type="button" class="admin-cat-filter px-3 py-1.5 rounded-lg whitespace-nowrap capitalize transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] cursor-pointer" data-category="cupcakes">Cupcakes</button>
                <button type="button" class="admin-cat-filter px-3 py-1.5 rounded-lg whitespace-nowrap capitalize transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] cursor-pointer" data-category="cookies">Cookies</button>
                <button type="button" class="admin-cat-filter px-3 py-1.5 rounded-lg whitespace-nowrap capitalize transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] cursor-pointer" data-category="nutriballs">NutriBalls</button>
            </div>
        </div>
    </div>

    <!-- Products Data Table -->
    <div class="bg-white border border-[#E8DDCF] rounded-2xl overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF7F2] border-b border-[#E8DDCF] text-[#3D261E] font-bold text-[11px]">
                    <tr>
                        <th class="p-3.5 pl-5">Product</th>
                        <th class="p-3.5">Category</th>
                        <th class="p-3.5">Price / Packet (6 pcs)</th>
                        <th class="p-3.5">Stock (Packets)</th>
                        <th class="p-3.5">Nutrition Focus</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5 pr-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F2ECE4] text-[#2A1F1B]" id="adminTableBody">

                    @forelse($products as $product)
                    @php
                    $status = $product->status ?? 'Approved';
                    $statusClasses = match(strtolower($status)) {
                        'approved' => 'bg-[#EEF3EB] border-[#D4E0CD] text-[#5E7252]',
                        'testing'  => 'bg-amber-50 border-amber-200 text-amber-700',
                        default    => 'bg-[#FAF0E4] border-[#E8DDCF] text-[#C97D36]'
                    };
                    $stockQty = (int) ($product->stock_quantity ?? 0);
                    $stockPcs = $stockQty * 6;
                    $stockClasses = $stockQty > 5
                        ? 'bg-[#EEF3EB] border-[#D4E0CD] text-[#5E7252]'
                        : ($stockQty > 0 ? 'bg-amber-50 border-amber-200 text-amber-700' : 'bg-rose-50 border-rose-200 text-rose-700');
                    @endphp
                    <tr class="admin-table-row hover:bg-[#FAF7F2]/60 transition-colors"
                        id="product-row-{{ $product->id }}"
                        data-name="{{ strtolower($product->name) }}"
                        data-category="{{ strtolower($product->category) }}"
                        data-status="{{ strtolower($status) }}"
                        data-ingredients="{{ strtolower($product->ingredients ?? '') }}">

                        <!-- Product Name & Thumbnail -->
                        <td class="p-3.5 pl-5 flex items-center gap-3">
                            <img alt="{{ $product->name }}" class="product-row-img w-12 h-12 rounded-xl object-cover border border-[#E8DDCF] shrink-0 bg-[#FAF0E4]" src="{{ asset($product->image) }}" onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                            <div>
                                <span class="product-row-name font-serif text-sm font-medium text-[#3D261E] block">{{ $product->name }}</span>
                                <span class="product-row-meta text-[11px] text-[#2A1F1B]/60">
                                    {{ $product->serving_size ?? '1 Serving' }} • {{ $product->calories }} kcal
                                </span>
                            </div>
                        </td>

                        <!-- Category Badge -->
                        <td class="p-3.5 capitalize text-xs text-[#2A1F1B]/80 font-medium">
                            <span class="product-row-cat px-2.5 py-1 bg-[#FAF7F2] rounded-lg border border-[#E8DDCF]">
                                {{ $product->category }}
                            </span>
                        </td>

                        <!-- Price per Packet -->
                        <td class="product-row-price p-3.5 font-semibold text-[#3D261E] whitespace-nowrap">
                            PKR {{ number_format($product->price, 0) }} / pkt
                        </td>

                        <!-- Stock in Packets & Pieces -->
                        <td class="p-3.5 whitespace-nowrap">
                            <span class="product-row-stock inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-full border {{ $stockClasses }}">
                                {{ $stockQty > 0 ? "{$stockQty} " . ($stockQty === 1 ? 'pkt' : 'pkts') . " ({$stockPcs} pcs)" : 'Out of stock' }}
                            </span>
                        </td>

                        <!-- Nutrition Focus -->
                        <td class="p-3.5 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="product-row-fiber font-bold text-[#5E7252]">+{{ $product->dietary_fiber }}g Fiber</span>
                                <span class="text-[#2A1F1B]/40">•</span>
                                <span class="product-row-rs2 font-bold text-[#C97D36]">+{{ $product->rs2_starch }}g RS2</span>
                            </div>
                        </td>

                        <!-- Status Badge -->
                        <td class="p-3.5">
                            <span class="product-row-status inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-full border {{ $statusClasses }}">
                                {{ $status }}
                            </span>
                        </td>

                        <!-- Action Buttons -->
                        <td class="p-3.5 pr-5 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" onclick="openEditProductModal({{ $product->id }})" class="px-2.5 py-1.5 bg-[#FAF0E4] hover:bg-[#3D261E] text-[#3D261E] hover:text-white rounded-lg text-xs font-semibold flex items-center gap-1 transition-colors border border-[#E8DDCF] cursor-pointer" title="Edit Formulation">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                        <path d="m15 5 4 4"></path>
                                    </svg>
                                    <span>Edit</span>
                                </button>

                                <button type="button" onclick="copyProductDetails('{{ addslashes($product->name) }}', '{{ $product->category }}', '{{ $product->price }}', '{{ $product->dietary_fiber }}')" class="p-1.5 hover:bg-[#FAF7F2] text-[#2A1F1B]/60 hover:text-[#3D261E] rounded-lg transition-colors cursor-pointer" title="Copy Details">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect>
                                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>
                                    </svg>
                                </button>

                                <button type="button" onclick="deleteProduct({{ $product->id }})" class="p-1.5 hover:bg-rose-50 text-[#2A1F1B]/50 hover:text-rose-600 rounded-lg transition-colors cursor-pointer" title="Delete Product">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18"></path>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyCatalogRow">
                        <td colspan="7" class="p-8 text-center text-xs text-[#2A1F1B]/50">
                            No products found in the formulation catalog. Click <strong>"+ Add Product"</strong> to register the first monograph.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function getAdminCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value || '';
    }

    async function deleteProduct(productId) {
        if (!confirm('Are you sure you want to permanently delete this formulation product?')) return;

        const token = getAdminCsrfToken();

        try {
            const response = await fetch(`/admin/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ _token: token })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                const row = document.getElementById(`product-row-${productId}`);
                if (row) {
                    row.style.opacity = '0';
                    setTimeout(() => row.remove(), 250);
                }

                const badge = document.getElementById('totalCatalogBadge');
                if (badge) {
                    const currentCount = parseInt(badge.textContent) || 1;
                    badge.textContent = Math.max(0, currentCount - 1);
                }

                if (typeof showToast === 'function') {
                    showToast('success', 'Deleted', data.message || 'Product removed successfully.');
                } else {
                    alert('✓ ' + (data.message || 'Product removed successfully.'));
                }
            } else {
                alert('Could not delete product: ' + (data.message || 'Error occurred'));
            }
        } catch (error) {
            console.error(error);
            alert('Server error occurred while deleting.');
        }
    }

    function copyProductDetails(name, cat, price, fiber) {
        const text = `${name} (${cat}) - PKR ${price}/packet (6 pcs) - Fiber: +${fiber}g`;
        navigator.clipboard.writeText(text);
        if (typeof showToast === 'function') {
            showToast('success', 'Copied!', 'Product details copied to clipboard.');
        } else {
            alert(`Copied to clipboard:\n${text}`);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('adminTableSearch');
        const filterBtns = document.querySelectorAll('.admin-cat-filter');
        let activeCategory = 'all';

        function applyTableFilters() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('.admin-table-row');

            rows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const category = row.getAttribute('data-category') || '';
                const status = row.getAttribute('data-status') || '';
                const ingredients = row.getAttribute('data-ingredients') || '';

                const matchesSearch = !query || name.includes(query) || category.includes(query) || status.includes(query) || ingredients.includes(query);
                const matchesCategory = (activeCategory === 'all') || (category === activeCategory);

                row.classList.toggle('hidden', !(matchesSearch && matchesCategory));
            });
        }

        searchInput?.addEventListener('input', applyTableFilters);

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                activeCategory = this.getAttribute('data-category');

                filterBtns.forEach(b => {
                    b.className = 'admin-cat-filter px-3 py-1.5 rounded-lg whitespace-nowrap capitalize transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] cursor-pointer';
                });
                this.className = 'admin-cat-filter px-3 py-1.5 rounded-lg whitespace-nowrap capitalize transition-all bg-[#3D261E] text-white shadow-2xs cursor-pointer';

                applyTableFilters();
            });
        });

        const savedTab = sessionStorage.getItem('admin_active_tab') || (window.location.hash ? window.location.hash.replace('#', '') : null);
        if (savedTab && typeof switchAdminTab === 'function') {
            sessionStorage.removeItem('admin_active_tab');
            switchAdminTab(savedTab);
        }
    });
</script>