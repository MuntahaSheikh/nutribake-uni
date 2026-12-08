<!-- Database Diagnostics & Status Panel -->
<div id="admin-section-database" class="admin-panel space-y-6 hidden animate-in fade-in duration-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#3A2721]/15 pb-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Cloud Architecture</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E]">Database Diagnostics &amp; Table State</h2>
            <p class="text-xs text-[#2A1F1B]/75 mt-1 font-sans">Real-time status of database tables, records, and synchronization pipeline.</p>
        </div>
        <button type="button" onclick="alert('Tables synchronized successfully.')" class="px-5 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full flex items-center gap-2 shadow-xs transition-all self-start">
            <span>Sync All Tables</span>
        </button>
    </div>

    <!-- DB Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-[#E8DDCF] space-y-2 shadow-sm">
            <span class="font-mono text-2xl font-serif text-[#3D261E] block font-bold">3</span>
            <h4 class="font-serif text-sm font-medium text-[#3D261E]">Products &amp; Formulations</h4>
            <p class="font-mono text-[10px] text-[#2A1F1B]/50">table: products</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8DDCF] space-y-2 shadow-sm">
            <span class="font-mono text-2xl font-serif text-[#3D261E] block font-bold">3</span>
            <h4 class="font-serif text-sm font-medium text-[#3D261E]">Trial Dispatches</h4>
            <p class="font-mono text-[10px] text-[#2A1F1B]/50">table: sample_orders</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8DDCF] space-y-2 shadow-sm">
            <span class="font-mono text-2xl font-serif text-[#3D261E] block font-bold">4</span>
            <h4 class="font-serif text-sm font-medium text-[#3D261E]">Sensory Panel Trials</h4>
            <p class="font-mono text-[10px] text-[#2A1F1B]/50">table: sensory_trials</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8DDCF] space-y-2 shadow-sm">
            <span class="font-mono text-2xl font-serif text-[#3D261E] block font-bold">6</span>
            <h4 class="font-serif text-sm font-medium text-[#3D261E]">Team Profiles</h4>
            <p class="font-mono text-[10px] text-[#2A1F1B]/50">table: team</p>
        </div>
    </div>
</div>