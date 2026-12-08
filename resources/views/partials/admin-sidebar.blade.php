<!-- Left Admin Navigation Sidebar Partial -->
<aside id="adminSidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#E8DDCF] flex flex-col justify-between transition-transform duration-200 ease-in-out -translate-x-full lg:translate-x-0 shrink-0 h-full">
    <div class="flex flex-col h-full overflow-hidden">

        <!-- 1. Top Section: Header & Back Button (Fixed) -->
        <div class="p-5 border-b border-[#E8DDCF] shrink-0 bg-white space-y-3">
            <div class="flex items-center justify-between">
                <button type="button" id="closeAdminSidebar" class="lg:hidden p-1 rounded-lg text-[#2A1F1B]/60 hover:text-[#3D261E]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <!-- Official NutriBake Logo -->
                <div class="relative w-9 h-9 rounded-xl flex items-center justify-center border border-[#E8DDCF] bg-[#FAF5ED] shadow-xs shrink-0 p-1">
                    <img alt="NutriBake Logo" class="w-full h-full object-contain" src="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}" onerror="this.onerror=null;this.src='{{ asset('NB-logo.png') }}'">
                </div>
                <div>
                    <h2 class="font-serif text-lg text-[#3D261E] font-medium leading-none">NutriBake</h2>
                    <span class="text-[10px] font-bold text-[#5E7252] uppercase tracking-wider block mt-1">Admin Portal</span>
                </div>
            </div>
        </div>

        <!-- 2. Scrollable Middle Section: Tabs Only (Scrolls vertically) -->
        <nav class="p-3 space-y-1 flex-1 overflow-y-auto no-scrollbar" role="tablist">
            <div class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#2A1F1B]/50">Menu</div>

            <!-- 1. Dashboard Overview -->
            <button type="button" onclick="switchAdminTab('overview')" id="btn-admin-overview" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left bg-[#3D261E] text-white shadow-xs cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="7" x="3" y="3" rx="1"></rect>
                        <rect width="7" height="7" x="14" y="3" rx="1"></rect>
                        <rect width="7" height="7" x="14" y="14" rx="1"></rect>
                        <rect width="7" height="7" x="3" y="14" rx="1"></rect>
                    </svg>
                    <span>Overview</span>
                </div>
            </button>

            <!-- 2. Formulation -->
            <button type="button" onclick="switchAdminTab('formulation')" id="btn-admin-formulation" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"></path>
                        <path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12"></path>
                        <path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17"></path>
                    </svg>
                    <span>Formulation</span>
                </div>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                    {{ isset($products) ? $products->count() : \App\Models\Product::count() }}
                </span>
            </button>

            <!-- 3. Production & Lab (Stock, Costing & Wastage) -->
            <button type="button" onclick="switchAdminTab('production')" id="btn-admin-production" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#5E7252]">
                        <path d="M9 3h6"></path>
                        <path d="M10 3v5l-4.5 9A2 2 0 0 0 7.3 20h9.4a2 2 0 0 0 1.8-3L14 8V3"></path>
                    </svg>
                    <span>Production &amp; Lab</span>
                </div>
                <span id="sidebarProductionBadge" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                    {{ isset($productionBatches) ? $productionBatches->count() : (\Illuminate\Support\Facades\Schema::hasTable('production_batches') ? \App\Models\ProductionBatch::count() : 0) }}
                </span>
            </button>

            <!-- 4. Orders -->
            <button type="button" onclick="switchAdminTab('orders')" id="btn-admin-orders" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path>
                        <path d="M12 22V12"></path>
                        <polyline points="3.29 7 12 12 20.71 7"></polyline>
                        <path d="m7.5 4.27 9 5.15"></path>
                    </svg>
                    <span>Orders</span>
                </div>
                <span id="sidebarOrdersBadge" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                    {{ isset($orders) ? $orders->count() : \App\Models\Order::count() }}
                </span>
            </button>

            <!-- 5. Sensory -->
            <button type="button" onclick="switchAdminTab('sensory')" id="btn-admin-sensory" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path>
                        <circle cx="12" cy="8" r="6"></circle>
                    </svg>
                    <span>Sensory</span>
                </div>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                    {{ isset($sensoryTrials) ? $sensoryTrials->count() : \App\Models\SensoryTrial::count() }}
                </span>
            </button>

            <!-- 6. RS2 Calculator -->
            <button type="button" onclick="switchAdminTab('rs2')" id="btn-admin-rs2" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <rect width="16" height="20" x="4" y="2" rx="2"></rect>
                        <line x1="8" x2="16" y1="6" y2="6"></line>
                        <line x1="16" x2="16" y1="14" y2="18"></line>
                        <path d="M16 10h.01"></path>
                        <path d="M12 10h.01"></path>
                        <path d="M8 10h.01"></path>
                        <path d="M12 14h.01"></path>
                        <path d="M8 14h.01"></path>
                        <path d="M12 18h.01"></path>
                        <path d="M8 18h.01"></path>
                    </svg>
                    <span>RS2 Calculator</span>
                </div>
            </button>

            <!-- 7. Website CMS -->
            <button type="button" onclick="switchAdminTab('website')" id="btn-admin-website" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                        <path d="M2 12h20"></path>
                    </svg>
                    <span>Website CMS</span>
                </div>
            </button>

            <!-- 8. Team Management -->
            <button type="button" onclick="switchAdminTab('team')" id="btn-admin-team" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <path d="m16 11 2 2 4-4"></path>
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                    </svg>
                    <span>Team Management</span>
                </div>
                <span id="sidebarTeamBadge" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                    {{ isset($teamMembers) ? $teamMembers->count() : \App\Models\TeamMember::count() }}
                </span>
            </button>

            <!-- 9. Contact Inquiries -->
            <button type="button" onclick="switchAdminTab('contact')" id="btn-admin-contact" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <span>Contact</span>
                </div>
                <span id="sidebarContactBadge" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                    {{ isset($contactInquiries) ? $contactInquiries->count() : \App\Models\ContactInquiry::count() }}
                </span>
            </button>

            <!-- 10. Alerts -->
            <button type="button" onclick="switchAdminTab('alerts')" id="btn-admin-alerts" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <path d="M10.268 21a2 2 0 0 0 3.464 0"></path>
                        <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"></path>
                    </svg>
                    <span>Alerts</span>
                </div>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">3</span>
            </button>

            <!-- 11. Users -->
            <button type="button" onclick="switchAdminTab('users')" id="btn-admin-users" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                    </svg>
                    <span>Users</span>
                </div>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">
                    {{ isset($users) ? $users->count() : \App\Models\User::count() }}
                </span>
            </button>

            <!-- 12. Database -->
            <button type="button" onclick="switchAdminTab('database')" id="btn-admin-database" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                        <path d="M3 5V19A9 3 0 0 0 21 19V5"></path>
                        <path d="M3 12A9 3 0 0 0 21 12"></path>
                    </svg>
                    <span>Database</span>
                </div>
            </button>

            <!-- 13. Analytics -->
            <button type="button" onclick="switchAdminTab('analytics')" id="btn-admin-analytics" class="admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                        <path d="M5 21v-6"></path>
                        <path d="M12 21V3"></path>
                        <path d="M19 21V9"></path>
                    </svg>
                    <span>Analytics</span>
                </div>
            </button>
        </nav>

        <!-- 3. Bottom Section: Back to Website (Fixed) -->
        <div class="p-4 border-t border-[#E8DDCF] bg-[#FAF7F2] space-y-2 shrink-0">
            <a href="{{ url('/') }}" class="w-full py-2 px-3 border border-[#E6D9CC] text-[#3D261E] bg-white hover:bg-[#FAF0E4] text-xs font-semibold rounded-xl transition-all flex items-center justify-center gap-1.5 shadow-2xs">
                <span>← Back to Website</span>
            </a>
        </div>

    </div>
</aside>