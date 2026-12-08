@php
$allMembers = ($teamMembers ?? collect())->sortBy('sort_order')->values();
$softwareMembers = $allMembers->filter(fn($m) => ($m->group_type ?? 'software') === 'software');
$nutritionMembers = $allMembers->filter(fn($m) => ($m->group_type ?? '') === 'nutrition');
@endphp

<!-- Team Management Panel -->
<div id="admin-section-team" class="admin-panel space-y-6 hidden animate-in fade-in duration-150">

    <!-- Top Header: Reduced Padding & Spacing -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5 border-b border-[#E8DDCF] pb-3.5">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Academic Authorship &amp; Directory</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E] leading-tight">Team Management</h2>
            <p class="text-xs text-[#2A1F1B]/75 mt-0.5 font-sans">
                Drag and drop cards directly to adjust display order.
            </p>
        </div>

        <!-- Right Side: Top Row (Badge + Button) and Bottom Row (Category Tabs Below Button) -->
        <div class="flex flex-col items-start sm:items-end gap-2 self-start lg:self-auto">
            <!-- 1. Top Row: Members Count Badge & Add Member Button -->
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-mono font-bold text-[#3D261E] bg-[#FAF0E4] px-3 py-1.5 rounded-full border border-[#E8DDCF]" id="teamTotalCountBadge">
                    {{ $allMembers->count() }} Members
                </span>
                <button type="button" onclick="openAddTeamModal()" class="px-3.5 py-1.5 bg-[#3D261E] text-white hover:bg-[#C97D36] rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-all shadow-xs cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="M12 5v14"></path>
                    </svg>
                    <span>Add Member</span>
                </button>
            </div>

            <!-- 2. Bottom Row: Category Tabs Directly Below the Button -->
            <div class="flex items-center gap-1 p-1 bg-white rounded-xl border border-[#E8DDCF] text-xs font-semibold shadow-2xs overflow-x-auto">
                <button type="button" onclick="filterTeamGroup('all')" id="btn-team-tab-all" class="team-tab-btn px-3 py-1.5 rounded-lg whitespace-nowrap transition-all bg-[#3D261E] text-white shadow-2xs cursor-pointer">
                    All ({{ $allMembers->count() }})
                </button>
                <button type="button" onclick="filterTeamGroup('software')" id="btn-team-tab-software" class="team-tab-btn px-3 py-1.5 rounded-lg whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                    Software Engineering ({{ $softwareMembers->count() }})
                </button>
                <button type="button" onclick="filterTeamGroup('nutrition')" id="btn-team-tab-nutrition" class="team-tab-btn px-3 py-1.5 rounded-lg whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                    Nutrition &amp; Food Science ({{ $nutritionMembers->count() }})
                </button>
            </div>
        </div>
    </div>

    <!-- ================= 1. DEPARTMENT OF SOFTWARE ENGINEERING SECTION ================= -->
    <div id="section-group-software" class="team-group-section space-y-3.5">
        <div class="flex items-center justify-between pb-0.5">
            <div class="flex items-center gap-2">
                <div class="p-1.5 bg-[#FAF0E4] rounded-lg border border-[#EAD2B9] text-[#C97D36] shadow-2xs">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m18 16 4-4-4-4"></path>
                        <path d="m6 8-4 4 4 4"></path>
                        <path d="m14.5 4-5 16"></path>
                    </svg>
                </div>
                <h3 class="font-serif text-lg sm:text-xl font-normal text-[#3D261E]">Department of Software Engineering (Group # 45)</h3>
            </div>
            <span class="text-[10px] text-[#2A1F1B]/50 font-mono hidden sm:inline">⠿ Drag cards to reorder</span>
        </div>

        <!-- Pure Draggable Cards Grid (Software) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 team-cards-grid" id="teamCardsGrid-software" data-group="software">
            @forelse($softwareMembers as $index => $member)
            <div class="team-draggable-card p-5 bg-white border border-[#E8DDCF] rounded-2xl shadow-xs flex flex-col justify-between hover:shadow-md hover:border-[#C97D36]/60 transition-all group relative cursor-grab active:cursor-grabbing select-none"
                draggable="true"
                id="team-card-{{ $member->id }}"
                data-id="{{ $member->id }}"
                data-name="{{ $member->name }}"
                data-group_type="{{ $member->group_type ?? 'software' }}"
                data-department="{{ $member->department }}"
                data-role="{{ $member->role }}"
                data-roll_no="{{ $member->roll_no ?? '' }}"
                data-badge="{{ $member->badge ?? '' }}"
                data-focus="{{ $member->focus }}"
                data-tags="{{ $member->tags ?? '' }}"
                data-institution="{{ $member->institution }}">
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <!-- Drag Indicator & Position Badge -->
                            <span class="card-order-badge px-2 py-0.5 rounded-full bg-[#FAF7F2] border border-[#E8DDCF] text-[#3D261E] font-mono text-[9px] font-bold" title="Display Order">
                                #{{ $index + 1 }}
                            </span>
                            <span class="card-dept text-[10px] uppercase font-bold px-2.5 py-0.5 rounded-full border bg-[#FAF0E4] text-[#C97D36] border-[#EAD2B9]">
                                {{ $member->department }}
                            </span>
                            @if($member->roll_no)
                            <span class="card-roll text-[9.5px] px-2 py-0.5 rounded-full bg-white border border-[#E8DDCF] text-[#3D261E]/70 font-mono font-bold">
                                {{ $member->roll_no }}
                            </span>
                            @endif
                        </div>

                        <!-- Action Buttons (Edit & Delete Only) -->
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="openEditTeamModal({{ $member->id }})" class="p-1.5 rounded-lg text-xs text-[#3D261E]/60 hover:text-[#C97D36] hover:bg-[#FAF7F2] transition-colors" title="Edit Member">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                    <path d="m15 5 4 4"></path>
                                </svg>
                            </button>
                            <button type="button" onclick="deleteTeamMember({{ $member->id }})" class="p-1.5 rounded-lg text-xs text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Remove Member">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18"></path>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-1">
                        <div class="card-initials w-11 h-11 rounded-full shrink-0 aspect-square flex items-center justify-center font-serif font-bold text-sm border bg-[#FAF0E4] text-[#C97D36] border-[#EAD2B9] shadow-2xs">
                            {{ $member->initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="card-name font-serif text-base font-medium text-[#3D261E] group-hover:text-[#C97D36] transition-colors leading-tight">
                                {{ $member->name }}
                            </h4>
                            <p class="card-role text-xs font-semibold text-[#C97D36] mt-0.5 leading-tight">
                                {{ $member->role }}
                            </p>
                        </div>
                    </div>

                    <p class="text-xs text-[#2A1F1B]/75 leading-relaxed line-clamp-2">
                        <strong class="text-[#3D261E] font-medium">Focus: </strong><span class="card-focus">{{ $member->focus }}</span>
                    </p>
                </div>

                <div class="pt-3 mt-3 border-t border-[#E8DDCF]/80 flex items-center justify-between text-[11px] text-[#2A1F1B]/60">
                    <span class="card-inst truncate">{{ $member->institution }}</span>
                    <span class="font-mono text-[10px] text-[#5E7252] font-medium">{{ $member->status }}</span>
                </div>
            </div>
            @empty
            <div class="col-span-3 p-6 text-center bg-white border border-[#E8DDCF] rounded-2xl text-xs text-[#2A1F1B]/50">
                No software engineering members added yet.
            </div>
            @endforelse
        </div>
    </div>

    <!-- ================= 2. DEPARTMENT OF NUTRITION & FOOD SCIENCE SECTION ================= -->
    <div id="section-group-nutrition" class="team-group-section space-y-3.5 pt-3 border-t border-[#E8DDCF]/80">
        <div class="flex items-center justify-between pb-0.5">
            <div class="flex items-center gap-2">
                <div class="p-1.5 bg-[#EEF3EB] rounded-lg border border-[#D4E0CD] text-[#5E7252] shadow-2xs">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2v6a2 2 0 0 0 .245.96l5.51 10.08A2 2 0 0 1 18 22H6a2 2 0 0 1-1.755-2.96l5.51-10.08A2 2 0 0 0 10 8V2"></path>
                        <path d="M6.453 15h11.094"></path>
                        <path d="M8.5 2h7"></path>
                    </svg>
                </div>
                <h3 class="font-serif text-lg sm:text-xl font-normal text-[#3D261E]">Department of Nutrition &amp; Food Science Team</h3>
            </div>
            <span class="text-[10px] text-[#2A1F1B]/50 font-mono hidden sm:inline">⠿ Drag cards to reorder</span>
        </div>

        <!-- Pure Draggable Cards Grid (Nutrition) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 team-cards-grid" id="teamCardsGrid-nutrition" data-group="nutrition">
            @forelse($nutritionMembers as $index => $member)
            <div class="team-draggable-card p-5 bg-white border border-[#E8DDCF] rounded-2xl shadow-xs flex flex-col justify-between hover:shadow-md hover:border-[#5E7252]/60 transition-all group relative cursor-grab active:cursor-grabbing select-none"
                draggable="true"
                id="team-card-{{ $member->id }}"
                data-id="{{ $member->id }}"
                data-name="{{ $member->name }}"
                data-group_type="{{ $member->group_type ?? 'nutrition' }}"
                data-department="{{ $member->department }}"
                data-role="{{ $member->role }}"
                data-roll_no="{{ $member->roll_no ?? '' }}"
                data-badge="{{ $member->badge ?? '' }}"
                data-focus="{{ $member->focus }}"
                data-tags="{{ $member->tags ?? '' }}"
                data-institution="{{ $member->institution }}">
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="card-order-badge px-2 py-0.5 rounded-full bg-[#FAF7F2] border border-[#E8DDCF] text-[#3D261E] font-mono text-[9px] font-bold" title="Display Order">
                                #{{ $index + 1 }}
                            </span>
                            <span class="card-dept text-[10px] uppercase font-bold px-2.5 py-0.5 rounded-full border bg-[#EEF3EB] text-[#5E7252] border-[#D4E0CD]">
                                {{ $member->department }}
                            </span>
                            @if($member->roll_no)
                            <span class="card-roll text-[9.5px] px-2 py-0.5 rounded-full bg-white border border-[#E8DDCF] text-[#3D261E]/70 font-mono font-bold">
                                {{ $member->roll_no }}
                            </span>
                            @endif
                        </div>

                        <!-- Action Buttons (Edit & Delete Only) -->
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="openEditTeamModal({{ $member->id }})" class="p-1.5 rounded-lg text-xs text-[#3D261E]/60 hover:text-[#5E7252] hover:bg-[#FAF7F2] transition-colors" title="Edit Member">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                    <path d="m15 5 4 4"></path>
                                </svg>
                            </button>
                            <button type="button" onclick="deleteTeamMember({{ $member->id }})" class="p-1.5 rounded-lg text-xs text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors" title="Remove Member">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18"></path>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-1">
                        <div class="card-initials w-11 h-11 rounded-full shrink-0 aspect-square flex items-center justify-center font-serif font-bold text-sm border bg-[#EEF3EB] text-[#5E7252] border-[#D4E0CD] shadow-2xs">
                            {{ $member->initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="card-name font-serif text-base font-medium text-[#3D261E] group-hover:text-[#5E7252] transition-colors leading-tight">
                                {{ $member->name }}
                            </h4>
                            <p class="card-role text-xs font-semibold text-[#5E7252] mt-0.5 leading-tight">
                                {{ $member->role }}
                            </p>
                        </div>
                    </div>

                    <p class="text-xs text-[#2A1F1B]/75 leading-relaxed line-clamp-2">
                        <strong class="text-[#3D261E] font-medium">Focus: </strong><span class="card-focus">{{ $member->focus }}</span>
                    </p>
                </div>

                <div class="pt-3 mt-3 border-t border-[#E8DDCF]/80 flex items-center justify-between text-[11px] text-[#2A1F1B]/60">
                    <span class="card-inst truncate">{{ $member->institution }}</span>
                    <span class="font-mono text-[10px] text-[#5E7252] font-medium">{{ $member->status }}</span>
                </div>
            </div>
            @empty
            <div class="col-span-3 p-6 text-center bg-white border border-[#E8DDCF] rounded-2xl text-xs text-[#2A1F1B]/50">
                No nutrition &amp; food science members added yet.
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- ================= ADD / EDIT TEAM MEMBER MODAL ================= -->
<div id="teamMemberModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A1A14]/60 backdrop-blur-xs animate-in fade-in duration-150 overflow-y-auto">
    <div id="teamMemberModalBox" class="w-full max-w-lg bg-[#FAF7F2] border border-[#E8DDCF] rounded-3xl p-6 space-y-5 shadow-2xl max-h-[92vh] overflow-y-auto my-auto">
        <div class="flex items-center justify-between border-b border-[#E8DDCF] pb-3">
            <h3 class="font-serif text-xl text-[#3D261E] font-medium" id="teamModalTitle">Add Team Member</h3>
            <button type="button" onclick="closeTeamModal()" class="text-[#2A1F1B]/60 hover:text-[#3D261E] p-1.5 rounded-lg hover:bg-white text-sm font-bold">✕</button>
        </div>

        <form id="teamMemberForm" class="space-y-4">
            @csrf
            <input type="hidden" id="teamMemberId" name="member_id" value="">

            <div>
                <label class="block text-xs font-bold text-[#3D261E] mb-1">Full Name *</label>
                <input type="text" id="teamNameInput" name="name" required placeholder="e.g. Abdul Hannan Memon" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1">Academic Group *</label>
                    <select id="teamGroupTypeInput" name="group_type" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
                        <option value="software" selected>Software Engineering</option>
                        <option value="nutrition">Nutrition & Food Science</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1">Department Tag *</label>
                    <input type="text" id="teamDeptInput" name="department" required placeholder="e.g. Software Eng. / Food Science" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1">Role / Designation *</label>
                    <input type="text" id="teamRoleInput" name="role" required placeholder="e.g. Group Leader | Frontend & Analyst" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#3D261E] mb-1">Roll Number (Optional)</label>
                    <input type="text" id="teamRollInput" name="roll_no" placeholder="e.g. 08/2K23/SWE" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3D261E] mb-1">Role Pill / Affiliation Badge</label>
                <input type="text" id="teamBadgeInput" name="badge" placeholder="e.g. Founder & CEO, IDH" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3D261E] mb-1">Research Focus / Responsibilities</label>
                <textarea id="teamFocusInput" name="focus" rows="2" placeholder="e.g. Team coordination, UI/UX layout, navigation, and user experience." class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3D261E] mb-1">Skills Tags (Comma separated)</label>
                <input type="text" id="teamTagsInput" name="tags" placeholder="e.g. Education, Frontend UI/UX, Python, AI" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#3D261E] mb-1">Institution</label>
                <input type="text" id="teamInstInput" name="institution" value="University of Sindh, Jamshoro" class="w-full p-2.5 bg-white border border-[#E8DDCF] rounded-xl text-xs focus:outline-none focus:border-[#C97D36]">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-[#E8DDCF]">
                <button type="button" onclick="closeTeamModal()" class="px-4 py-2 border border-[#E8DDCF] bg-white rounded-xl text-xs font-semibold text-[#3D261E] hover:bg-[#FAF0E4]">Cancel</button>
                <button type="submit" id="saveTeamMemberBtn" class="px-5 py-2 bg-[#3D261E] hover:bg-[#C97D36] text-white rounded-xl text-xs font-semibold transition-colors">Save Member</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= TOAST NOTIFICATION CONTAINER ================= -->
<div id="teamNutriToast" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 bg-[#FAF7F2] rounded-2xl shadow-2xl border border-[#E8DDCF] transition-all duration-300 transform translate-y-16 opacity-0 pointer-events-none">
    <div id="teamToastIconContainer" class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"></div>
    <div class="pr-2">
        <h5 id="teamToastTitle" class="text-xs font-bold text-[#3D261E] font-serif"></h5>
        <p id="teamToastMessage" class="text-[11px] text-[#2A1F1B]/75 mt-0.5"></p>
    </div>
</div>

<script>
    // 1. Filter Groups via Tabs
    window.filterTeamGroup = function(group) {
        const swSection = document.getElementById('section-group-software');
        const nuSection = document.getElementById('section-group-nutrition');
        const tabBtns = document.querySelectorAll('.team-tab-btn');

        tabBtns.forEach(btn => {
            btn.className = "team-tab-btn px-3 py-1.5 rounded-lg whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer";
        });

        const activeBtn = document.getElementById(`btn-team-tab-${group}`);
        if (activeBtn) {
            activeBtn.className = "team-tab-btn px-3 py-1.5 rounded-lg whitespace-nowrap transition-all bg-[#3D261E] text-white shadow-2xs cursor-pointer";
        }

        if (group === 'all') {
            if (swSection) swSection.classList.remove('hidden');
            if (nuSection) nuSection.classList.remove('hidden');
        } else if (group === 'software') {
            if (swSection) swSection.classList.remove('hidden');
            if (nuSection) nuSection.classList.add('hidden');
        } else if (group === 'nutrition') {
            if (swSection) swSection.classList.add('hidden');
            if (nuSection) nuSection.classList.remove('hidden');
        }
    };

    // 2. Safe Toast Notification
    window.showTeamSectionToast = function(type, title, message) {
        const toast = document.getElementById('teamNutriToast');
        const iconContainer = document.getElementById('teamToastIconContainer');
        const titleEl = document.getElementById('teamToastTitle');
        const msgEl = document.getElementById('teamToastMessage');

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
    };

    // 3. Open Add Modal
    window.openAddTeamModal = function() {
        const modal = document.getElementById('teamMemberModal');
        const form = document.getElementById('teamMemberForm');
        const memberIdInput = document.getElementById('teamMemberId');
        const modalTitle = document.getElementById('teamModalTitle');
        const submitBtn = document.getElementById('saveTeamMemberBtn');
        const instInput = document.getElementById('teamInstInput');

        if (form) form.reset();
        if (memberIdInput) memberIdInput.value = '';
        if (modalTitle) modalTitle.textContent = 'Add Team Member';
        if (submitBtn) submitBtn.textContent = 'Save Member';
        if (instInput) instInput.value = 'University of Sindh, Jamshoro';

        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    };

    // 4. Open Edit Modal
    window.openEditTeamModal = function(id) {
        const card = document.getElementById(`team-card-${id}`);
        const modal = document.getElementById('teamMemberModal');
        const memberIdInput = document.getElementById('teamMemberId');
        const modalTitle = document.getElementById('teamModalTitle');
        const submitBtn = document.getElementById('saveTeamMemberBtn');

        if (!card) return;

        if (memberIdInput) memberIdInput.value = id;
        document.getElementById('teamNameInput').value = card.dataset.name || '';
        document.getElementById('teamGroupTypeInput').value = card.dataset.group_type || 'software';
        document.getElementById('teamDeptInput').value = card.dataset.department || '';
        document.getElementById('teamRoleInput').value = card.dataset.role || '';
        document.getElementById('teamRollInput').value = card.dataset.roll_no || '';
        document.getElementById('teamBadgeInput').value = card.dataset.badge || '';
        document.getElementById('teamFocusInput').value = card.dataset.focus || '';
        document.getElementById('teamTagsInput').value = card.dataset.tags || '';
        document.getElementById('teamInstInput').value = card.dataset.institution || 'University of Sindh, Jamshoro';

        if (modalTitle) modalTitle.textContent = 'Edit Team Member';
        if (submitBtn) submitBtn.textContent = 'Update Member';

        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    };

    // 5. Close Modal
    window.closeTeamModal = function() {
        const modal = document.getElementById('teamMemberModal');
        const form = document.getElementById('teamMemberForm');
        const memberIdInput = document.getElementById('teamMemberId');

        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        if (form) form.reset();
        if (memberIdInput) memberIdInput.value = '';
    };

    // 6. Delete Team Member
    window.deleteTeamMember = async function(id) {
        if (!confirm('Are you sure you want to remove this team member?')) return;

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value || '';

        try {
            const res = await fetch(`/admin/team/${id}`, {
                method: 'DELETE',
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
                const card = document.getElementById(`team-card-${id}`);
                if (card) {
                    card.style.opacity = '0';
                    setTimeout(() => card.remove(), 250);
                }
                const badge = document.getElementById('teamTotalCountBadge');
                const sidebarBadge = document.getElementById('sidebarTeamBadge');
                if (badge) {
                    const count = parseInt(badge.textContent) || 1;
                    const newCount = Math.max(0, count - 1);
                    badge.textContent = newCount + ' Members';
                    if (sidebarBadge) sidebarBadge.textContent = newCount;
                }
                window.showTeamSectionToast('success', 'Deleted', data.message || 'Member removed successfully.');
            } else {
                window.showTeamSectionToast('error', 'Error', data.message || 'Failed to delete member.');
            }
        } catch (err) {
            window.showTeamSectionToast('error', 'Network Error', 'Error removing team member.');
        }
    };

    // ================= 7. SAVE REORDER AJAX FUNCTION =================
    async function persistTeamOrder(gridElement) {
        const cards = gridElement.querySelectorAll('.team-draggable-card');
        const orderIds = Array.from(cards).map(card => card.dataset.id);

        // Update displayed #1, #2, #3 badges
        cards.forEach((card, idx) => {
            const badge = card.querySelector('.card-order-badge');
            if (badge) badge.textContent = `#${idx + 1}`;
        });

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value || '';

        try {
            const res = await fetch("{{ route('admin.team.reorder') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    order: orderIds
                })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                window.showTeamSectionToast('success', 'Order Saved', data.message);
            }
        } catch (err) {
            console.error("Order save failed", err);
        }
    }

    // ================= 8. PURE DRAG & DROP LISTENERS =================
    document.addEventListener('DOMContentLoaded', function() {
        let draggedCard = null;

        document.querySelectorAll('.team-cards-grid').forEach(grid => {
            grid.addEventListener('dragstart', function(e) {
                const target = e.target.closest('.team-draggable-card');
                if (!target) return;
                draggedCard = target;
                target.classList.add('opacity-40', 'scale-95');
                e.dataTransfer.effectAllowed = 'move';
            });

            grid.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                const target = e.target.closest('.team-draggable-card');
                if (target && target !== draggedCard) {
                    target.classList.add('border-[#C97D36]', 'border-dashed');
                }
            });

            grid.addEventListener('dragleave', function(e) {
                const target = e.target.closest('.team-draggable-card');
                if (target) {
                    target.classList.remove('border-[#C97D36]', 'border-dashed');
                }
            });

            grid.addEventListener('drop', function(e) {
                e.preventDefault();
                const target = e.target.closest('.team-draggable-card');
                if (target && target !== draggedCard) {
                    target.classList.remove('border-[#C97D36]', 'border-dashed');

                    const rect = target.getBoundingClientRect();
                    const midpoint = rect.left + rect.width / 2;

                    if (e.clientX < midpoint) {
                        grid.insertBefore(draggedCard, target);
                    } else {
                        grid.insertBefore(draggedCard, target.nextSibling);
                    }

                    persistTeamOrder(grid);
                }
            });

            grid.addEventListener('dragend', function(e) {
                if (draggedCard) {
                    draggedCard.classList.remove('opacity-40', 'scale-95');
                    draggedCard = null;
                }
                grid.querySelectorAll('.team-draggable-card').forEach(c => {
                    c.classList.remove('border-[#C97D36]', 'border-dashed');
                });
            });
        });

        // Form Submission & Listeners
        const teamForm = document.getElementById('teamMemberForm');
        const teamModal = document.getElementById('teamMemberModal');
        const modalBox = document.getElementById('teamMemberModalBox');

        teamModal?.addEventListener('click', function(e) {
            if (modalBox && !modalBox.contains(e.target)) {
                window.closeTeamModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && teamModal && !teamModal.classList.contains('hidden')) {
                window.closeTeamModal();
            }
        });

        teamForm?.addEventListener('submit', async function(e) {
            e.preventDefault();
            const submitBtn = document.getElementById('saveTeamMemberBtn');
            const memberIdInput = document.getElementById('teamMemberId');
            submitBtn.disabled = true;

            const id = memberIdInput ? memberIdInput.value : '';
            const isEditing = Boolean(id);
            submitBtn.textContent = isEditing ? 'Updating...' : 'Saving...';

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                document.querySelector('input[name="_token"]')?.value || '';
            const url = isEditing ? `/admin/team/${id}` : "{{ route('admin.team.store') }}";

            const payload = {
                _token: token,
                _method: isEditing ? 'PUT' : 'POST',
                name: document.getElementById('teamNameInput').value,
                group_type: document.getElementById('teamGroupTypeInput').value,
                department: document.getElementById('teamDeptInput').value,
                role: document.getElementById('teamRoleInput').value,
                roll_no: document.getElementById('teamRollInput').value,
                badge: document.getElementById('teamBadgeInput').value,
                focus: document.getElementById('teamFocusInput').value,
                tags: document.getElementById('teamTagsInput').value,
                institution: document.getElementById('teamInstInput').value
            };

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    window.showTeamSectionToast('success', 'Success!', data.message || 'Team updated successfully!');
                    window.closeTeamModal();

                    if (isEditing) {
                        const card = document.getElementById(`team-card-${id}`);
                        if (card) {
                            card.dataset.name = payload.name;
                            card.dataset.group_type = payload.group_type;
                            card.dataset.department = payload.department;
                            card.dataset.role = payload.role;
                            card.dataset.roll_no = payload.roll_no;
                            card.dataset.badge = payload.badge;
                            card.dataset.focus = payload.focus;
                            card.dataset.tags = payload.tags;
                            card.dataset.institution = payload.institution;

                            card.querySelector('.card-dept').textContent = payload.department;
                            card.querySelector('.card-name').textContent = payload.name;
                            card.querySelector('.card-role').textContent = payload.role;
                            card.querySelector('.card-focus').textContent = payload.focus;
                            card.querySelector('.card-inst').textContent = payload.institution;

                            const rollEl = card.querySelector('.card-roll');
                            if (rollEl) rollEl.textContent = payload.roll_no;

                            const words = payload.name.trim().split(' ').filter(Boolean);
                            let inits = '';
                            words.slice(0, 2).forEach(w => inits += w[0].toUpperCase());
                            card.querySelector('.card-initials').textContent = inits || 'NB';
                        }
                    } else {
                        sessionStorage.setItem('admin_active_tab', 'team');
                        window.location.hash = 'team';
                        setTimeout(() => window.location.reload(), 900);
                    }
                } else {
                    window.showTeamSectionToast('error', 'Validation Error', data.message || 'Please check form inputs.');
                }
            } catch (err) {
                console.error(err);
                window.showTeamSectionToast('error', 'Server Error', 'Failed to save changes. Please try again.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = isEditing ? 'Update Member' : 'Save Member';
            }
        });

        if (window.location.hash === '#team' && typeof switchAdminTab === 'function') {
            switchAdminTab('team');
        }
    });
</script>