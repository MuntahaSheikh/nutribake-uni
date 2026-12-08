<!-- User Profiles & Access Management Panel -->
<div id="admin-section-users" class="admin-panel space-y-6 hidden animate-in fade-in duration-200">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#3A2721]/15 pb-4">
        <div>
            <span class="font-mono text-[10px] uppercase tracking-wider font-bold text-[#5E7252] block">Security &amp; Identity</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E]">User Profiles &amp; Access Management</h2>
            <p class="text-xs text-[#2A1F1B]/75 mt-1 font-sans">Manage user accounts, dietary personalization goals, and elevate researchers to administrator privileges.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-mono font-bold text-[#3D261E] bg-[#FAF0E4] px-3.5 py-1.5 rounded-full border border-[#E8DDCF]" id="registeredAccountsCount">
                {{ isset($users) ? $users->count() : 0 }} Registered {{ Str::plural('Account', isset($users) ? $users->count() : 0) }}
            </span>
        </div>
    </div>

    <!-- Search & Role Filter Tabs Strip -->
    <div class="flex flex-col sm:flex-row gap-3 justify-between items-stretch sm:items-center">
        <!-- Live Search Input -->
        <div class="relative flex-1 max-w-md">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#3D261E]/40">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.34-4.34"></path>
            </svg>
            <input id="adminUserSearch" placeholder="Search by name, email, or dietary goal..." class="w-full pl-10 pr-4 py-2 bg-white border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] placeholder-[#2A1F1B]/40 focus:outline-none focus:border-[#C97D36]" type="text">
        </div>

        <!-- Role Filter Tabs (All / Admins / Users) with Real-Time Counts -->
        <div class="flex items-center gap-1.5 p-1 bg-white rounded-xl border border-[#E8DDCF] text-xs font-semibold overflow-x-auto">
            <button type="button" class="user-role-filter px-3 py-1.5 rounded-lg whitespace-nowrap transition-all bg-[#3D261E] text-white shadow-2xs" data-filter="all">
                All (<span id="countAllUsers">{{ isset($users) ? $users->count() : 0 }}</span>)
            </button>
            <button type="button" class="user-role-filter px-3 py-1.5 rounded-lg whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E]" data-filter="admin">
                🛡️ Admins (<span id="countAdminUsers">{{ isset($users) ? $users->where('role', 'admin')->count() : 0 }}</span>)
            </button>
            <button type="button" class="user-role-filter px-3 py-1.5 rounded-lg whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E]" data-filter="user">
                🌱 Regular Users (<span id="countNormalUsers">{{ isset($users) ? $users->where('role', '!=', 'admin')->count() : 0 }}</span>)
            </button>
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-3xl border border-[#E8DDCF] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF7F2] border-b border-[#E8DDCF] font-mono text-[10.5px] uppercase tracking-wider text-[#3D261E]/70">
                    <tr>
                        <th class="py-3 px-4 font-bold">User</th>
                        <th class="py-3 px-4 font-bold">Role &amp; Access</th>
                        <th class="py-3 px-4 font-bold">Fiber Target</th>
                        <th class="py-3 px-4 font-bold">Dietary Goal</th>
                        <th class="py-3 px-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DDCF]/60 font-sans" id="usersTableBody">
                    @forelse($users as $user)
                    <tr class="admin-user-row hover:bg-[#FAF7F2]/60 transition-colors"
                        id="user-row-{{ $user->id }}"
                        data-name="{{ strtolower($user->name) }}"
                        data-email="{{ strtolower($user->email) }}"
                        data-role="{{ strtolower($user->role) }}"
                        data-goal="{{ strtolower($user->nutrition_focus ?? '') }}">

                        <!-- User Avatar & Info -->
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-[#FAF0E4] border border-[#E8DDCF] text-[#3D261E] flex items-center justify-center font-bold text-xs shrink-0 font-serif">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="font-medium text-[#3D261E] block">{{ $user->name }}</span>
                                    <span class="text-[11px] text-[#2A1F1B]/60 font-mono">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Role Badge -->
                        <td class="py-3.5 px-4" id="role-badge-cell-{{ $user->id }}">
                            @if($user->role === 'admin')
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FAF0E4] text-[#C97D36] border border-[#E8DDCF] text-[10.5px] font-bold inline-flex items-center gap-1">
                                🛡️ Admin
                            </span>
                            @else
                            <span class="px-2.5 py-0.5 rounded-full bg-[#EEF3EB] text-[#5E7252] border border-[#D4E0CD] text-[10.5px] font-bold inline-flex items-center gap-1">
                                🌱 User
                            </span>
                            @endif
                        </td>

                        <!-- Fiber Target -->
                        <td class="py-3.5 px-4 font-mono font-semibold text-[#5E7252]">
                            {{ $user->fiber_target ?? 30.0 }}g / day
                        </td>

                        <!-- Dietary Goal -->
                        <td class="py-3.5 px-4 text-[#2A1F1B]/75">
                            {{ $user->nutrition_focus ?? 'High Fiber & Gut Vitality' }}
                        </td>

                        <!-- Actions (Elevate / Demote) -->
                        <td class="py-3.5 px-4 text-right">
                            @if(Auth::id() === $user->id)
                            <span class="text-[11px] font-mono text-[#2A1F1B]/40 italic">(Current You)</span>
                            @else
                            <button type="button"
                                id="role-btn-{{ $user->id }}"
                                onclick="toggleUserRole({{ $user->id }})"
                                class="text-xs font-semibold transition-colors hover:underline {{ $user->role === 'admin' ? 'text-rose-600 hover:text-rose-800' : 'text-[#C97D36] hover:text-[#3D261E]' }}">
                                {{ $user->role === 'admin' ? 'Demote to User' : 'Elevate to Admin' }}
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyUsersRow">
                        <td colspan="5" class="py-8 text-center text-xs text-[#2A1F1B]/50 font-sans">
                            No registered users found in database.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Live Search, Filter Tabs & AJAX Role Script -->
<script>
    let activeRoleFilter = 'all';

    // 1. Search & Filter Logic
    function filterUsersTable() {
        const query = (document.getElementById('adminUserSearch')?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('.admin-user-row');

        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const email = row.getAttribute('data-email') || '';
            const goal = row.getAttribute('data-goal') || '';
            const role = row.getAttribute('data-role') || '';

            const matchesSearch = !query || name.includes(query) || email.includes(query) || goal.includes(query);
            const matchesRole = (activeRoleFilter === 'all') || (role === activeRoleFilter);

            if (matchesSearch && matchesRole) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }

    // 2. Filter Buttons Event Listeners
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('adminUserSearch');
        const filterBtns = document.querySelectorAll('.user-role-filter');

        searchInput?.addEventListener('input', filterUsersTable);

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                activeRoleFilter = this.getAttribute('data-filter');

                // Update tab styles
                filterBtns.forEach(b => {
                    b.className = "user-role-filter px-3 py-1.5 rounded-lg whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E]";
                });
                this.className = "user-role-filter px-3 py-1.5 rounded-lg whitespace-nowrap transition-all bg-[#3D261E] text-white shadow-2xs";

                filterUsersTable();
            });
        });
    });

    // 3. Live AJAX Role Toggle (Elevate / Demote)
    async function toggleUserRole(userId) {
        const btn = document.getElementById(`role-btn-${userId}`);
        const badgeCell = document.getElementById(`role-badge-cell-${userId}`);
        const userRow = document.getElementById(`user-row-${userId}`);

        if (!confirm("Are you sure you want to change this user's role and privileges?")) {
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Updating...';

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const response = await fetch(`/admin/users/${userId}/toggle-role`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (response.ok && data.success) {
                const countAdmin = document.getElementById('countAdminUsers');
                const countNormal = document.getElementById('countNormalUsers');

                let adminNum = parseInt(countAdmin.textContent) || 0;
                let normalNum = parseInt(countNormal.textContent) || 0;

                if (data.new_role === 'admin') {
                    // Update Row attribute & UI
                    userRow.setAttribute('data-role', 'admin');
                    badgeCell.innerHTML = `
                        <span class="px-2.5 py-0.5 rounded-full bg-[#FAF0E4] text-[#C97D36] border border-[#E8DDCF] text-[10.5px] font-bold inline-flex items-center gap-1">
                            🛡️ Admin
                        </span>
                    `;
                    btn.textContent = 'Demote to User';
                    btn.className = 'text-xs font-semibold text-rose-600 hover:text-rose-800 hover:underline transition-colors';

                    // Update live counts
                    if (countAdmin) countAdmin.textContent = adminNum + 1;
                    if (countNormal) countNormal.textContent = Math.max(0, normalNum - 1);
                } else {
                    // Update Row attribute & UI
                    userRow.setAttribute('data-role', 'user');
                    badgeCell.innerHTML = `
                        <span class="px-2.5 py-0.5 rounded-full bg-[#EEF3EB] text-[#5E7252] border border-[#D4E0CD] text-[10.5px] font-bold inline-flex items-center gap-1">
                            🌱 User
                        </span>
                    `;
                    btn.textContent = 'Elevate to Admin';
                    btn.className = 'text-xs font-semibold text-[#C97D36] hover:text-[#3D261E] hover:underline transition-colors';

                    // Update live counts
                    if (countAdmin) countAdmin.textContent = Math.max(0, adminNum - 1);
                    if (countNormal) countNormal.textContent = normalNum + 1;
                }

                // Re-apply filter if user was filtered by tabs
                filterUsersTable();
            } else {
                alert(data.message || 'Failed to update user role.');
            }
        } catch (error) {
            console.error(error);
            alert('Server error occurred while updating role.');
        } finally {
            btn.disabled = false;
        }
    }
</script>