<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NutriBake — Laboratory Admin Portal</title>
    <meta name="description" content="NutriBake Admin: Manage pilot bakery formulations, production batches, orders, sensory trials, and user accounts.">

    <link rel="icon" type="image/png" href="{{ asset('NB-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('NB-logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400..800;1,400..800&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cocoa: '#3D261E',
                        terracotta: '#A96345',
                        orange: '#C97D36',
                        sage: '#5E7252',
                        paper: '#FAF5ED',
                        cream: '#FAF7F2',
                        sand: '#E5D4C0',
                        borderSubtle: '#E8DDCF'
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                        display: ['"Cinzel"', 'serif']
                    }
                }
            }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            scrollbar-width: none;
        }
    </style>
</head>

<body class="h-full bg-[#FAF7F2] text-[#2A1F1B] font-sans antialiased overflow-hidden">

    <!-- Mobile Admin Topbar Bar (Only on small screens) -->
    <div class="lg:hidden flex items-center justify-between p-4 bg-white border-b border-[#E8DDCF] z-30 shadow-xs">
        <div class="flex items-center gap-2.5">
            <button type="button" id="adminSidebarToggle" class="p-2 rounded-xl bg-[#FAF7F2] border border-[#E8DDCF] text-[#3D261E] hover:bg-[#E8DDCF] cursor-pointer" aria-label="Toggle admin sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5h16M4 12h16M4 19h16" />
                </svg>
            </button>
            <div>
                <span class="font-serif text-base font-normal text-[#3D261E]">NutriBake Admin</span>
                <span id="mobileAdminActiveLabel" class="text-[10px] text-[#5E7252] font-semibold block capitalize">Dashboard Overview</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ url('/') }}" class="px-2.5 py-1.5 border border-[#E8DDCF] bg-white text-[#3D261E] rounded-xl text-xs font-semibold">← Site</a>
            <button type="button" onclick="openProductModal()" class="px-3 py-1.5 bg-[#3D261E] text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 hover:bg-[#C97D36] transition-colors shadow-xs cursor-pointer">
                <span>+ New</span>
            </button>
        </div>
    </div>

    <!-- Main Admin Container -->
    <div class="flex h-full w-full overflow-hidden">

        <!-- Left Sidebar Partial (Fixed) -->
        @include('partials.admin-sidebar')

        <!-- Right Main Panel (Scrollable) -->
        <main class="flex-1 h-full overflow-y-auto p-4 sm:p-6 lg:p-8 space-y-8">

            <!-- 1. Overview Partial -->
            @include('partials.admin.dashboard-overview')

            <!-- 2. Formulation Table Partial -->
            @include('partials.admin.formulation-table')

            <!-- 3. Production, Stock, Costing & Wastage Partial -->
            @include('partials.admin.production-lab')

            <!-- 4. Trial Orders Partial -->
            @include('partials.admin.trial-orders')

            <!-- 5. Sensory Trials Partial -->
            @include('partials.admin.sensory-trials')

            <!-- 6. RS2 Calculator Partial -->
            @include('partials.admin.rs2-calculator')

            <!-- 7. Website CMS Partial -->
            @include('partials.admin.website-cms')

            <!-- 8. Team Management Partial -->
            @include('partials.admin.team-management')

            <!-- 9. Contact Inquiries Partial -->
            @include('partials.admin.contact')

            <!-- 10. Alerts Management Partial -->
            @include('partials.admin.alerts-management')

            <!-- 11. Users Management Partial -->
            @include('partials.admin.user-management')

            <!-- 12. Database Diagnostics Partial -->
            @include('partials.admin.database-diagnostics')

            <!-- 13. Research Analytics Partial -->
            @include('partials.admin.research-analytics')

        </main>

    </div>

    <!-- Reusable Add Product Modal Included -->
    @include('partials.admin.add-product-modal')

    <script>
        const adminTabLabels = {
            overview: 'Dashboard Overview',
            formulation: 'Formulation',
            production: 'Production & Lab',
            orders: 'Orders',
            sensory: 'Sensory Trials',
            rs2: 'RS2 Calculator',
            website: 'Website CMS',
            team: 'Team Management',
            contact: 'Contact Inquiries',
            alerts: 'Alerts',
            users: 'Users',
            database: 'Database',
            analytics: 'Analytics'
        };

        // Universal Admin Tab Switcher Engine
        function switchAdminTab(tabKey) {
            const panels = document.querySelectorAll('.admin-panel');
            const navItems = document.querySelectorAll('.admin-nav-item');
            const mobileLabel = document.getElementById('mobileAdminActiveLabel');

            panels.forEach(panel => panel.classList.add('hidden'));

            const targetPanel = document.getElementById('admin-section-' + tabKey);
            if (targetPanel) {
                targetPanel.classList.remove('hidden');
            }

            navItems.forEach(item => {
                item.className = 'admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer';
            });

            const activeBtn = document.getElementById('btn-admin-' + tabKey);
            if (activeBtn) {
                activeBtn.className = 'admin-nav-item w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left bg-[#3D261E] text-white shadow-xs cursor-pointer';
            }

            if (mobileLabel) {
                mobileLabel.textContent = adminTabLabels[tabKey] || (tabKey.charAt(0).toUpperCase() + tabKey.slice(1));
            }

            const adminSidebar = document.getElementById('adminSidebar');
            if (adminSidebar && window.innerWidth < 1024) {
                adminSidebar.classList.add('-translate-x-full');
            }
        }

        window.switchAdminTab = switchAdminTab;

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const initialTab = urlParams.get('tab');
            if (initialTab && adminTabLabels[initialTab]) {
                switchAdminTab(initialTab);
            }

            const adminSidebarToggle = document.getElementById('adminSidebarToggle');
            const closeAdminSidebar = document.getElementById('closeAdminSidebar');
            const adminSidebar = document.getElementById('adminSidebar');

            if (adminSidebarToggle && adminSidebar) {
                adminSidebarToggle.addEventListener('click', () => adminSidebar.classList.remove('-translate-x-full'));
            }
            if (closeAdminSidebar && adminSidebar) {
                closeAdminSidebar.addEventListener('click', () => adminSidebar.classList.add('-translate-x-full'));
            }
        });
    </script>
</body>

</html>