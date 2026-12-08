<!-- Public Alerts & Clinical Announcements Panel -->
<div id="admin-section-alerts" class="admin-panel space-y-6 hidden animate-in fade-in duration-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#3A2721]/15 pb-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">System Communications</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E]">Public Alerts &amp; Clinical Announcements</h2>
            <p class="text-xs text-[#2A1F1B]/75 mt-1 font-sans">Manage real-time notifications, research updates, and safety bulletins shown across customer portals.</p>
        </div>
        <button type="button" onclick="alert('New Announcement Modal')" class="px-5 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full flex items-center gap-2 shadow-xs transition-all self-start">
            <span>New Announcement</span>
        </button>
    </div>

    <div class="space-y-3">
        <!-- Alert 1 -->
        <div class="bg-white p-5 rounded-2xl border border-[#E8DDCF] flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm hover:border-[#C97D36]/40 transition-all">
            <div class="flex items-start gap-3.5">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h4 class="font-serif text-base font-medium text-[#3D261E]">Fresh Formulation Approved</h4>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full border border-[#E8DDCF] bg-[#FAF7F2] text-[#3D261E]/70">Today, 08:30 AM</span>
                    </div>
                    <p class="text-xs text-[#2A1F1B]/80 font-sans leading-relaxed">Batch NB-2026-CUP-01 (Golden Sesame Prebiotic Cupcakes) completed 72-hour sensory trials with 96.5% acceptability.</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" class="text-xs text-[#3D261E]/70 hover:text-[#C97D36]">Edit</button>
                <button type="button" class="text-xs text-rose-600 hover:text-rose-800">Delete</button>
            </div>
        </div>

        <!-- Alert 2 -->
        <div class="bg-white p-5 rounded-2xl border border-[#E8DDCF] flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm hover:border-[#C97D36]/40 transition-all">
            <div class="flex items-start gap-3.5">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h4 class="font-serif text-base font-medium text-[#3D261E]">Fiber Target Progress</h4>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full border border-[#E8DDCF] bg-[#FAF7F2] text-[#3D261E]/70">Today, 07:15 AM</span>
                    </div>
                    <p class="text-xs text-[#2A1F1B]/80 font-sans leading-relaxed">You have reached 73% of your daily functional dietary fiber goal (22g of 30g).</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" class="text-xs text-[#3D261E]/70 hover:text-[#C97D36]">Edit</button>
                <button type="button" class="text-xs text-rose-600 hover:text-rose-800">Delete</button>
            </div>
        </div>
    </div>
</div>