@php
    $trials = $sensoryTrials ?? collect();
    $avgOverall = $trials->count() > 0 ? round($trials->avg('overall_score'), 1) : 96.1;
    $avgHedonic = $trials->count() > 0 ? round($trials->avg('hedonic_rating'), 1) : 8.8;
    $avgTexture = $trials->count() > 0 ? round($trials->avg('texture_score'), 1) : 96.5;
    $avgTaste   = $trials->count() > 0 ? round($trials->avg('taste_score'), 1) : 95.8;
@endphp

<!-- Sensory Evaluation & Hedonic Tasting Lab Panel -->
<div id="admin-section-sensory" class="admin-panel space-y-8 hidden animate-in fade-in duration-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#3A2721]/15 pb-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Quality Assurance Protocol</span>
            <h3 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight">Sensory Evaluation &amp; Hedonic Tasting Lab</h3>
            <p class="font-mono text-xs text-[#29211E]/70 mt-1">Standardized descriptive sensory testing conducted by Dept of Nutrition &amp; Food Science, University of Sindh.</p>
        </div>
        
        <!-- Record Button -->
        <button type="button" onclick="openSensoryModal()" class="px-5 py-2.5 bg-[#3D261E] hover:bg-[#2A1C18] text-[#FAF5ED] text-xs font-mono uppercase tracking-wider font-semibold transition-colors flex items-center gap-2 self-start sm:self-auto shrink-0 rounded-xl shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"></path>
                <path d="M12 5v14"></path>
            </svg>
            <span>Record Panel Evaluation</span>
        </button>
    </div>

    <!-- Dynamic 4 Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="p-4 sm:p-5 bg-[#FAF5ED] border border-[#3A2721]/15 rounded-2xl">
            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#29211E]/60 block">Cumulative Acceptability</span>
            <span class="text-2xl sm:text-3xl font-serif text-[#5E7252] mt-1 block font-semibold">{{ $avgOverall }}%</span>
            <span class="font-mono text-[10px] text-[#29211E]/60">Acceptance Threshold &gt;90%</span>
        </div>
        <div class="p-4 sm:p-5 bg-[#FAF5ED] border border-[#3A2721]/15 rounded-2xl">
            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#29211E]/60 block">Hedonic 9-Point Scale</span>
            <span class="text-2xl sm:text-3xl font-serif text-[#3D261E] mt-1 block font-semibold">{{ $avgHedonic }} / 9</span>
            <span class="font-mono text-[10px] text-[#5E7252] font-bold">"Like Very Much" Range</span>
        </div>
        <div class="p-4 sm:p-5 bg-[#FAF5ED] border border-[#3A2721]/15 rounded-2xl">
            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#29211E]/60 block">Crumb Texture &amp; Elasticity</span>
            <span class="text-2xl sm:text-3xl font-serif text-[#3D261E] mt-1 block font-semibold">{{ $avgTexture }}%</span>
            <span class="font-mono text-[10px] text-[#29211E]/60">Moisture retention verified</span>
        </div>
        <div class="p-4 sm:p-5 bg-[#FAF5ED] border border-[#3A2721]/15 rounded-2xl">
            <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#29211E]/60 block">Taste &amp; Flavor Masking</span>
            <span class="text-2xl sm:text-3xl font-serif text-[#A96345] mt-1 block font-semibold">{{ $avgTaste }}%</span>
            <span class="font-mono text-[10px] text-[#29211E]/60">Zero astringency detected</span>
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="border border-[#3A2721]/15 overflow-hidden bg-white rounded-3xl shadow-sm">
        <div class="p-4 bg-[#FAF5ED] border-b border-[#3A2721]/15 flex items-center justify-between">
            <span class="font-mono text-[10.5px] uppercase tracking-wider font-bold text-[#3D261E]" id="sensoryTotalBadge">
                Recorded Sensory Panels ({{ $trials->count() }})
            </span>
            <span class="font-mono text-[10px] text-[#29211E]/60">ISO 8586 Sensory Analysis Compliance</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs font-mono">
                <thead class="bg-[#FAF5ED]/50 border-b border-[#3A2721]/10 text-[#3D261E] uppercase tracking-wider text-[9px] font-bold">
                    <tr>
                        <th class="p-3.5">Formulation &amp; Batch</th>
                        <th class="p-3.5">Panelist &amp; Role</th>
                        <th class="p-3.5">Taste</th>
                        <th class="p-3.5">Texture</th>
                        <th class="p-3.5">Aroma</th>
                        <th class="p-3.5">Overall</th>
                        <th class="p-3.5">Hedonic</th>
                        <th class="p-3.5">Panel Notes</th>
                        <th class="p-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#3A2721]/10 bg-white" id="sensoryTableBody">
                    @forelse($trials as $trial)
                    <tr class="hover:bg-[#FAF5ED]/40 transition-colors" id="sensory-row-{{ $trial->id }}">
                        <td class="p-3.5">
                            <span class="trial-formulation font-sans font-medium text-[#3D261E] text-xs block">{{ $trial->formulation_name }}</span>
                            <span class="trial-batch text-[10px] text-[#5E7252] font-bold">[{{ $trial->batch_number }}]</span>
                        </td>
                        <td class="p-3.5">
                            <span class="trial-panelist text-xs text-[#29211E] block font-sans font-semibold">{{ $trial->panelist_name }}</span>
                            <span class="trial-role text-[9.5px] text-[#29211E]/60 block">{{ $trial->panelist_role }}</span>
                            <span class="text-[9px] text-[#29211E]/40">{{ $trial->created_at ? $trial->created_at->format('F d, Y') : 'Recent' }}</span>
                        </td>
                        <td class="trial-taste p-3.5 text-[#3D261E] font-bold">{{ $trial->taste_score }}%</td>
                        <td class="trial-texture p-3.5 text-[#3D261E] font-bold">{{ $trial->texture_score }}%</td>
                        <td class="trial-aroma p-3.5 text-[#3D261E] font-bold">{{ $trial->aroma_score }}%</td>
                        <td class="p-3.5">
                            <span class="trial-overall font-bold text-[#5E7252] text-sm">{{ $trial->overall_score }}%</span>
                        </td>
                        <td class="trial-hedonic p-3.5 font-bold text-[#A96345]">{{ $trial->hedonic_rating }} / 9</td>
                        <td class="trial-notes p-3.5 max-w-xs font-sans text-xs text-[#29211E]/80 leading-snug">
                            {{ $trial->notes }}
                        </td>
                        <td class="p-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <!-- Edit Button -->
                                <button type="button" onclick="openEditSensoryModal({{ $trial->id }})" class="p-1.5 text-[#3D261E]/60 hover:text-[#C97D36] hover:bg-[#FAF0E4] rounded-lg transition-colors" title="Edit Record">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                        <path d="m15 5 4 4"></path>
                                    </svg>
                                </button>
                                <!-- Delete Button -->
                                <button type="button" onclick="deleteSensoryTrial({{ $trial->id }})" class="p-1.5 text-[#29211E]/40 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Delete Record">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18"></path><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="p-8 text-center text-xs text-[#29211E]/50 font-sans">
                            No sensory trial records found. Click "+ Record Panel Evaluation" to add the first assay.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= RECORD / EDIT SENSORY EVALUATION MODAL ================= -->
<div id="recordSensoryModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-[#29211E]/60 backdrop-blur-xs animate-in fade-in duration-150 overflow-y-auto">
    <div class="w-full max-w-lg bg-[#FAF5ED] border border-[#3A2721] p-4 sm:p-7 space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto my-auto rounded-3xl">
        <div class="flex items-center justify-between border-b border-[#3A2721]/10 pb-3">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block" id="sensoryModalSubtitle">Sensory Trial Log</span>
                <h4 class="font-serif text-2xl text-[#3A2721] font-normal" id="sensoryModalTitle">Record Trained Panel Evaluation</h4>
            </div>
            <button type="button" onclick="closeSensoryModal()" class="font-mono text-xs uppercase hover:text-[#A96345] px-2 py-1 rounded-lg">✕</button>
        </div>

        <form id="recordSensoryForm" class="space-y-4 text-xs font-mono">
            @csrf
            <!-- Hidden ID for Edit Mode -->
            <input type="hidden" id="editSensoryId" name="trial_id" value="">

            <div>
                <label class="block uppercase tracking-wider font-bold text-[#3A2721] mb-1">Product Formulation *</label>
                <select name="formulation_and_batch" id="inputFormulation" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 font-sans text-xs rounded-xl focus:outline-none focus:border-[#C97D36]">
                    @if(isset($products) && $products->count() > 0)
                        @foreach($products as $p)
                            <option value="{{ $p->name }} [NB-{{ date('Y') }}-{{ strtoupper(substr($p->category, 0, 3)) }}-{{ str_pad($p->id, 2, '0', STR_PAD_LEFT) }}]">
                                {{ $p->name }} [NB-{{ date('Y') }}-{{ strtoupper(substr($p->category, 0, 3)) }}-{{ str_pad($p->id, 2, '0', STR_PAD_LEFT) }}]
                            </option>
                        @endforeach
                    @else
                        <option value="Golden Crumb Cupcakes [NB-2026-CUP-01]">Golden Crumb Cupcakes [NB-2026-CUP-01]</option>
                        <option value="Cocolina Cookies [NB-2026-COK-02]">Cocolina Cookies [NB-2026-COK-02]</option>
                        <option value="Nutri Balls [NB-2026-BAL-03]">Nutri Balls [NB-2026-BAL-03]</option>
                    @endif
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block uppercase tracking-wider font-bold text-[#3A2721] mb-1">Panelist Name *</label>
                    <input name="panelist_name" id="inputPanelist" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 font-sans text-xs rounded-xl focus:outline-none focus:border-[#C97D36]" type="text" placeholder="e.g. Lydia Shaloom">
                </div>
                <div>
                    <label class="block uppercase tracking-wider font-bold text-[#3A2721] mb-1">Evaluation Classification *</label>
                    <select name="panelist_role" id="inputRole" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 text-xs rounded-xl focus:outline-none focus:border-[#C97D36]">
                        <option value="Trained Descriptive">Trained Descriptive Panel</option>
                        <option value="Student Researcher">Student Researcher</option>
                        <option value="Faculty Supervisor">Faculty Supervisor</option>
                        <option value="Consumer Hedonic">Consumer Hedonic Tester</option>
                    </select>
                </div>
            </div>

            <!-- Organoleptic Attribute Scores -->
            <div class="p-4 bg-white border border-[#3A2721]/15 space-y-3 rounded-2xl">
                <span class="font-bold text-[#3A2721] text-[10px] uppercase tracking-wider block">Organoleptic Attribute Scores (60-100 Scale)</span>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-[10px] uppercase text-[#29211E]/70">Taste Score</span>
                            <span id="displayTaste" class="font-bold text-[#5E7252]">94%</span>
                        </div>
                        <input name="taste_score" id="inputTaste" min="60" max="100" class="w-full accent-[#3A2721] cursor-pointer" type="range" value="94">
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-[10px] uppercase text-[#29211E]/70">Texture / Crumb</span>
                            <span id="displayTexture" class="font-bold text-[#5E7252]">95%</span>
                        </div>
                        <input name="texture_score" id="inputTexture" min="60" max="100" class="w-full accent-[#3A2721] cursor-pointer" type="range" value="95">
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-[10px] uppercase text-[#29211E]/70">Aroma</span>
                            <span id="displayAroma" class="font-bold text-[#5E7252]">93%</span>
                        </div>
                        <input name="aroma_score" id="inputAroma" min="60" max="100" class="w-full accent-[#3A2721] cursor-pointer" type="range" value="93">
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-[10px] uppercase text-[#29211E]/70">Appearance</span>
                            <span id="displayAppearance" class="font-bold text-[#5E7252]">96%</span>
                        </div>
                        <input name="appearance_score" id="inputAppearance" min="60" max="100" class="w-full accent-[#3A2721] cursor-pointer" type="range" value="96">
                    </div>
                </div>

                <div class="pt-2 border-t border-[#3A2721]/10">
                    <div class="flex justify-between mb-1">
                        <span class="text-[10px] uppercase font-bold text-[#A96345]">Hedonic 9-Point Rating</span>
                        <span id="displayHedonic" class="font-bold text-[#A96345]">8.7 / 9</span>
                    </div>
                    <input name="hedonic_rating" id="inputHedonic" min="6.0" max="9.0" step="0.1" class="w-full accent-[#A96345] cursor-pointer" type="range" value="8.7">
                </div>
            </div>

            <div>
                <label class="block uppercase tracking-wider font-bold text-[#3A2721] mb-1">Descriptive Panelist Notes *</label>
                <textarea name="notes" id="inputNotes" rows="3" required placeholder="e.g. Fine cell crumb structure, clean finish, complete absence of raw starch mouthfeel." class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 font-sans text-xs rounded-xl focus:outline-none focus:border-[#C97D36]">Uniform crumb aeration, zero astringency, and moist mouthfeel.</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-[#3A2721]/10">
                <button type="button" onclick="closeSensoryModal()" class="px-5 py-2.5 border border-[#3A2721]/25 text-[#3A2721] uppercase tracking-wider font-semibold text-[11px] rounded-xl hover:bg-[#FAF0E4]">Cancel</button>
                <button type="submit" id="submitSensoryBtn" class="px-6 py-2.5 bg-[#3D261E] hover:bg-[#2A1C18] text-[#FAF5ED] uppercase tracking-wider font-semibold text-[11px] rounded-xl transition-colors shadow-xs">Submit Panel Trial</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= BEAUTIFUL TOAST NOTIFICATION CONTAINER ================= -->
<div id="sensoryToast" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 bg-[#FAF7F2] rounded-2xl shadow-2xl border border-[#E8DDCF] transition-all duration-300 transform translate-y-16 opacity-0 pointer-events-none">
    <div id="sensoryToastIcon" class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"></div>
    <div class="pr-2">
        <h5 id="sensoryToastTitle" class="text-xs font-bold text-[#3D261E] font-serif"></h5>
        <p id="sensoryToastMessage" class="text-[11px] text-[#2A1F1B]/75 mt-0.5"></p>
    </div>
</div>

<script>
    const sensoryModal = document.getElementById('recordSensoryModal');
    const sensoryForm = document.getElementById('recordSensoryForm');
    const modalTitle = document.getElementById('sensoryModalTitle');
    const submitBtn = document.getElementById('submitSensoryBtn');
    const editSensoryId = document.getElementById('editSensoryId');

    // 1. Beautiful Toast Notification Helper (Self-Contained)
    function showSensoryToast(type, title, message) {
        const toast = document.getElementById('sensoryToast');
        const iconContainer = document.getElementById('sensoryToastIcon');
        const titleEl = document.getElementById('sensoryToastTitle');
        const msgEl = document.getElementById('sensoryToastMessage');

        if (!toast) return;

        titleEl.textContent = title;
        msgEl.textContent = message;

        if (type === 'success') {
            toast.className = "fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 bg-[#FAF7F2] rounded-2xl shadow-2xl border border-[#D4E0CD] transition-all duration-300 transform translate-y-0 opacity-100 pointer-events-auto";
            iconContainer.className = "w-8 h-8 rounded-xl bg-[#EEF3EB] text-[#5E7252] flex items-center justify-center shrink-0";
            iconContainer.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
        } else {
            toast.className = "fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 bg-[#FAF7F2] rounded-2xl shadow-2xl border border-rose-200 transition-all duration-300 transform translate-y-0 opacity-100 pointer-events-auto";
            iconContainer.className = "w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0";
            iconContainer.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>`;
        }

        setTimeout(() => {
            toast.classList.add('translate-y-16', 'opacity-0');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }, 3200);
    }

    // 2. Open Add Modal
    function openSensoryModal() {
        sensoryForm.reset();
        editSensoryId.value = '';
        modalTitle.textContent = 'Record Trained Panel Evaluation';
        submitBtn.textContent = 'Submit Panel Trial';
        updateSliderDisplays(94, 95, 93, 96, 8.7);
        sensoryModal?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    // 3. Open Edit Modal (Auto Pre-fill via AJAX)
    async function openEditSensoryModal(id) {
        openSensoryModal();
        modalTitle.textContent = 'Edit Panel Evaluation Assay';
        submitBtn.textContent = 'Update Panel Trial';
        editSensoryId.value = id;

        try {
            const res = await fetch(`/admin/sensory/${id}`, {
                headers: { 'Accept': 'application/json' }
            });
            const t = await res.json();

            document.getElementById('inputPanelist').value = t.panelist_name || '';
            document.getElementById('inputRole').value = t.panelist_role || 'Trained Descriptive';
            document.getElementById('inputNotes').value = t.notes || '';

            document.getElementById('inputTaste').value = t.taste_score || 90;
            document.getElementById('inputTexture').value = t.texture_score || 90;
            document.getElementById('inputAroma').value = t.aroma_score || 90;
            document.getElementById('inputAppearance').value = t.appearance_score || 90;
            document.getElementById('inputHedonic').value = t.hedonic_rating || 8.5;

            updateSliderDisplays(t.taste_score, t.texture_score, t.aroma_score, t.appearance_score, t.hedonic_rating);

            const select = document.getElementById('inputFormulation');
            for (let opt of select.options) {
                if (opt.value.includes(t.formulation_name)) {
                    opt.selected = true;
                    break;
                }
            }
        } catch (e) {
            console.error("Error loading sensory trial data", e);
            showSensoryToast('error', 'Fetch Error', 'Could not load evaluation data.');
        }
    }

    function closeSensoryModal() {
        sensoryModal?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        sensoryForm.reset();
        editSensoryId.value = '';
    }

    function updateSliderDisplays(taste, texture, aroma, app, hedonic) {
        document.getElementById('displayTaste').textContent = taste + '%';
        document.getElementById('displayTexture').textContent = texture + '%';
        document.getElementById('displayAroma').textContent = aroma + '%';
        document.getElementById('displayAppearance').textContent = app + '%';
        document.getElementById('displayHedonic').textContent = parseFloat(hedonic).toFixed(1) + ' / 9';
    }

    // Real-time Range Sliders Value Updates
    document.getElementById('inputTaste')?.addEventListener('input', function() {
        document.getElementById('displayTaste').textContent = this.value + '%';
    });
    document.getElementById('inputTexture')?.addEventListener('input', function() {
        document.getElementById('displayTexture').textContent = this.value + '%';
    });
    document.getElementById('inputAroma')?.addEventListener('input', function() {
        document.getElementById('displayAroma').textContent = this.value + '%';
    });
    document.getElementById('inputAppearance')?.addEventListener('input', function() {
        document.getElementById('displayAppearance').textContent = this.value + '%';
    });
    document.getElementById('inputHedonic')?.addEventListener('input', function() {
        document.getElementById('displayHedonic').textContent = parseFloat(this.value).toFixed(1) + ' / 9';
    });

    // 4. Unified Add / Edit AJAX (NO PAGE RELOAD ON EDIT!)
    sensoryForm?.addEventListener('submit', async function(e) {
        e.preventDefault();
        submitBtn.disabled = true;

        const id = editSensoryId.value;
        const isEditing = Boolean(id);
        submitBtn.textContent = isEditing ? 'Updating...' : 'Saving...';

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                   || document.querySelector('input[name="_token"]')?.value;

        const formData = new FormData(sensoryForm);
        if (isEditing) {
            formData.append('_method', 'PUT');
        }

        const url = isEditing ? `/admin/sensory/${id}` : "{{ route('admin.sensory.store') }}";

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
                // Show modern beautiful toast
                showSensoryToast('success', isEditing ? 'Updated Successfully' : 'Assay Logged', data.message);
                closeSensoryModal();

                if (isEditing) {
                    // LIVE ROW UPDATE (No Reload, stays in sensory tab)
                    const row = document.getElementById(`sensory-row-${id}`);
                    if (row && data.trial) {
                        const t = data.trial;
                        row.querySelector('.trial-formulation').textContent = t.formulation_name;
                        row.querySelector('.trial-batch').textContent = `[${t.batch_number}]`;
                        row.querySelector('.trial-panelist').textContent = t.panelist_name;
                        row.querySelector('.trial-role').textContent = t.panelist_role;
                        row.querySelector('.trial-taste').textContent = `${t.taste_score}%`;
                        row.querySelector('.trial-texture').textContent = `${t.texture_score}%`;
                        row.querySelector('.trial-aroma').textContent = `${t.aroma_score}%`;
                        row.querySelector('.trial-overall').textContent = `${t.overall_score}%`;
                        row.querySelector('.trial-hedonic').textContent = `${t.hedonic_rating} / 9`;
                        row.querySelector('.trial-notes').textContent = t.notes;
                    }
                } else {
                    sessionStorage.setItem('admin_active_tab', 'sensory');
                    window.location.hash = 'sensory';
                    setTimeout(() => window.location.reload(), 1000);
                }
            } else {
                showSensoryToast('error', 'Validation Notice', data.message || 'Please check form inputs.');
            }
        } catch (err) {
            console.error(err);
            showSensoryToast('error', 'Server Error', 'Failed to save sensory trial. Please try again.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = isEditing ? 'Update Panel Trial' : 'Submit Panel Trial';
        }
    });

    // 5. Delete Sensory Trial AJAX
    async function deleteSensoryTrial(id) {
        if (!confirm('Are you sure you want to permanently delete this sensory trial record?')) return;

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                   || document.querySelector('input[name="_token"]')?.value;

        try {
            const res = await fetch(`/admin/sensory/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ _token: token })
            });

            const data = await res.json();
            if (res.ok && data.success) {
                const row = document.getElementById(`sensory-row-${id}`);
                if (row) {
                    row.style.opacity = '0';
                    setTimeout(() => row.remove(), 250);
                }
                showSensoryToast('success', 'Assay Removed', data.message || 'Trial deleted successfully.');
            } else {
                showSensoryToast('error', 'Error', data.message || 'Could not delete trial.');
            }
        } catch (err) {
            showSensoryToast('error', 'Network Error', 'Server error occurred while deleting.');
        }
    }
</script>