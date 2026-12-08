@php
$cms = $websiteContent ?? \App\Models\WebsiteContent::getMasterSettings();
@endphp

<!-- Public Website CMS Panel -->
<div id="admin-section-website" class="admin-panel space-y-8 hidden animate-in fade-in duration-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#3A2721]/15 pb-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Public Website CMS</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E]">Website Content &amp; Presentation Management</h2>
            <p class="text-xs text-[#2A1F1B]/75 mt-1 font-sans">Directly modify public hero storytelling, scientific banners, and sensory promises across the website.</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- Restore Defaults Button -->
            <button type="button" onclick="restoreCmsDefaults()" class="px-4 py-2 bg-white border border-[#3A2721]/20 text-[#3D261E] text-xs font-semibold rounded-full hover:bg-[#FAF0E4] transition-all flex items-center gap-1.5 shadow-2xs">
                <span>Restore Defaults</span>
            </button>
        </div>
    </div>

    <form id="websiteCmsForm" class="space-y-8 font-mono text-xs">
        @csrf
        <input type="hidden" name="_method" value="PUT">

        <!-- Hero Section CMS Box -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E8DDCF] shadow-sm space-y-5">
            <div class="flex items-center gap-3 border-b border-[#E8DDCF] pb-3">
                <div class="p-2 bg-[#FAF0E4] rounded-xl text-[#C97D36]">✦</div>
                <div>
                    <h3 class="font-serif text-lg text-[#3D261E] font-normal">Hero Section Storytelling</h3>
                    <p class="text-[11px] text-[#2A1F1B]/60 font-sans">Displayed in the main entrance banner of the public home view.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Badge / Sub-Header *</label>
                    <input name="badge_text" id="cmsBadge" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 rounded-xl text-xs focus:outline-none focus:border-[#C97D36]" type="text" value="{{ $cms->badge_text }}">
                </div>
                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Primary CTA Button *</label>
                    <input name="cta_button_text" id="cmsCta" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 rounded-xl text-xs focus:outline-none focus:border-[#C97D36]" type="text" value="{{ $cms->cta_button_text }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Headline (Primary Text) *</label>
                    <input name="headline_primary" id="cmsHeadlinePrimary" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 rounded-xl text-xs font-serif text-sm focus:outline-none focus:border-[#C97D36]" type="text" value="{{ $cms->headline_primary }}">
                </div>
                <div>
                    <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Headline Highlight (Script Accent) *</label>
                    <input name="headline_highlight" id="cmsHeadlineHighlight" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 rounded-xl text-xs font-serif italic text-sm text-[#C97D36] focus:outline-none focus:border-[#C97D36]" type="text" value="{{ $cms->headline_highlight }}">
                </div>
            </div>

            <div>
                <label class="block uppercase text-[10px] font-bold text-[#3D261E] mb-1">Editorial Description Paragraph *</label>
                <textarea name="description" id="cmsDesc" rows="3" required class="w-full px-3 py-2 bg-white border border-[#3A2721]/20 rounded-xl font-sans text-xs focus:outline-none focus:border-[#C97D36]">{{ $cms->description }}</textarea>
            </div>
        </div>

        <!-- Sensory Promise Highlights -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E8DDCF] shadow-sm space-y-5">
            <div class="border-b border-[#E8DDCF] pb-3">
                <h3 class="font-serif text-lg text-[#3D261E] font-normal">Wholesome Sensory Promise Highlights</h3>
                <p class="text-[11px] text-[#2A1F1B]/60 font-sans">Interactive 2-card feature dock in the hero section.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Card 1 -->
                <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF] space-y-2">
                    <div class="flex items-center gap-2">
                        <input name="card1_icon" id="cmsCard1Icon" class="w-12 text-center text-lg p-1 bg-white border border-[#3A2721]/20 rounded-lg focus:outline-none" type="text" value="{{ $cms->card1_icon }}">
                        <input name="card1_title" id="cmsCard1Title" class="flex-1 px-3 py-1.5 bg-white border border-[#3A2721]/20 rounded-xl text-xs font-bold focus:outline-none" type="text" value="{{ $cms->card1_title }}">
                    </div>
                    <textarea name="card1_desc" id="cmsCard1Desc" rows="2" class="w-full px-3 py-1.5 bg-white border border-[#3A2721]/20 rounded-xl font-sans text-xs focus:outline-none">{{ $cms->card1_desc }}</textarea>
                </div>

                <!-- Card 2 -->
                <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF] space-y-2">
                    <div class="flex items-center gap-2">
                        <input name="card2_icon" id="cmsCard2Icon" class="w-12 text-center text-lg p-1 bg-white border border-[#3A2721]/20 rounded-lg focus:outline-none" type="text" value="{{ $cms->card2_icon }}">
                        <input name="card2_title" id="cmsCard2Title" class="flex-1 px-3 py-1.5 bg-white border border-[#3A2721]/20 rounded-xl text-xs font-bold focus:outline-none" type="text" value="{{ $cms->card2_title }}">
                    </div>
                    <textarea name="card2_desc" id="cmsCard2Desc" rows="2" class="w-full px-3 py-1.5 bg-white border border-[#3A2721]/20 rounded-xl font-sans text-xs focus:outline-none">{{ $cms->card2_desc }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-[#3A2721]/15">
            <div></div>
            <button type="submit" id="saveCmsBtn" class="px-8 py-3.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full tracking-wide shadow-md transition-all flex items-center gap-2">
                <span>Save &amp; Publish Live Site</span>
            </button>
        </div>
    </form>
</div>

<!-- ================= BEAUTIFUL TOAST NOTIFICATION CONTAINER ================= -->
<div id="cmsToast" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 bg-[#FAF7F2] rounded-2xl shadow-2xl border border-[#E8DDCF] transition-all duration-300 transform translate-y-16 opacity-0 pointer-events-none">
    <div id="cmsToastIcon" class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"></div>
    <div class="pr-2">
        <h5 id="cmsToastTitle" class="text-xs font-bold text-[#3D261E] font-serif"></h5>
        <p id="cmsToastMessage" class="text-[11px] text-[#2A1F1B]/75 mt-0.5"></p>
    </div>
</div>

<script>
    function showCmsToast(type, title, message) {
        const toast = document.getElementById('cmsToast');
        const iconContainer = document.getElementById('cmsToastIcon');
        const titleEl = document.getElementById('cmsToastTitle');
        const msgEl = document.getElementById('cmsToastMessage');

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

    // 1. Save / Update CMS Content via AJAX (NO PAGE RELOAD)
    document.getElementById('websiteCmsForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('saveCmsBtn');
        btn.disabled = true;
        btn.innerHTML = '<span>Publishing Live Changes...</span>';

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value;

        const formData = new FormData(this);

        try {
            const res = await fetch("{{ route('admin.website-content.update', $cms->id) }}", {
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
                showCmsToast('success', 'Changes Published!', data.message);
            } else {
                showCmsToast('error', 'Validation Notice', data.message || 'Please check form inputs.');
            }
        } catch (err) {
            console.error(err);
            showCmsToast('error', 'Server Error', 'Failed to publish changes.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span>Save &amp; Publish Live Site</span>';
        }
    });

    // 2. Restore Master Defaults via AJAX
    async function restoreCmsDefaults() {
        if (!confirm('Are you sure you want to restore the website text to master factory defaults?')) {
            return;
        }

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value;

        try {
            const res = await fetch("{{ route('admin.website-content.restore') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    _token: token
                })
            });

            const data = await res.json();
            if (res.ok && data.success) {
                const c = data.content;
                // Live update form fields
                document.getElementById('cmsBadge').value = c.badge_text;
                document.getElementById('cmsCta').value = c.cta_button_text;
                document.getElementById('cmsHeadlinePrimary').value = c.headline_primary;
                document.getElementById('cmsHeadlineHighlight').value = c.headline_highlight;
                document.getElementById('cmsDesc').value = c.description;

                document.getElementById('cmsCard1Icon').value = c.card1_icon;
                document.getElementById('cmsCard1Title').value = c.card1_title;
                document.getElementById('cmsCard1Desc').value = c.card1_desc;

                document.getElementById('cmsCard2Icon').value = c.card2_icon;
                document.getElementById('cmsCard2Title').value = c.card2_title;
                document.getElementById('cmsCard2Desc').value = c.card2_desc;

                showCmsToast('success', 'Defaults Restored', data.message);
            } else {
                showCmsToast('error', 'Error', 'Failed to restore defaults.');
            }
        } catch (err) {
            showCmsToast('error', 'Server Error', 'Could not restore defaults.');
        }
    }
</script>