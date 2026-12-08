@php
$adminInquiries = $contactInquiries ?? \App\Models\ContactInquiry::latest()->get();
$totalInquiriesCount = $adminInquiries->count();
$newInquiriesCount = $adminInquiries->where('status', 'New')->count();
$reviewedInquiriesCount = $adminInquiries->where('status', 'Reviewed')->count();
$repliedInquiriesCount = $adminInquiries->where('status', 'Replied')->count();
@endphp

<!-- ================= ADMIN TAB: CONTACT INQUIRIES ================= -->
<section
    id="admin-section-contact"
    class="admin-panel space-y-6 hidden"
    data-status-url-template="{{ route('admin.inquiries.status', ['id' => '__ID__']) }}"
    data-delete-url-template="{{ route('admin.inquiries.destroy', ['id' => '__ID__']) }}">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E8DDCF] pb-5">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Academic &amp; Clinical Liaison Inbox</span>
            <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight mt-0.5">Contact &amp; Inquiries</h2>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-mono px-3 py-1.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                Total: <strong id="adminContactTotalBadge">{{ $totalInquiriesCount }}</strong>
            </span>
        </div>
    </div>

    <!-- Summary Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 bg-white rounded-2xl border border-[#E8DDCF] shadow-2xs">
            <span class="font-mono text-[10px] uppercase font-bold text-[#2A1F1B]/55 block">Total Inquiries</span>
            <span id="metricContactTotal" class="font-serif text-2xl text-[#3D261E] font-semibold mt-1 block">{{ $totalInquiriesCount }}</span>
        </div>
        <div class="p-4 bg-white rounded-2xl border border-[#E8DDCF] shadow-2xs">
            <span class="font-mono text-[10px] uppercase font-bold text-[#C97D36] block">New / Unread</span>
            <span id="metricContactNew" class="font-serif text-2xl text-[#C97D36] font-semibold mt-1 block">{{ $newInquiriesCount }}</span>
        </div>
        <div class="p-4 bg-white rounded-2xl border border-[#E8DDCF] shadow-2xs">
            <span class="font-mono text-[10px] uppercase font-bold text-[#3D261E]/70 block">Reviewed</span>
            <span id="metricContactReviewed" class="font-serif text-2xl text-[#3D261E] font-semibold mt-1 block">{{ $reviewedInquiriesCount }}</span>
        </div>
        <div class="p-4 bg-white rounded-2xl border border-[#E8DDCF] shadow-2xs">
            <span class="font-mono text-[10px] uppercase font-bold text-[#5E7252] block">Replied</span>
            <span id="metricContactReplied" class="font-serif text-2xl text-[#5E7252] font-semibold mt-1 block">{{ $repliedInquiriesCount }}</span>
        </div>
    </div>

    <!-- Search & Status Filter Bar -->
    <div class="bg-white rounded-2xl border border-[#E8DDCF] p-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 shadow-2xs">
        <input
            type="search"
            id="adminContactSearch"
            placeholder="Search by name, email, topic, or message..."
            class="w-full sm:max-w-sm px-4 py-2 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#3D261E] placeholder-[#2A1F1B]/45 focus:outline-none focus:border-[#C97D36]">

        <div class="flex items-center gap-1.5 flex-wrap" id="adminContactFilterGroup">
            <button type="button" data-status-filter="all" class="contact-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#3D261E] text-white cursor-pointer">All</button>
            <button type="button" data-status-filter="New" class="contact-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF7F2] text-[#C97D36] border border-[#E8DDCF] hover:bg-[#FDF1EB] cursor-pointer">New</button>
            <button type="button" data-status-filter="Reviewed" class="contact-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF7F2] text-[#3D261E] border border-[#E8DDCF] hover:bg-[#FAF0E4] cursor-pointer">Reviewed</button>
            <button type="button" data-status-filter="Replied" class="contact-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF7F2] text-[#5E7252] border border-[#E8DDCF] hover:bg-[#EEF3EB] cursor-pointer">Replied</button>
        </div>
    </div>

    <!-- Inquiries List -->
    <div id="adminContactList" class="space-y-3">
        @forelse($adminInquiries as $inquiry)
        @php
        $status = $inquiry->status ?? 'New';
        $badgeClass = match($status) {
        'Replied' => 'bg-[#EEF3EB] text-[#5E7252] border-[#D4E0CD]',
        'Reviewed' => 'bg-[#FAF0E4] text-[#3D261E] border-[#EAD2B9]',
        default => 'bg-[#FDF1EB] text-[#C97D36] border-[#F2D5CC]',
        };
        @endphp
        <article
            class="admin-contact-row bg-white rounded-2xl border border-[#E8DDCF] p-5 shadow-2xs space-y-3 transition-all hover:shadow-sm"
            data-id="{{ $inquiry->id }}"
            data-status="{{ $status }}"
            data-name="{{ $inquiry->name }}"
            data-email="{{ $inquiry->email }}"
            data-topic="{{ $inquiry->topic ?? 'General Inquiry' }}"
            data-message="{{ $inquiry->message }}"
            data-date="{{ $inquiry->created_at ? $inquiry->created_at->format('d M Y, h:i A') : '' }}"
            data-search="{{ strtolower($inquiry->name . ' ' . $inquiry->email . ' ' . ($inquiry->topic ?? '') . ' ' . $inquiry->message) }}">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b border-[#E8DDCF]/60 pb-3">
                <div class="flex items-start sm:items-center gap-3 flex-wrap">
                    <span class="font-mono text-[11px] font-bold px-2.5 py-1 rounded-lg bg-[#FAF7F2] border border-[#E8DDCF] text-[#3D261E]">
                        #NB-{{ $inquiry->id }}
                    </span>
                    <div>
                        <h3 class="font-serif text-base font-medium text-[#3D261E] leading-tight">{{ $inquiry->name }}</h3>
                        <a href="mailto:{{ $inquiry->email }}" class="text-xs font-mono text-[#A96345] hover:underline">{{ $inquiry->email }}</a>
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[#FAF7F2] text-[#3D261E]/80 border border-[#E8DDCF]">
                        {{ $inquiry->topic ?? 'General Inquiry' }}
                    </span>
                    <span class="contact-status-pill text-[11px] font-bold px-2.5 py-1 rounded-full border {{ $badgeClass }}">
                        {{ $status }}
                    </span>
                    <span class="text-[11px] font-mono text-[#2A1F1B]/55">
                        {{ $inquiry->created_at ? $inquiry->created_at->format('d M Y, h:i A') : '' }}
                    </span>
                </div>
            </div>

            <p class="text-xs sm:text-[13px] text-[#2A1F1B]/80 leading-relaxed line-clamp-2">
                {{ $inquiry->message }}
            </p>

            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <label class="text-[10px] font-mono uppercase font-bold text-[#2A1F1B]/55">Status:</label>
                    <select class="contact-status-select px-3 py-1.5 rounded-xl bg-[#FAF7F2] border border-[#E8DDCF] text-xs font-semibold text-[#3D261E] focus:outline-none focus:border-[#C97D36] cursor-pointer" data-id="{{ $inquiry->id }}">
                        <option value="New" {{ $status === 'New' ? 'selected' : '' }}>New</option>
                        <option value="Reviewed" {{ $status === 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                        <option value="Replied" {{ $status === 'Replied' ? 'selected' : '' }}>Replied</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" class="view-contact-btn px-3.5 py-1.5 rounded-xl bg-[#FAF7F2] hover:bg-[#3D261E] hover:text-white border border-[#E8DDCF] text-xs font-semibold text-[#3D261E] transition-colors cursor-pointer">
                        View Full Message
                    </button>
                    <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: ' . ($inquiry->topic ?? 'NutriBake Inquiry')) }}" class="px-3.5 py-1.5 rounded-xl bg-[#EEF3EB] hover:bg-[#5E7252] text-[#5E7252] hover:text-white border border-[#D4E0CD] text-xs font-semibold transition-colors">
                        Reply Email
                    </a>
                    <button type="button" data-delete-id="{{ $inquiry->id }}" class="delete-contact-btn px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 text-xs font-semibold transition-colors cursor-pointer">
                        Delete
                    </button>
                </div>
            </div>
        </article>
        @empty
        <div id="adminContactEmptyState" class="text-center py-16 px-6 bg-white rounded-3xl border border-[#E8DDCF] space-y-2">
            <span class="text-3xl block">✉️</span>
            <h4 class="font-serif text-xl text-[#3D261E]">No Contact Inquiries Yet</h4>
            <p class="text-xs text-[#2A1F1B]/65">Submissions from your public Contact &amp; Inquiries page will appear here.</p>
        </div>
        @endforelse
    </div>

    <!-- Empty Filter Message -->
    <div id="adminContactFilterEmpty" class="hidden text-center py-12 px-6 bg-white rounded-3xl border border-[#E8DDCF]">
        <p class="text-xs text-[#2A1F1B]/65">No inquiries match your current search or filter.</p>
    </div>

    <!-- View Full Inquiry Modal -->
    <div id="contactInquiryModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A1A14]/60 backdrop-blur-xs">
        <div class="w-full max-w-lg bg-[#FAF7F2] border border-[#E8DDCF] rounded-3xl p-6 space-y-4 shadow-2xl">
            <div class="flex items-start justify-between border-b border-[#E8DDCF] pb-3 gap-3">
                <div>
                    <span id="modalInquiryId" class="font-mono text-[10px] uppercase font-bold text-[#5E7252] block"></span>
                    <h3 id="modalInquiryName" class="font-serif text-xl text-[#3D261E] font-medium"></h3>
                    <a id="modalInquiryEmail" href="#" class="text-xs font-mono text-[#A96345] hover:underline"></a>
                </div>
                <button type="button" id="closeContactInquiryModal" class="p-1 text-[#2A1F1B]/60 hover:text-[#3D261E] font-bold cursor-pointer">✕</button>
            </div>

            <div class="flex items-center justify-between text-xs font-mono text-[#2A1F1B]/65">
                <span id="modalInquiryTopic" class="px-2.5 py-0.5 rounded-full bg-white border border-[#E8DDCF] text-[#3D261E] font-semibold"></span>
                <span id="modalInquiryDate"></span>
            </div>

            <div class="p-4 bg-white rounded-2xl border border-[#E8DDCF] text-xs sm:text-sm text-[#2A1F1B] leading-relaxed whitespace-pre-wrap max-h-72 overflow-y-auto" id="modalInquiryMessage"></div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#E8DDCF]">
                <button type="button" id="closeContactInquiryModalBtn" class="px-4 py-2 rounded-xl border border-[#E8DDCF] bg-white text-xs font-semibold text-[#3D261E] cursor-pointer">Close</button>
                <a id="modalInquiryReplyLink" href="#" class="px-5 py-2 rounded-xl bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold transition-colors">Reply via Email →</a>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const contactSection = document.getElementById('admin-section-contact');
        if (!contactSection) return;

        const statusUrlTemplate = contactSection.dataset.statusUrlTemplate || '';
        const deleteUrlTemplate = contactSection.dataset.deleteUrlTemplate || '';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const searchInput = document.getElementById('adminContactSearch');
        const filterBtns = document.querySelectorAll('.contact-filter-btn');
        const filterEmpty = document.getElementById('adminContactFilterEmpty');
        let activeStatusFilter = 'all';

        const statusClasses = {
            New: 'contact-status-pill text-[11px] font-bold px-2.5 py-1 rounded-full border bg-[#FDF1EB] text-[#C97D36] border-[#F2D5CC]',
            Reviewed: 'contact-status-pill text-[11px] font-bold px-2.5 py-1 rounded-full border bg-[#FAF0E4] text-[#3D261E] border-[#EAD2B9]',
            Replied: 'contact-status-pill text-[11px] font-bold px-2.5 py-1 rounded-full border bg-[#EEF3EB] text-[#5E7252] border-[#D4E0CD]'
        };

        function recalculateContactMetrics() {
            const rows = [...document.querySelectorAll('.admin-contact-row')];
            const total = rows.length;
            const newCount = rows.filter(r => r.dataset.status === 'New').length;
            const reviewedCount = rows.filter(r => r.dataset.status === 'Reviewed').length;
            const repliedCount = rows.filter(r => r.dataset.status === 'Replied').length;

            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };

            setText('metricContactTotal', total);
            setText('adminContactTotalBadge', total);
            setText('sidebarContactBadge', total);
            setText('metricContactNew', newCount);
            setText('metricContactReviewed', reviewedCount);
            setText('metricContactReplied', repliedCount);
        }

        function filterInquiries() {
            const term = (searchInput?.value || '').trim().toLowerCase();
            const rows = [...document.querySelectorAll('.admin-contact-row')];
            let visibleCount = 0;

            rows.forEach(row => {
                const matchesStatus = activeStatusFilter === 'all' || row.dataset.status === activeStatusFilter;
                const matchesSearch = !term || (row.dataset.search || '').includes(term);
                const show = matchesStatus && matchesSearch;
                row.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });

            if (filterEmpty) {
                filterEmpty.classList.toggle('hidden', !(rows.length > 0 && visibleCount === 0));
            }
        }

        searchInput?.addEventListener('input', filterInquiries);

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                activeStatusFilter = this.dataset.statusFilter || 'all';
                filterBtns.forEach(b => {
                    const isActive = b === this;
                    b.classList.toggle('bg-[#3D261E]', isActive);
                    b.classList.toggle('text-white', isActive);
                    if (!isActive) {
                        b.classList.add('bg-[#FAF7F2]');
                        if (b.dataset.statusFilter === 'New') b.classList.add('text-[#C97D36]');
                        else if (b.dataset.statusFilter === 'Replied') b.classList.add('text-[#5E7252]');
                        else b.classList.add('text-[#3D261E]');
                    } else {
                        b.classList.remove('bg-[#FAF7F2]', 'text-[#3D261E]', 'text-[#C97D36]', 'text-[#5E7252]');
                    }
                });
                filterInquiries();
            });
        });

        contactSection.addEventListener('change', async function(e) {
            const select = e.target.closest('.contact-status-select');
            if (!select || !statusUrlTemplate) return;

            const id = select.dataset.id;
            const newStatus = select.value;
            const row = select.closest('.admin-contact-row');
            const prevStatus = row?.dataset.status || 'New';

            try {
                const url = statusUrlTemplate.replace('__ID__', encodeURIComponent(id));
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                });
                const data = await res.json();

                if (res.ok && data.success && row) {
                    row.dataset.status = newStatus;
                    const pill = row.querySelector('.contact-status-pill');
                    if (pill) {
                        pill.textContent = newStatus;
                        pill.className = statusClasses[newStatus] || statusClasses.New;
                    }
                    recalculateContactMetrics();
                    filterInquiries();
                    if (typeof showToast === 'function') {
                        showToast('success', 'Status Updated', data.message);
                    }
                } else {
                    select.value = prevStatus;
                }
            } catch (err) {
                select.value = prevStatus;
            }
        });

        const modal = document.getElementById('contactInquiryModal');
        const closeModal = () => modal?.classList.add('hidden');
        document.getElementById('closeContactInquiryModal')?.addEventListener('click', closeModal);
        document.getElementById('closeContactInquiryModalBtn')?.addEventListener('click', closeModal);

        contactSection.addEventListener('click', async function(e) {
            const viewBtn = e.target.closest('.view-contact-btn');
            if (viewBtn) {
                const row = viewBtn.closest('.admin-contact-row');
                if (!row || !modal) return;

                document.getElementById('modalInquiryId').textContent = `Inquiry #NB-${row.dataset.id}`;
                document.getElementById('modalInquiryName').textContent = row.dataset.name || '';
                const emailEl = document.getElementById('modalInquiryEmail');
                emailEl.textContent = row.dataset.email || '';
                emailEl.href = `mailto:${row.dataset.email || ''}`;
                document.getElementById('modalInquiryTopic').textContent = row.dataset.topic || 'General Inquiry';
                document.getElementById('modalInquiryDate').textContent = row.dataset.date || '';
                document.getElementById('modalInquiryMessage').textContent = row.dataset.message || '';
                document.getElementById('modalInquiryReplyLink').href = `mailto:${row.dataset.email || ''}?subject=${encodeURIComponent('Re: ' + (row.dataset.topic || 'NutriBake Inquiry'))}`;

                modal.classList.remove('hidden');
                return;
            }

            const deleteBtn = e.target.closest('.delete-contact-btn');
            if (deleteBtn && deleteUrlTemplate) {
                const id = deleteBtn.dataset.deleteId;
                if (!confirm(`Delete inquiry #NB-${id}?`)) return;

                deleteBtn.disabled = true;
                try {
                    const url = deleteUrlTemplate.replace('__ID__', encodeURIComponent(id));
                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if (res.ok && data.success) {
                        deleteBtn.closest('.admin-contact-row')?.remove();
                        recalculateContactMetrics();
                        filterInquiries();
                        if (typeof showToast === 'function') {
                            showToast('success', 'Inquiry Deleted', data.message);
                        }
                    } else {
                        deleteBtn.disabled = false;
                    }
                } catch (err) {
                    deleteBtn.disabled = false;
                }
            }
        });
    });
</script>