<!-- Reusable Add / Edit Product Multi-Step Modal -->
<div id="addProductModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-[#2A1A14]/60 backdrop-blur-xs animate-in fade-in duration-150 overflow-y-auto" aria-modal="true" role="dialog">
    <div id="addProductModalBox" class="w-full max-w-3xl bg-[#FAF7F2] border border-[#E8DDCF] rounded-3xl p-5 sm:p-7 space-y-6 shadow-2xl max-h-[92vh] overflow-y-auto my-auto">

        <!-- Modal Top Header -->
        <div class="flex items-center justify-between border-b border-[#E8DDCF] pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FAF0E4] text-[#C97D36] flex items-center justify-center border border-[#E8DDCF] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"></path>
                        <path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif text-xl sm:text-2xl text-[#3D261E] font-normal leading-tight" id="productModalHeading">Add New Product</h3>
                    <p class="text-xs text-[#2A1F1B]/60 mt-0.5">Sold in packets (1 packet = 6 pieces; min 1 / max 5 packets per order)</p>
                </div>
            </div>
            <button type="button" onclick="closeProductModal()" class="p-2 rounded-xl text-[#2A1F1B]/60 hover:text-[#3D261E] hover:bg-white transition-colors cursor-pointer">
                ✕
            </button>
        </div>

        <!-- Step Navigation Pills -->
        <div class="flex items-center gap-1.5 p-1 bg-white rounded-2xl border border-[#E8DDCF] overflow-x-auto text-xs font-semibold no-scrollbar">
            <button type="button" onclick="setProductModalStep(1)" id="step-btn-1" class="modal-step-btn px-4 py-2 rounded-xl whitespace-nowrap transition-all flex items-center gap-2 bg-[#3D261E] text-white shadow-xs cursor-pointer">
                <span>1. Basic Info &amp; Stock</span>
            </button>
            <button type="button" onclick="setProductModalStep(2)" id="step-btn-2" class="modal-step-btn px-4 py-2 rounded-xl whitespace-nowrap transition-all flex items-center gap-2 text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <span>2. Nutrition</span>
            </button>
            <button type="button" onclick="setProductModalStep(3)" id="step-btn-3" class="modal-step-btn px-4 py-2 rounded-xl whitespace-nowrap transition-all flex items-center gap-2 text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <span>3. Ingredients &amp; Specs</span>
            </button>
            <button type="button" onclick="setProductModalStep(4)" id="step-btn-4" class="modal-step-btn px-4 py-2 rounded-xl whitespace-nowrap transition-all flex items-center gap-2 text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <span>4. Product Image</span>
            </button>
        </div>

        <!-- Form -->
        <form id="productForm" class="space-y-6" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="editProductId" name="product_id" value="">

            <!-- STEP 1: Basic Info, Packet Price, Stock & Status -->
            <div id="modal-step-1" class="modal-step-content space-y-4 animate-in fade-in duration-150">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#3D261E] mb-1.5">Product Name *</label>
                        <input name="name" id="prodName" required placeholder="e.g. Banana Flour Cupcakes" class="w-full px-3.5 py-2.5 bg-white border rounded-xl text-xs text-[#2A1F1B] focus:outline-none border-[#E8DDCF] focus:border-[#C97D36]" type="text">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1.5">Category *</label>
                        <select name="category" id="prodCategory" required class="w-full px-3.5 py-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36]">
                            <option value="cupcakes">Cupcakes</option>
                            <option value="cookies">Cookies</option>
                            <option value="nutriballs">NutriBalls</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1.5">Monograph Status *</label>
                        <select name="status" id="prodStatus" required class="w-full px-3.5 py-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36]">
                            <option value="Approved" selected>Approved</option>
                            <option value="Testing">Testing</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1.5">Price / Packet (6 pcs) *</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#2A1F1B]/50">PKR</span>
                            <input name="price" id="prodPrice" required min="0" step="any" placeholder="180" class="w-full pl-12 pr-3.5 py-2.5 bg-white border rounded-xl text-xs text-[#2A1F1B] focus:outline-none font-semibold border-[#E8DDCF] focus:border-[#C97D36]" type="number">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1.5">Available Packets (1 pkt = 6 pcs) *</label>
                        <input name="stock_quantity" id="prodStockQuantity" required min="0" step="1" value="20" placeholder="e.g. 20" class="w-full px-3.5 py-2.5 bg-white border rounded-xl text-xs text-[#2A1F1B] focus:outline-none font-semibold border-[#E8DDCF] focus:border-[#C97D36]" type="number">
                        <span id="prodStockPiecesHint" class="text-[10px] text-[#5E7252] font-medium block mt-1">= 120 pieces</span>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-[#3D261E] mb-1.5">Tagline / Key Claim</label>
                        <input name="tagline" id="prodTagline" placeholder="e.g. Pilot bakery treat (6 pieces per packet)" class="w-full px-3.5 py-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36]" type="text">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1.5">Description</label>
                    <textarea name="description" id="prodDescription" rows="3" placeholder="Describe taste & texture..." class="w-full px-3.5 py-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36]"></textarea>
                </div>
            </div>

            <!-- STEP 2: Nutrition Stats -->
            <div id="modal-step-2" class="modal-step-content space-y-4 hidden animate-in fade-in duration-150">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1">Calories (kcal) *</label>
                        <input name="calories" id="prodCalories" required type="number" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs font-mono font-bold" value="160">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#5E7252] mb-1">Dietary Fiber (g) *</label>
                        <input name="dietary_fiber" id="prodFiber" required type="number" step="0.1" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs font-mono font-bold text-[#5E7252]" value="1.8">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#C97D36] mb-1">RS2 Starch (g) *</label>
                        <input name="rs2_starch" id="prodRS2" required type="number" step="0.1" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs font-mono font-bold text-[#C97D36]" value="0.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1">Plant Protein (g)</label>
                        <input name="protein" id="prodProtein" type="number" step="0.1" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs font-mono" value="1.7">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1">Natural Sugars (g)</label>
                        <input name="sugars" id="prodSugars" type="number" step="0.1" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs font-mono" value="7.0">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#3D261E] mb-1">Serving Net Wt</label>
                        <input name="serving_size" id="prodServing" type="text" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs" value="1 Packet (6 pcs)">
                    </div>
                </div>
            </div>

            <!-- STEP 3: Ingredients & Specs -->
            <div id="modal-step-3" class="modal-step-content space-y-4 hidden animate-in fade-in duration-150">
                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1">Ingredients</label>
                    <input name="ingredients" id="prodIngredients" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs" placeholder="e.g. Dates (50%), Almonds (15%), Walnuts (15%), Mixed seeds (10%), Crushed coconut (10%)">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1">Allergen Flags</label>
                    <input name="allergens" id="prodAllergens" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs" placeholder="e.g. Tree nuts (almonds and walnuts); seeds depending on formulation.">
                </div>
            </div>

            <!-- STEP 4: Product Image -->
            <div id="modal-step-4" class="modal-step-content space-y-4 hidden animate-in fade-in duration-150">
                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1">Or Default Asset Image URL</label>
                    <input name="image_url" id="prodImageUrl" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs font-mono" value="/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp">
                </div>
                <div class="p-6 border-2 border-dashed border-[#E8DDCF] rounded-2xl text-center bg-white relative hover:border-[#C97D36] transition-colors">
                    <input type="file" name="image_file" id="prodImageFileInput" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <p id="prodImageUploadLabel" class="text-xs text-[#2A1F1B]/70 font-semibold pointer-events-none">Click or Drag &amp; Drop fresh product image here</p>
                    <span class="text-[10px] text-[#2A1F1B]/40 block mt-1">PNG, JPG, WEBP up to 2MB</span>
                </div>
            </div>

            <!-- Modal Action Footer Buttons -->
            <div class="flex items-center justify-between pt-4 border-t border-[#E8DDCF]">
                <div id="modalStepCountLabel" class="text-xs text-[#2A1F1B]/60 font-mono">Step 1 of 4</div>

                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="closeProductModal()" class="px-4 py-2 border border-[#E8DDCF] bg-white hover:bg-[#FAF0E4] text-[#3D261E] rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                        Cancel
                    </button>

                    <button type="button" id="prevModalStepBtn" onclick="nextProductModalStep(-1)" class="hidden px-4 py-2 border border-[#E8DDCF] bg-[#FAF7F2] hover:bg-white text-[#3D261E] rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                        ← Back
                    </button>

                    <button type="button" id="nextModalStepBtn" onclick="nextProductModalStep(1)" class="px-4 py-2 bg-[#FAF0E4] hover:bg-[#3D261E] text-[#3D261E] hover:text-white rounded-xl text-xs font-semibold transition-colors border border-[#E8DDCF] cursor-pointer">
                        Next Section →
                    </button>

                    <button type="submit" id="submitProductBtn" class="hidden px-5 py-2 bg-[#3D261E] hover:bg-[#2A1A14] text-white rounded-xl text-xs font-semibold items-center gap-1.5 transition-colors shadow-sm cursor-pointer">
                        <span id="submitProductBtnText">Publish Product</span>
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

<script>
    let currentModalStep = 1;

    function updateModalStockPiecesHint() {
        const qty = Math.max(0, parseInt(document.getElementById('prodStockQuantity')?.value || '0', 10) || 0);
        const hint = document.getElementById('prodStockPiecesHint');
        if (hint) hint.textContent = `= ${qty * 6} pieces`;
    }

    function openProductModal() {
        document.getElementById('productForm').reset();
        document.getElementById('editProductId').value = '';
        document.getElementById('prodStatus').value = 'Approved';
        document.getElementById('prodStockQuantity').value = '20';
        updateModalStockPiecesHint();
        document.getElementById('productModalHeading').textContent = 'Add New Product';
        document.getElementById('submitProductBtnText').textContent = 'Publish Product';
        document.getElementById('addProductModal')?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        setProductModalStep(1);
    }

    async function openEditProductModal(productId) {
        openProductModal();
        document.getElementById('productModalHeading').textContent = 'Edit Product Formulation';
        document.getElementById('submitProductBtnText').textContent = 'Update Product';
        document.getElementById('editProductId').value = productId;

        try {
            const res = await fetch(`/admin/products/${productId}`, {
                headers: {
                    'Accept': 'application/json'
                }
            });
            const p = await res.json();

            document.getElementById('prodName').value = p.name || '';
            document.getElementById('prodCategory').value = p.category || 'cupcakes';
            document.getElementById('prodStatus').value = p.status || 'Approved';
            document.getElementById('prodPrice').value = p.price || '';
            document.getElementById('prodStockQuantity').value = p.stock_quantity ?? 0;
            updateModalStockPiecesHint();
            document.getElementById('prodTagline').value = p.tagline || '';
            document.getElementById('prodDescription').value = p.description || '';
            document.getElementById('prodCalories').value = p.calories || '';
            document.getElementById('prodFiber').value = p.dietary_fiber || '';
            document.getElementById('prodRS2').value = p.rs2_starch || '';
            document.getElementById('prodProtein').value = p.protein || '';
            document.getElementById('prodSugars').value = p.sugars || '';
            document.getElementById('prodServing').value = p.serving_size || '';
            document.getElementById('prodIngredients').value = p.ingredients || '';
            document.getElementById('prodAllergens').value = p.allergens || '';
            document.getElementById('prodImageUrl').value = p.image || '';
        } catch (e) {
            console.error(e);
        }
    }

    function closeProductModal() {
        document.getElementById('addProductModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        document.getElementById('productForm').reset();
        document.getElementById('editProductId').value = '';
    }

    function setProductModalStep(step) {
        currentModalStep = step;
        for (let i = 1; i <= 4; i++) {
            const content = document.getElementById('modal-step-' + i);
            const btn = document.getElementById('step-btn-' + i);
            if (content) content.classList.toggle('hidden', i !== step);
            if (btn) {
                btn.className = (i === step) ?
                    "modal-step-btn px-4 py-2 rounded-xl whitespace-nowrap transition-all flex items-center gap-2 bg-[#3D261E] text-white shadow-xs cursor-pointer" :
                    "modal-step-btn px-4 py-2 rounded-xl whitespace-nowrap transition-all flex items-center gap-2 text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer";
            }
        }

        const label = document.getElementById('modalStepCountLabel');
        const prevBtn = document.getElementById('prevModalStepBtn');
        const nextBtn = document.getElementById('nextModalStepBtn');
        const submitBtn = document.getElementById('submitProductBtn');

        if (label) label.textContent = `Step ${step} of 4`;
        if (prevBtn) prevBtn.classList.toggle('hidden', step === 1);
        if (nextBtn) nextBtn.classList.toggle('hidden', step === 4);
        if (submitBtn) submitBtn.classList.toggle('hidden', step !== 4);
    }

    function nextProductModalStep(delta) {
        const target = currentModalStep + delta;
        if (target >= 1 && target <= 4) {
            setProductModalStep(target);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const productForm = document.getElementById('productForm');
        const fileInput = document.getElementById('prodImageFileInput');
        const fileLabel = document.getElementById('prodImageUploadLabel');
        const stockInput = document.getElementById('prodStockQuantity');

        stockInput?.addEventListener('input', updateModalStockPiecesHint);

        fileInput?.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                fileLabel.textContent = "Selected: " + this.files[0].name;
            }
        });

        productForm?.addEventListener('submit', async function(e) {
            e.preventDefault();
            const submitBtn = document.getElementById('submitProductBtn');
            const submitBtnText = document.getElementById('submitProductBtnText');
            submitBtn.disabled = true;

            const editId = document.getElementById('editProductId').value;
            const isEditing = Boolean(editId);
            submitBtnText.textContent = isEditing ? 'Updating...' : 'Publishing...';

            const formData = new FormData(productForm);
            if (isEditing) {
                formData.append('_method', 'PUT');
            }

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                document.querySelector('input[name="_token"]')?.value;

            const url = isEditing ? `/admin/products/${editId}` : "{{ route('admin.products.store') }}";

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    if (typeof showToast === 'function') {
                        showToast('success', 'Success!', data.message);
                    } else {
                        alert("✓ " + data.message);
                    }
                    closeProductModal();

                    if (isEditing) {
                        const row = document.getElementById(`product-row-${editId}`);
                        if (row && data.product) {
                            const p = data.product;
                            row.dataset.name = p.name.toLowerCase();
                            row.dataset.category = p.category.toLowerCase();
                            row.dataset.status = (p.status || 'Approved').toLowerCase();
                            row.dataset.ingredients = (p.ingredients || '').toLowerCase();

                            row.querySelector('.product-row-name').textContent = p.name;
                            row.querySelector('.product-row-meta').textContent = `${p.serving_size || '1 Serving'} • ${p.calories} kcal`;
                            row.querySelector('.product-row-cat').textContent = p.category;
                            row.querySelector('.product-row-price').textContent = `PKR ${parseFloat(p.price).toLocaleString()} / pkt`;
                            row.querySelector('.product-row-fiber').textContent = `+${p.dietary_fiber}g Fiber`;
                            row.querySelector('.product-row-rs2').textContent = `+${p.rs2_starch}g RS2`;

                            const stockEl = row.querySelector('.product-row-stock');
                            if (stockEl) {
                                const qty = parseInt(p.stock_quantity ?? 0, 10);
                                stockEl.textContent = qty > 0 ? `${qty} ${qty === 1 ? 'pkt' : 'pkts'} (${qty * 6} pcs)` : 'Out of stock';
                                stockEl.className = qty > 5 ?
                                    'product-row-stock inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-full border bg-[#EEF3EB] border-[#D4E0CD] text-[#5E7252]' :
                                    (qty > 0 ?
                                        'product-row-stock inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-full border bg-amber-50 border-amber-200 text-amber-700' :
                                        'product-row-stock inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-full border bg-rose-50 border-rose-200 text-rose-700');
                            }

                            const statusEl = row.querySelector('.product-row-status');
                            const st = p.status || 'Approved';
                            statusEl.textContent = st;
                            let stClass = 'bg-[#EEF3EB] border-[#D4E0CD] text-[#5E7252]';
                            if (st.toLowerCase() === 'testing') stClass = 'bg-amber-50 border-amber-200 text-amber-700';
                            if (st.toLowerCase() === 'pending') stClass = 'bg-[#FAF0E4] border-[#E8DDCF] text-[#C97D36]';
                            statusEl.className = `product-row-status inline-block text-[11px] font-semibold px-2.5 py-0.5 rounded-full border ${stClass}`;

                            if (p.image) {
                                row.querySelector('.product-row-img').src = p.image;
                            }
                        }
                    } else {
                        sessionStorage.setItem('admin_active_tab', 'formulation');
                        window.location.hash = 'formulation';
                        setTimeout(() => window.location.reload(), 800);
                    }
                } else {
                    alert("Error: " + (data.message || 'Validation failed. Check inputs.'));
                }
            } catch (err) {
                console.error(err);
                alert("Server error while saving product.");
            } finally {
                submitBtn.disabled = false;
                submitBtnText.textContent = isEditing ? 'Update Product' : 'Publish Product';
            }
        });
    });
</script>