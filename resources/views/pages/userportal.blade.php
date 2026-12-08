<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Overview | NutriBake Portal</title>
    <meta name="description" content="NutriBake user portal for daily fibre tracking, pickup orders, and saved bakery treats.">

    <link rel="icon" type="image/png" href="{{ asset('NB-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('NB-logo.png') }}">

    <!-- Google Fonts (Editorial Serif + Clean Modern Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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
                        serif: ['"Playfair Display"', 'serif']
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
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        [hidden] {
            display: none !important;
        }
    </style>
</head>

@php
$userKey = Auth::check() ? 'user_' . Auth::id() : 'guest';
$userName = Auth::check() ? Auth::user()->name : 'Sarah Jenkins';
$firstName = explode(' ', trim($userName))[0] ?? $userName;
$userEmail = Auth::check() ? Auth::user()->email : 'sarah.j@example.com';
$userRole = Auth::check() ? ucfirst(Auth::user()->role) : 'Member';
$userFocus = Auth::check() && Auth::user()->nutrition_focus ? Auth::user()->nutrition_focus : 'Daily Gut Wellness';
$initials = collect(explode(' ', $userName))->map(fn($part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('');
$fiberTarget = Auth::check() && Auth::user()->fiber_target ? (float) Auth::user()->fiber_target : 30.0;

// Dynamic Products from Database
$products = \App\Models\Product::where('status', 'Approved')->orWhereNull('status')->get();
if ($products->isEmpty()) {
    $products = \App\Models\Product::all();
}

// User's Saved Treats from Database
$savedTreats = Auth::check()
    ? Auth::user()->savedTreats()->latest('saved_treats.created_at')->get()
    : collect();

// Dynamic Orders from Database
$orders = Auth::check()
    ? \App\Models\Order::where('user_id', Auth::id())->orWhere('recipient_email', $userEmail)->latest()->get()
    : collect();

$deliveredStatuses = ['Delivered', 'Completed', 'Picked Up'];
$transitStatuses = ['Ready for Pickup', 'Dispatched', 'Shipped'];

$deliveredOrdersCount = $orders->filter(fn($o) => in_array($o->status ?? '', $deliveredStatuses))->count();
$activeOrdersCount = $orders->reject(fn($o) => in_array($o->status ?? '', array_merge($deliveredStatuses, ['Cancelled'])))->count();
$ordersCount = $orders->count();
$totalSpent = $orders->sum('total_amount');
$latestOrder = $orders->first();
@endphp

<body
    class="h-full bg-[#FAF7F2] text-[#2A1F1B] font-sans antialiased overflow-hidden"
    data-user-key="{{ $userKey }}"
    data-fiber-target="{{ $fiberTarget }}"
    data-target-route="{{ route('user.target') }}"
    data-saved-toggle-template="{{ Auth::check() ? route('saved-treats.toggle', ['id' => '__ID__']) : '' }}"
    data-products-url="{{ route('products') }}">

    <!-- Mobile Topbar Header -->
    <div class="lg:hidden flex items-center justify-between px-4 py-3.5 bg-white border-b border-[#E8DDCF] z-30">
        <div class="flex items-center gap-3">
            <button type="button" id="userSidebarToggle" class="p-2 rounded-xl bg-[#FAF7F2] border border-[#E8DDCF] text-[#3D261E] hover:bg-[#FAF0E4] cursor-pointer" aria-label="Toggle menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
            </button>
            <div>
                <span class="font-serif text-base text-[#3D261E] block leading-tight">{{ $userName }}</span>
                <span id="mobileUserPortalActiveLabel" class="text-[11px] text-[#5E7252] font-medium block">Overview</span>
            </div>
        </div>
        <a href="{{ url('/') }}" class="px-3 py-1.5 bg-[#FAF7F2] border border-[#E8DDCF] text-[#3D261E] rounded-full text-xs font-medium inline-flex items-center gap-1.5 hover:bg-[#FAF0E4] transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 19-7-7 7-7" />
                <path d="M19 12H5" />
            </svg>
            <span>Website</span>
        </a>
    </div>

    <div class="flex h-full w-full overflow-hidden">

        <!-- ================= FIXED LEFT SIDEBAR ================= -->
        <aside id="userSidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#E8DDCF] flex flex-col justify-between transition-transform duration-200 ease-in-out -translate-x-full lg:translate-x-0 shrink-0 h-full">

            <div class="flex flex-col h-full overflow-hidden">

                <!-- 1. Top User Profile Card -->
                <div class="p-5 border-b border-[#E8DDCF] shrink-0 bg-white space-y-4">
                    <div class="flex items-center justify-between">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#A96345] hover:text-[#3D261E] transition-colors group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:-translate-x-0.5">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>
                            <span>Back to Bakery</span>
                        </a>
                        <button type="button" id="closeUserSidebar" class="lg:hidden p-1 rounded-lg text-[#2A1F1B]/60 hover:text-[#3D261E]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-[#FAF0E4] border border-[#EAD2B9] text-[#C97D36] flex items-center justify-center font-serif font-semibold text-base shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-serif text-base text-[#3D261E] font-medium leading-tight truncate">{{ $userName }}</h2>
                            <span class="text-[11px] font-medium text-[#5E7252] inline-flex items-center gap-1 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#5E7252]"></span>
                                {{ $userRole }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 2. Clean Navigation Tabs -->
                <nav class="p-3.5 space-y-1 flex-1 overflow-y-auto no-scrollbar" role="tablist">
                    <div class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#2A1F1B]/45">Account</div>

                    <!-- 1. Overview -->
                    <button type="button" data-portal-tab="overview" onclick="switchPortalTab('overview')" id="btn-portal-overview" class="portal-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left bg-[#3D261E] text-white shadow-xs cursor-pointer">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="7" height="9" x="3" y="3" rx="1.5" />
                                <rect width="7" height="5" x="14" y="3" rx="1.5" />
                                <rect width="7" height="9" x="14" y="12" rx="1.5" />
                                <rect width="7" height="5" x="3" y="16" rx="1.5" />
                            </svg>
                            <span>Overview</span>
                        </div>
                    </button>

                    <!-- 2. My Orders -->
                    <button type="button" data-portal-tab="orders" onclick="switchPortalTab('orders')" id="btn-portal-orders" class="portal-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            <span>My Orders</span>
                        </div>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">{{ $ordersCount }}</span>
                    </button>

                    <!-- 3. Daily Fiber Tracker -->
                    <button type="button" data-portal-tab="fiber" onclick="switchPortalTab('fiber')" id="btn-portal-fiber" class="portal-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="text-[#5E7252]">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                            <span>Fiber Tracker</span>
                        </div>
                        <span id="sidebarFiberBadgeCount" class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]" title="Logged items today">0</span>
                    </button>

                    <!-- 4. Saved Treats -->
                    <button type="button" data-portal-tab="saved" onclick="switchPortalTab('saved')" id="btn-portal-saved" class="portal-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="text-[#C86B52]">
                                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                            </svg>
                            <span>Saved Treats</span>
                        </div>
                        <span id="sidebarSavedBadgeCount" class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FAF0E4] text-[#3D261E] border border-[#E8DDCF]">{{ $savedTreats->count() }}</span>
                    </button>

                    <!-- 5. Dietary Goals -->
                    <button type="button" data-portal-tab="settings" onclick="switchPortalTab('settings')" id="btn-portal-settings" class="portal-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="text-[#3D261E]/70">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <span>Dietary Goals</span>
                        </div>
                    </button>
                </nav>

                <!-- 3. Bottom Sign Out Button -->
                <div class="p-4 border-t border-[#E8DDCF] bg-[#FAF7F2] shrink-0">
                    @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-3 text-rose-700 hover:bg-rose-50 text-xs font-semibold rounded-xl transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" x2="9" y1="12" y2="12" />
                            </svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                    @else
                    <a href="{{ url('/') }}" class="w-full py-2 px-3 text-[#3D261E] hover:bg-[#FAF0E4] text-xs font-semibold rounded-xl transition-all flex items-center justify-center gap-1.5">
                        <span>Sign In</span>
                    </a>
                    @endauth
                </div>

            </div>
        </aside>

        <!-- ================= RIGHT SCROLLABLE CONTENT PANEL ================= -->
        <main class="flex-1 h-full overflow-y-auto p-5 sm:p-8 lg:p-10 space-y-8">

            <!-- ================= 1. OVERVIEW ================= -->
            <div id="portal-section-overview" class="portal-panel max-w-6xl mx-auto space-y-8">

                <div class="bg-white rounded-3xl border border-[#E8DDCF] p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-[0_6px_24px_rgba(61,38,30,0.03)]">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#5E7252] bg-[#EEF3EB] px-3 py-1 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                                {{ $userFocus }}
                            </span>
                            <span class="text-[11px] font-medium px-3 py-1 rounded-full bg-[#FAF7F2] text-[#2A1F1B]/70 border border-[#E8DDCF]">
                                Daily goal: <strong id="userProtocolTarget" class="text-[#3D261E]">{{ $fiberTarget }}g</strong>
                            </span>
                        </div>
                        <h1 class="font-serif text-3xl sm:text-4xl text-[#3D261E] font-normal tracking-tight">
                            Welcome back, {{ $firstName }}
                        </h1>
                        <p class="text-sm text-[#2A1F1B]/65">
                            Here’s a quick snapshot of your daily fibre estimates, pickup orders, and favorites.
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5 flex-wrap">
                        <button type="button" onclick="openLogTreatModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-[#FAF7F2] text-xs font-semibold rounded-full shadow-xs transition-all cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>
                            <span>Log a Treat</span>
                        </button>
                        <a href="{{ route('products') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] text-[#3D261E] hover:bg-[#FAF0E4] text-xs font-semibold rounded-full transition-all">
                            <span>Explore Bakery</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- 3 Clean Key Snapshot Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Card 1: Today's Fibre -->
                    <div class="p-6 bg-white rounded-3xl border border-[#E8DDCF] flex flex-col justify-between space-y-5 shadow-[0_4px_20px_rgba(61,38,30,0.03)]">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-[#5E7252]">Today's Fibre (est.)</span>
                            <div class="w-9 h-9 rounded-2xl bg-[#EEF3EB] text-[#5E7252] flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                                </svg>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <span id="overviewFiberIntakeDisplay" class="font-serif text-4xl text-[#3D261E] font-medium">0.0g</span>
                                <span id="overviewPercentLabel" class="text-xs font-semibold text-[#5E7252]">0% of <span class="target-val-label">{{ $fiberTarget }}g</span></span>
                            </div>
                            <div class="w-full h-2 bg-[#FAF0E4] rounded-full overflow-hidden">
                                <div id="overviewProgressBar" class="h-full bg-[#5E7252] rounded-full transition-all duration-500" style="width: 0%;"></div>
                            </div>
                            <p class="text-xs text-[#2A1F1B]/60">
                                Protein: <span id="overviewProteinDisplay" class="font-semibold text-[#A96345]">0.0g</span> · Standard composition est.
                            </p>
                        </div>

                        <div class="pt-3 border-t border-[#F2E9DE] flex items-center justify-between text-xs">
                            <span id="overviewLoggedItemsSummary" class="text-[#2A1F1B]/60 font-medium">0 logged today</span>
                            <button type="button" onclick="switchPortalTab('fiber')" class="font-semibold text-[#3D261E] hover:text-[#C97D36] inline-flex items-center gap-1 transition-colors cursor-pointer">
                                <span>Open Tracker</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Card 2: Pickup Orders -->
                    <div class="p-6 bg-white rounded-3xl border border-[#E8DDCF] flex flex-col justify-between space-y-5 shadow-[0_4px_20px_rgba(61,38,30,0.03)]">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-[#C97D36]">Pickup Orders</span>
                            <div class="w-9 h-9 rounded-2xl bg-[#FAF0E4] text-[#C97D36] flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="font-serif text-4xl text-[#3D261E] font-medium">{{ $ordersCount }}</span>
                                <span class="text-xs font-semibold text-[#5E7252]">{{ $activeOrdersCount }} in progress</span>
                            </div>
                            <p class="text-xs text-[#2A1F1B]/65 truncate">
                                @if($latestOrder)
                                Latest: <span class="font-semibold text-[#3D261E]">{{ $latestOrder->order_number }}</span> · {{ $latestOrder->status }}
                                @else
                                No pickup orders placed yet.
                                @endif
                            </p>
                        </div>

                        <div class="pt-3 border-t border-[#F2E9DE] flex items-center justify-between text-xs">
                            <span class="text-[#2A1F1B]/60 font-medium">Total: PKR {{ number_format($totalSpent, 0) }}</span>
                            <button type="button" onclick="switchPortalTab('orders')" class="font-semibold text-[#3D261E] hover:text-[#C97D36] inline-flex items-center gap-1 transition-colors cursor-pointer">
                                <span>View Orders</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Card 3: Saved Treats -->
                    <div class="p-6 bg-white rounded-3xl border border-[#E8DDCF] flex flex-col justify-between space-y-5 shadow-[0_4px_20px_rgba(61,38,30,0.03)]">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-[#C86B52]">Saved Treats</span>
                            <div class="w-9 h-9 rounded-2xl bg-[#FDF1EB] text-[#C86B52] flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                </svg>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <span id="overviewSavedCountDisplay" class="font-serif text-4xl text-[#3D261E] font-medium">{{ $savedTreats->count() }}</span>
                                <span class="text-xs font-semibold text-[#C86B52]">Favorites</span>
                            </div>
                            <p class="text-xs text-[#2A1F1B]/65">
                                @if($savedTreats->isNotEmpty())
                                Quick access to your favorite bakes.
                                @else
                                Save treats from the bakery to see them here.
                                @endif
                            </p>
                        </div>

                        <div class="pt-3 border-t border-[#F2E9DE] flex items-center justify-between text-xs">
                            <span class="text-[#2A1F1B]/60 font-medium">Curated list</span>
                            <button type="button" onclick="switchPortalTab('saved')" class="font-semibold text-[#3D261E] hover:text-[#C97D36] inline-flex items-center gap-1 transition-colors cursor-pointer">
                                <span>View Saved</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>

                <!-- Picked For You (Clean Product Highlights) -->
                <div class="space-y-5">
                    <div class="flex items-end justify-between border-b border-[#E8DDCF] pb-3.5">
                        <div>
                            <span class="text-xs font-semibold text-[#5E7252] block">Pilot Formulations</span>
                            <h2 class="font-serif text-2xl text-[#3D261E] font-normal tracking-tight">Picked For You</h2>
                        </div>
                        <a href="{{ route('recommendations') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#A96345] hover:text-[#3D261E] transition-colors">
                            <span>Personalize Match</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @forelse($products->take(3) as $product)
                        <div class="group p-4 flex flex-col justify-between bg-white rounded-3xl border border-[#E8DDCF] shadow-[0_4px_18px_rgba(61,38,30,0.03)] hover:shadow-md transition-all">
                            <div class="space-y-3.5">
                                <div class="relative aspect-[16/11] w-full overflow-hidden rounded-2xl bg-[#FAF7F2]">
                                    <img alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ asset($product->image) }}" onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                                    <div class="absolute top-2.5 right-2.5">
                                        <span class="px-2.5 py-1 bg-white/95 text-[11px] font-bold text-[#3D261E] rounded-full shadow-xs">PKR {{ number_format($product->price, 0) }}</span>
                                    </div>
                                    <div class="absolute bottom-2.5 left-2.5">
                                        <span class="px-2.5 py-1 bg-[#EEF3EB]/95 text-[11px] font-semibold text-[#5E7252] rounded-full">{{ $product->dietary_fiber }}g fibre</span>
                                    </div>
                                </div>
                                <div class="space-y-1 px-1">
                                    <h3 class="font-serif text-lg font-medium text-[#3D261E] group-hover:text-[#C97D36] transition-colors">{{ $product->name }}</h3>
                                    <p class="text-xs text-[#2A1F1B]/65 line-clamp-1">{{ $product->tagline ?? $product->description }}</p>
                                </div>
                            </div>
                            <div class="pt-3 mt-3 px-1 border-t border-[#F2E9DE] flex items-center justify-between text-xs">
                                <span class="text-[#2A1F1B]/55 font-medium">~{{ $product->calories }} kcal</span>
                                <a href="{{ route('nutrition') }}?product={{ urlencode($product->name) }}" class="text-[#A96345] font-semibold hover:text-[#3D261E] transition-colors">View Docs →</a>
                            </div>
                        </div>
                        @empty
                        <p class="col-span-3 text-xs text-[#2A1F1B]/60 py-8 text-center">No treats available right now.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- ================= 2. MY ORDERS (IN PROGRESS + DELIVERED VIEWS) ================= -->
            <div id="portal-section-orders" class="portal-panel max-w-6xl mx-auto space-y-6 hidden">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E8DDCF] pb-5">
                    <div>
                        <span class="text-xs font-semibold text-[#5E7252] block">Bakery Reservations</span>
                        <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight mt-0.5">My Orders</h2>
                    </div>

                    <div class="flex items-center gap-2.5 flex-wrap self-start sm:self-auto">
                        <div class="inline-flex items-center p-1 bg-white rounded-full border border-[#E8DDCF] shadow-2xs">
                            <button type="button" data-order-filter="all" class="order-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#3D261E] text-white transition-all cursor-pointer">
                                All ({{ $ordersCount }})
                            </button>
                            <button type="button" data-order-filter="progress" class="order-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#2A1F1B]/70 hover:text-[#3D261E] transition-all cursor-pointer">
                                In Progress ({{ $activeOrdersCount }})
                            </button>
                            <button type="button" data-order-filter="delivered" class="order-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#2A1F1B]/70 hover:text-[#3D261E] transition-all cursor-pointer">
                                Delivered ({{ $deliveredOrdersCount }})
                            </button>
                        </div>

                        <a href="{{ route('products') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full shadow-xs transition-all">
                            <span>+ New Order</span>
                        </a>
                    </div>
                </div>

                <!-- Summary Strip -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <button type="button" data-order-filter-trigger="all" class="text-left p-5 bg-white rounded-2xl border border-[#E8DDCF] hover:border-[#3D261E]/40 flex items-center justify-between shadow-2xs transition-all cursor-pointer">
                        <div>
                            <span class="text-xs font-medium text-[#2A1F1B]/60 block">Total Orders</span>
                            <span class="font-serif text-2xl text-[#3D261E] font-semibold mt-0.5 block">{{ $ordersCount }}</span>
                        </div>
                        <span class="w-10 h-10 rounded-2xl bg-[#FAF0E4] text-[#C97D36] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                        </span>
                    </button>

                    <button type="button" data-order-filter-trigger="progress" class="text-left p-5 bg-white rounded-2xl border border-[#E8DDCF] hover:border-[#C97D36]/50 flex items-center justify-between shadow-2xs transition-all cursor-pointer">
                        <div>
                            <span class="text-xs font-medium text-[#2A1F1B]/60 block">In Progress</span>
                            <span class="font-serif text-2xl text-[#C97D36] font-semibold mt-0.5 block">{{ $activeOrdersCount }}</span>
                        </div>
                        <span class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </span>
                    </button>

                    <button type="button" data-order-filter-trigger="delivered" class="text-left p-5 bg-white rounded-2xl border border-[#E8DDCF] hover:border-[#5E7252]/50 flex items-center justify-between shadow-2xs transition-all cursor-pointer">
                        <div>
                            <span class="text-xs font-medium text-[#2A1F1B]/60 block">Delivered</span>
                            <span class="font-serif text-2xl text-[#5E7252] font-semibold mt-0.5 block">{{ $deliveredOrdersCount }}</span>
                        </div>
                        <span class="w-10 h-10 rounded-2xl bg-[#EEF3EB] text-[#5E7252] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </span>
                    </button>
                </div>

                @if($orders->isEmpty())
                <div class="text-center py-16 px-6 bg-white rounded-3xl border border-[#E8DDCF] space-y-4">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#FAF0E4] text-[#C97D36] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                            <path d="M3 6h18" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h4 class="font-serif text-xl text-[#3D261E]">No Orders Yet</h4>
                        <p class="text-xs text-[#2A1F1B]/65 max-w-sm mx-auto">Explore our bakery collection and reserve your pickup batch.</p>
                    </div>
                    <a href="{{ route('products') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full transition-all shadow-xs">
                        <span>Explore Bakery →</span>
                    </a>
                </div>
                @else
                <div id="ordersCardsList" class="space-y-4">
                    @foreach($orders as $order)
                    @php
                    $statusText = $order->status ?? 'In Preparation';
                    $isDelivered = in_array($statusText, $deliveredStatuses);
                    $isTransit = in_array($statusText, $transitStatuses);
                    $isCancelled = $statusText === 'Cancelled';
                    $orderGroup = $isDelivered ? 'delivered' : ($isCancelled ? 'cancelled' : 'progress');

                    $orderItems = is_array($order->items) ? $order->items : (json_decode($order->items ?? '[]', true) ?: []);
                    $itemCount = collect($orderItems)->sum(fn($i) => (int) ($i['quantity'] ?? 1));
                    $pickupLoc = $order->pickup_location ?? $order->shipping_address ?? 'University of Sindh, Jamshoro';
                    @endphp

                    @if($isDelivered)
                    @php
                    $orderPayload = [
                        'order_number' => $order->order_number,
                        'status' => $statusText,
                        'date' => $order->created_at ? $order->created_at->format('d M Y · h:i A') : '',
                        'total_amount' => number_format((float) $order->total_amount, 0),
                        'pickup_location' => $pickupLoc,
                        'pickup_slot' => $order->pickup_slot ?? '',
                        'payment_method' => strtoupper($order->payment_method ?? 'COD'),
                        'items' => collect($orderItems)->map(fn($i) => [
                            'name' => $i['name'] ?? 'Bakery Treat',
                            'quantity' => (int) ($i['quantity'] ?? 1),
                            'line_total' => number_format(((float) ($i['price'] ?? 0)) * ((int) ($i['quantity'] ?? 1)), 0),
                        ])->values()->all(),
                    ];
                    @endphp
                    <button
                        type="button"
                        data-order-group="delivered"
                        data-delivered-order="{{ json_encode($orderPayload) }}"
                        class="user-order-card delivered-order-card w-full text-left bg-white rounded-2xl border border-[#DFD0BC] border-l-4 border-l-[#5E7252] px-4 sm:px-6 py-4 shadow-[0_4px_16px_rgba(61,38,30,0.05)] hover:shadow-[0_10px_26px_rgba(61,38,30,0.10)] hover:border-[#5E7252] transition-all duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 cursor-pointer group">

                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-[#EEF3EB] text-[#4E6342] flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="text-sm font-bold text-[#3D261E] group-hover:text-[#5E7252] transition-colors">{{ $order->order_number }}</span>
                                    <span class="text-xs text-[#2A1F1B]/55">{{ $order->created_at ? $order->created_at->format('d M Y') : '' }}</span>
                                </div>
                                <p class="text-xs text-[#2A1F1B]/65 truncate mt-0.5">
                                    {{ max(1, $itemCount) }} {{ $itemCount === 1 ? 'treat' : 'treats' }} · {{ $pickupLoc }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-3.5 shrink-0">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-[#EEF3EB] text-[#4E6342] border border-[#C9D9C0]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                {{ $statusText }}
                            </span>
                            <span class="font-serif text-base sm:text-lg font-semibold text-[#3D261E]">
                                PKR {{ number_format($order->total_amount, 0) }}
                            </span>
                            <span class="text-xs font-semibold text-[#A96345] group-hover:translate-x-0.5 transition-transform inline-flex items-center gap-1">
                                <span class="hidden md:inline">Details</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </span>
                        </div>
                    </button>

                    @else
                    @php
                    $cardAccent = $isCancelled ? 'border-l-rose-400' : ($isTransit ? 'border-l-[#C97D36]' : 'border-l-amber-500');
                    $headerTint = $isCancelled
                        ? 'bg-gradient-to-r from-rose-50/70 via-white to-[#FAF7F2]'
                        : ($isTransit ? 'bg-gradient-to-r from-[#FDF5EE] via-white to-[#FAF7F2]' : 'bg-gradient-to-r from-[#FFF9EE] via-white to-[#FAF7F2]');
                    $badgeClasses = $isCancelled
                        ? 'bg-rose-50 text-rose-700 border-rose-200'
                        : ($isTransit ? 'bg-[#FDF1EB] text-[#A96345] border-[#F2D3C5]' : 'bg-amber-50 text-amber-800 border-amber-200');
                    $stepLevel = $isCancelled ? 0 : ($isTransit ? 2 : 1);
                    @endphp

                    <div
                        data-order-group="{{ $orderGroup }}"
                        class="user-order-card bg-white rounded-3xl border border-[#DFD0BC] border-l-4 {{ $cardAccent }} overflow-hidden shadow-[0_6px_24px_rgba(61,38,30,0.06)] transition-all duration-200">

                        <div class="px-5 sm:px-6 py-4 {{ $headerTint }} border-b border-[#E8DDCF] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3 flex-wrap">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#3D261E] bg-white px-3 py-1.5 rounded-xl border border-[#DFD0BC] shadow-2xs">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                    </svg>
                                    {{ $order->order_number }}
                                </span>
                                <span class="text-xs font-medium text-[#2A1F1B]/60">
                                    {{ $order->created_at ? $order->created_at->format('d M Y · h:i A') : '' }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3.5 justify-between sm:justify-end">
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 text-xs font-semibold rounded-full border shadow-2xs {{ $badgeClasses }}">
                                    @if($isCancelled)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18 6 6 18" />
                                            <path d="m6 6 12 12" />
                                        </svg>
                                    @elseif($isTransit)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 18H3c-.6 0-1-.4-1-1V7c0-.6.4-1 1-1h10c.6 0 1 .4 1 1v11" />
                                            <path d="M14 9h4l4 4v4c0 .6-.4 1-1 1h-2" />
                                            <circle cx="7" cy="18" r="2" />
                                            <circle cx="17" cy="18" r="2" />
                                        </svg>
                                    @else
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    @endif
                                    <span>{{ $statusText }}</span>
                                </span>

                                <span class="font-serif text-lg font-semibold text-[#3D261E]">
                                    PKR {{ number_format($order->total_amount, 0) }}
                                </span>
                            </div>
                        </div>

                        @if(!$isCancelled)
                        <div class="px-5 sm:px-6 pt-4 pb-1">
                            <div class="p-3.5 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF]">
                                <div class="grid grid-cols-3 gap-2 text-[11px] font-semibold">
                                    <div class="flex items-center gap-2 {{ $stepLevel >= 1 ? 'text-[#3D261E]' : 'text-[#2A1F1B]/40' }}">
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $stepLevel >= 1 ? 'bg-[#C97D36] text-white' : 'bg-[#E8DDCF] text-[#2A1F1B]/50' }}">1</span>
                                        <span class="truncate">Preparing</span>
                                    </div>
                                    <div class="flex items-center gap-2 {{ $stepLevel >= 2 ? 'text-[#3D261E]' : 'text-[#2A1F1B]/40' }}">
                                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] shrink-0 {{ $stepLevel >= 2 ? 'bg-[#C97D36] text-white' : 'bg-[#E8DDCF] text-[#2A1F1B]/50' }}">2</span>
                                        <span class="truncate">Ready / Dispatched</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-[#2A1F1B]/40">
                                        <span class="w-5 h-5 rounded-full bg-[#E8DDCF] text-[#2A1F1B]/50 flex items-center justify-center text-[10px] shrink-0">3</span>
                                        <span class="truncate">Delivered</span>
                                    </div>
                                </div>
                                <div class="w-full h-1.5 bg-[#E8DDCF] rounded-full overflow-hidden mt-2.5">
                                    <div class="h-full bg-[#C97D36] rounded-full transition-all duration-500" style="width: {{ $stepLevel === 2 ? '66%' : '33%' }};"></div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-12 gap-5 text-xs items-stretch">
                            <div class="md:col-span-7 space-y-2.5">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#2A1F1B]/50 block">Ordered Treats</span>
                                <div class="space-y-2">
                                    @forelse($orderItems as $item)
                                    <div class="flex items-center justify-between px-3.5 py-2.5 bg-[#FAF7F2] rounded-xl border border-[#E8DDCF]/80">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="px-2 py-0.5 bg-white border border-[#E8DDCF] rounded-lg font-semibold text-[#3D261E] shrink-0">
                                                {{ $item['quantity'] ?? 1 }}x
                                            </span>
                                            <span class="font-medium text-[#3D261E] truncate">{{ $item['name'] ?? 'Bakery Treat' }}</span>
                                        </div>
                                        <span class="font-semibold text-[#C97D36] shrink-0">
                                            PKR {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0) }}
                                        </span>
                                    </div>
                                    @empty
                                    <p class="px-3.5 py-2.5 bg-[#FAF7F2] rounded-xl border border-[#E8DDCF]/80 text-[#2A1F1B]/60">Custom bakery batch</p>
                                    @endforelse
                                </div>
                            </div>

                            <div class="md:col-span-5 bg-[#FAF7F2] p-4 rounded-2xl border border-[#E8DDCF] flex flex-col justify-between space-y-3">
                                <div class="space-y-1.5">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#A96345]">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        Pickup Details
                                    </span>
                                    <p class="text-xs text-[#2A1F1B]/85 leading-relaxed font-medium">{{ $pickupLoc }}</p>
                                    @if(!empty($order->pickup_slot))
                                    <p class="text-[11px] text-[#2A1F1B]/65">
                                        Time Slot: <span class="font-semibold text-[#3D261E]">{{ $order->pickup_slot }}</span>
                                    </p>
                                    @endif
                                </div>

                                <div class="pt-2.5 border-t border-[#E8DDCF] flex items-center justify-between text-[11px]">
                                    <span class="text-[#2A1F1B]/55 font-medium">Payment Method</span>
                                    <span class="px-2.5 py-0.5 rounded-lg bg-white border border-[#E8DDCF] text-[#5E7252] font-semibold">
                                        {{ strtoupper($order->payment_method ?? 'COD') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>

                <div id="ordersFilterEmptyState" class="hidden text-center py-12 px-6 bg-white rounded-3xl border border-[#E8DDCF] space-y-2">
                    <h4 id="ordersFilterEmptyTitle" class="font-serif text-lg text-[#3D261E]">No Orders Found</h4>
                    <p id="ordersFilterEmptyDesc" class="text-xs text-[#2A1F1B]/60">No orders match this status yet.</p>
                </div>
                @endif
            </div>

            <!-- ================= 3. DAILY FIBER TRACKER ================= -->
            <div id="portal-section-fiber" class="portal-panel max-w-6xl mx-auto space-y-6 hidden">
                <div class="bg-white border border-[#E8DDCF] p-6 sm:p-8 rounded-3xl space-y-6 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#E8DDCF] pb-4">
                        <div>
                            <span class="text-xs font-semibold text-[#5E7252] block">Today · <span id="trackerTodayDateLabel"></span></span>
                            <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight mt-0.5">Daily Fiber Tracker</h2>
                        </div>
                        <button type="button" onclick="openLogTreatModal()" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-[#3D261E] text-white text-xs font-semibold rounded-full hover:bg-[#C97D36] transition-all cursor-pointer shadow-xs self-start sm:self-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>
                            <span>Log Serving</span>
                        </button>
                    </div>

                    <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF] space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-[#3D261E]">Daily Fiber Goal</span>
                            <span id="trackerTargetStatus" class="font-semibold text-[#5E7252]">0.0g / {{ $fiberTarget }}g (0%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-[#FAF0E4] rounded-full overflow-hidden">
                            <div id="trackerProgressBar" class="h-full bg-[#5E7252] rounded-full transition-all duration-500" style="width: 0%;"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-left">
                        <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF]">
                            <span class="text-[11px] text-[#2A1F1B]/60 block font-medium">Estimated Fibre</span>
                            <span id="trackerTotalFiber" class="font-serif text-2xl text-[#5E7252] block mt-0.5 font-semibold">0.0g</span>
                        </div>
                        <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF]">
                            <span class="text-[11px] text-[#A96345] block font-medium">Total Sugars (est.)</span>
                            <span id="trackerSugars" class="font-serif text-2xl text-[#A96345] block mt-0.5 font-semibold">0.0g</span>
                        </div>
                        <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF]">
                            <span class="text-[11px] text-[#2A1F1B]/60 block font-medium">Calories (est.)</span>
                            <span id="trackerCalories" class="font-serif text-2xl text-[#3D261E] block mt-0.5 font-semibold">0 kcal</span>
                        </div>
                        <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF]">
                            <span class="text-[11px] text-[#2A1F1B]/60 block font-medium">Protein (est.)</span>
                            <span id="trackerProtein" class="font-serif text-2xl text-[#3D261E] block mt-0.5 font-semibold">0.0g</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-[#2A1F1B]/55">
                        Note: Values shown are preliminary estimates based on standard ingredient composition, not laboratory-verified results.
                    </p>

                    <div class="space-y-3 pt-1">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-[#3D261E] block">Today's Intake Log</span>
                            <button type="button" id="clearTodayLogBtn" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer hidden">Clear Today</button>
                        </div>
                        <div id="loggedTreatsContainer" class="space-y-2.5 divide-y divide-[#E8DDCF]/60"></div>
                    </div>
                </div>
            </div>

            <!-- ================= 4. SAVED TREATS ================= -->
            <div id="portal-section-saved" class="portal-panel max-w-6xl mx-auto space-y-6 hidden">
                <div class="flex items-center justify-between border-b border-[#E8DDCF] pb-4">
                    <div>
                        <span class="text-xs font-semibold text-[#5E7252] block">Your Favorites</span>
                        <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight">
                            Saved Treats (<span id="portalSavedHeadingCount">{{ $savedTreats->count() }}</span>)
                        </h2>
                    </div>
                    <a href="{{ route('products') }}" class="text-xs font-semibold text-[#C97D36] hover:underline">Explore Bakery →</a>
                </div>

                <div id="portalSavedGridContainer">
                    @if($savedTreats->isEmpty())
                    <div class="text-center py-16 px-6 bg-white rounded-3xl border border-[#E8DDCF] space-y-4">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-[#FDF1EB] text-[#C86B52] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-serif text-xl text-[#3D261E]">No Saved Treats Yet</h4>
                            <p class="text-xs text-[#2A1F1B]/65 max-w-sm mx-auto">Tap the heart icon on any treat in our bakery collection to save it here.</p>
                        </div>
                        <a href="{{ route('products') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full transition-all shadow-xs">
                            <span>Browse Treats →</span>
                        </a>
                    </div>
                    @else
                    <div id="portalSavedGrid" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($savedTreats as $product)
                        <div class="saved-treat-card p-4 bg-white border border-[#E8DDCF] rounded-2xl space-y-3 shadow-xs flex flex-col justify-between" data-product-id="{{ $product->id }}">
                            <div class="space-y-3">
                                <div class="relative">
                                    <img class="w-full aspect-[16/10] object-cover rounded-xl" src="{{ asset($product->image) }}" alt="{{ $product->name }}" onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                                    <button
                                        type="button"
                                        data-portal-unsave-id="{{ $product->id }}"
                                        class="portal-unsave-btn absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-[#C86B52] text-white hover:bg-rose-700 flex items-center justify-center shadow-sm transition-colors cursor-pointer"
                                        title="Remove from saved treats"
                                        aria-label="Remove {{ $product->name }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    </button>
                                </div>
                                <div>
                                    <h4 class="font-serif text-base text-[#3D261E] font-medium">{{ $product->name }}</h4>
                                    <span class="text-xs text-[#5E7252] font-medium block mt-0.5">{{ $product->dietary_fiber }}g fibre · ~{{ $product->calories }} kcal</span>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-[#E8DDCF] flex items-center justify-between text-xs">
                                <span class="font-bold text-[#C97D36]">PKR {{ number_format($product->price, 0) }}</span>
                                <a href="{{ route('nutrition') }}?product={{ urlencode($product->name) }}" class="text-[#3D261E] font-semibold hover:underline">View Docs →</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- ================= 5. DIETARY GOALS ================= -->
            <div id="portal-section-settings" class="portal-panel max-w-6xl mx-auto space-y-6 hidden">
                <div class="border-b border-[#E8DDCF] pb-4">
                    <span class="text-xs font-semibold text-[#A96345] block">Preferences</span>
                    <h2 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal tracking-tight">Dietary Goals</h2>
                </div>

                <div class="p-6 sm:p-8 bg-white border border-[#E8DDCF] rounded-3xl space-y-5 shadow-xs">
                    <div>
                        <label class="block text-sm font-semibold text-[#3D261E]">Daily Fiber Goal (Grams per Day)</label>
                        <p class="text-xs text-[#2A1F1B]/60 mt-1">Adjust your daily target to track your progress across the portal.</p>
                    </div>

                    <div class="space-y-3">
                        <input id="dynamicFiberSlider" type="range" min="20" max="45" step="1" value="{{ $fiberTarget }}" class="w-full accent-[#3D261E] cursor-pointer">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-[#2A1F1B]/55">20g min</span>
                            <span id="fiberDisplayVal" class="font-serif text-3xl text-[#5E7252] font-semibold">{{ $fiberTarget }}g / day</span>
                            <span class="text-xs text-[#2A1F1B]/55">45g max</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" id="saveDietaryTargetBtn" class="px-6 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full transition-colors shadow-xs cursor-pointer">
                            Save Goal
                        </button>
                        <span id="saveSuccessIndicator" class="text-xs font-semibold text-[#5E7252] hidden">✓ Saved!</span>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- ================= MODAL: DELIVERED ORDER DETAILS ================= -->
    <div id="deliveredOrderModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A1A14]/60 backdrop-blur-xs" role="dialog" aria-modal="true">
        <div id="deliveredOrderModalBox" class="w-full max-w-lg bg-[#FAF7F2] border border-[#E8DDCF] rounded-3xl overflow-hidden shadow-2xl">
            <div class="p-5 sm:px-6 bg-white border-b border-[#E8DDCF] flex items-start justify-between gap-3">
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span id="modalOrderNumber" class="font-serif text-xl font-medium text-[#3D261E]"></span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 text-xs font-semibold rounded-full bg-[#EEF3EB] text-[#4E6342] border border-[#C9D9C0]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            <span id="modalOrderStatusText">Delivered</span>
                        </span>
                    </div>
                    <p id="modalOrderDate" class="text-xs text-[#2A1F1B]/60"></p>
                </div>
                <button type="button" id="closeDeliveredOrderModal" class="p-1.5 rounded-xl text-[#2A1F1B]/60 hover:text-[#3D261E] hover:bg-[#FAF7F2] cursor-pointer" aria-label="Close modal">✕</button>
            </div>

            <div class="p-5 sm:p-6 space-y-5 text-xs">
                <div class="space-y-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#2A1F1B]/50 block">Ordered Treats</span>
                    <div id="modalOrderItems" class="space-y-2 max-h-56 overflow-y-auto"></div>
                </div>

                <div class="p-4 bg-white rounded-2xl border border-[#E8DDCF] space-y-3">
                    <div class="space-y-1">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#A96345]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            Pickup Location
                        </span>
                        <p id="modalOrderLocation" class="text-xs text-[#2A1F1B]/85 font-medium leading-relaxed"></p>
                        <p id="modalOrderSlot" class="text-[11px] text-[#2A1F1B]/60 hidden"></p>
                    </div>

                    <div class="pt-3 border-t border-[#F2E9DE] flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-[#2A1F1B]/55 block">Payment</span>
                            <span id="modalOrderPayment" class="text-xs font-semibold text-[#5E7252]"></span>
                        </div>
                        <div class="text-right">
                            <span class="text-[11px] text-[#2A1F1B]/55 block">Total Paid</span>
                            <span id="modalOrderTotal" class="font-serif text-xl font-semibold text-[#3D261E]"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-4 bg-white border-t border-[#E8DDCF] flex items-center justify-end">
                <button type="button" id="closeDeliveredOrderModalBtn" class="px-5 py-2 rounded-full bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold transition-colors cursor-pointer">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: LOG BAKED SERVING ================= -->
    <div id="logTreatModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A1A14]/60 backdrop-blur-xs">
        <div class="w-full max-w-md bg-[#FAF7F2] border border-[#E8DDCF] rounded-3xl p-6 space-y-5 shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#E8DDCF] pb-3">
                <h3 class="font-serif text-xl text-[#3D261E] font-medium">Log a Baked Treat</h3>
                <button type="button" onclick="closeLogTreatModal()" class="text-[#2A1F1B]/60 hover:text-[#3D261E] text-sm font-bold p-1 cursor-pointer">✕</button>
            </div>

            <form id="logTreatForm" class="space-y-4 text-xs font-sans">
                <div>
                    <label class="block font-semibold text-[#3D261E] mb-1.5">Choose Treat *</label>
                    <select id="logTreatSelect" required class="w-full p-3 bg-white border border-[#E8DDCF] rounded-2xl text-xs text-[#3D261E] focus:outline-none focus:border-[#C97D36]">
                        @forelse($products as $p)
                        <option
                            value="{{ $p->name }}"
                            data-fiber="{{ (float) ($p->dietary_fiber ?? 0.8) }}"
                            data-sugars="{{ (float) (isset($p->sugars) ? $p->sugars : 7.0) }}"
                            data-calories="{{ (float) ($p->calories ?? 100) }}"
                            data-protein="{{ (float) (isset($p->protein) ? $p->protein : 1.5) }}">
                            {{ $p->name }} ({{ $p->dietary_fiber }}g fibre / {{ $p->serving_size ?? 'serving' }})
                        </option>
                        @empty
                        <option value="NutriBalls" data-fiber="1.8" data-sugars="7.0" data-calories="80" data-protein="1.7">NutriBalls (1.8g fibre / 20g)</option>
                        <option value="Cocolina Cookies" data-fiber="0.8" data-sugars="2.7" data-calories="73" data-protein="1.1">Cocolina Cookies (0.8g fibre / 15g)</option>
                        <option value="Banana Flour Cupcakes" data-fiber="0.8" data-sugars="11.2" data-calories="168" data-protein="1.8">Banana Flour Cupcakes (0.8g fibre / 40g)</option>
                        @endforelse
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-[#3D261E] mb-1.5">Servings *</label>
                        <input type="number" id="logTreatServings" value="1" min="0.5" max="10" step="0.5" required class="w-full p-3 bg-white border border-[#E8DDCF] rounded-2xl text-xs text-[#3D261E] focus:outline-none focus:border-[#C97D36]">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#3D261E] mb-1.5">Time or Note</label>
                        <input type="text" id="logTreatTime" value="Afternoon Snack" class="w-full p-3 bg-white border border-[#E8DDCF] rounded-2xl text-xs text-[#3D261E] focus:outline-none focus:border-[#C97D36]">
                    </div>
                </div>

                <div id="logTreatMacroPreview" class="p-3 bg-white rounded-2xl border border-[#E8DDCF] flex items-center justify-between text-[11px] font-medium text-[#2A1F1B]/80"></div>

                <div class="pt-2 flex items-center justify-end gap-2.5 border-t border-[#E8DDCF]">
                    <button type="button" onclick="closeLogTreatModal()" class="px-4 py-2 border border-[#E8DDCF] bg-white rounded-xl text-xs font-semibold text-[#3D261E] cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#3D261E] hover:bg-[#C97D36] text-white rounded-xl text-xs font-semibold shadow-xs cursor-pointer">Add to Log</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pure JavaScript (zero Blade expressions inside script) -->
    <script>
        const tabLabels = {
            overview: 'Overview',
            orders: 'My Orders',
            fiber: 'Fiber Tracker',
            saved: 'Saved Treats',
            settings: 'Dietary Goals'
        };

        function switchPortalTab(tabKey) {
            const panels = document.querySelectorAll('.portal-panel');
            const navBtns = document.querySelectorAll('.portal-nav-btn');
            const mobileLabel = document.getElementById('mobileUserPortalActiveLabel');

            panels.forEach(panel => panel.classList.add('hidden'));

            const targetPanel = document.getElementById('portal-section-' + tabKey);
            if (targetPanel) {
                targetPanel.classList.remove('hidden');
            }

            navBtns.forEach(btn => {
                btn.className = 'portal-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer';
            });

            const activeBtn = document.getElementById('btn-portal-' + tabKey);
            if (activeBtn) {
                activeBtn.className = 'portal-nav-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all text-left bg-[#3D261E] text-white shadow-xs cursor-pointer';
            }

            if (mobileLabel) {
                mobileLabel.textContent = tabLabels[tabKey] || tabKey;
            }

            const userSidebar = document.getElementById('userSidebar');
            if (userSidebar && window.innerWidth < 1024) {
                userSidebar.classList.add('-translate-x-full');
            }
        }

        function openLogTreatModal() {
            document.getElementById('logTreatModal')?.classList.remove('hidden');
            if (typeof window.updateModalMacroPreview === 'function') {
                window.updateModalMacroPreview();
            }
        }

        function closeLogTreatModal() {
            document.getElementById('logTreatModal')?.classList.add('hidden');
        }

        window.switchPortalTab = switchPortalTab;
        window.openLogTreatModal = openLogTreatModal;
        window.closeLogTreatModal = closeLogTreatModal;

        document.addEventListener('DOMContentLoaded', function() {
            const bodyData = document.body.dataset;
            const userKey = bodyData.userKey || 'guest';
            const defaultFiberTarget = parseFloat(bodyData.fiberTarget) || 30;
            const targetRouteUrl = bodyData.targetRoute || '';
            const savedToggleTemplate = bodyData.savedToggleTemplate || '';
            const productsUrl = bodyData.productsUrl || '/products';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            document.querySelectorAll('[data-portal-tab]').forEach(btn => {
                btn.addEventListener('click', function() {
                    const tab = this.getAttribute('data-portal-tab');
                    if (tab) switchPortalTab(tab);
                });
            });

            const urlParams = new URLSearchParams(window.location.search);
            const initialTab = urlParams.get('tab');
            if (initialTab && tabLabels[initialTab]) {
                switchPortalTab(initialTab);
            }

            const userSidebarToggle = document.getElementById('userSidebarToggle');
            const closeUserSidebar = document.getElementById('closeUserSidebar');
            const userSidebar = document.getElementById('userSidebar');

            if (userSidebarToggle && userSidebar) {
                userSidebarToggle.addEventListener('click', () => userSidebar.classList.remove('-translate-x-full'));
            }
            if (closeUserSidebar && userSidebar) {
                closeUserSidebar.addEventListener('click', () => userSidebar.classList.add('-translate-x-full'));
            }

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = String(str ?? '');
                return div.innerHTML;
            }

            // ================= MY ORDERS FILTER + DELIVERED MODAL =================
            const filterButtons = document.querySelectorAll('.order-filter-btn');
            const orderCards = document.querySelectorAll('.user-order-card');
            const ordersEmptyBox = document.getElementById('ordersFilterEmptyState');
            const ordersEmptyTitle = document.getElementById('ordersFilterEmptyTitle');
            const ordersEmptyDesc = document.getElementById('ordersFilterEmptyDesc');

            function applyUserOrdersFilter(filterType) {
                filterButtons.forEach(btn => {
                    const active = btn.getAttribute('data-order-filter') === filterType;
                    btn.className = active
                        ? 'order-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#3D261E] text-white transition-all cursor-pointer'
                        : 'order-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#2A1F1B]/70 hover:text-[#3D261E] transition-all cursor-pointer';
                });

                let visibleCount = 0;
                orderCards.forEach(card => {
                    const group = card.getAttribute('data-order-group');
                    const show = filterType === 'all' || group === filterType;
                    card.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                if (ordersEmptyBox) {
                    const showEmpty = orderCards.length > 0 && visibleCount === 0;
                    ordersEmptyBox.classList.toggle('hidden', !showEmpty);
                    if (showEmpty && ordersEmptyTitle && ordersEmptyDesc) {
                        if (filterType === 'progress') {
                            ordersEmptyTitle.textContent = 'No Orders In Progress';
                            ordersEmptyDesc.textContent = 'All of your placed orders have been completed or delivered.';
                        } else if (filterType === 'delivered') {
                            ordersEmptyTitle.textContent = 'No Delivered Orders Yet';
                            ordersEmptyDesc.textContent = 'Once your active orders are delivered, they will appear here.';
                        } else {
                            ordersEmptyTitle.textContent = 'No Orders Found';
                            ordersEmptyDesc.textContent = 'Explore our bakery collection to place your first order.';
                        }
                    }
                }
            }

            filterButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    applyUserOrdersFilter(this.getAttribute('data-order-filter') || 'all');
                });
            });

            document.querySelectorAll('[data-order-filter-trigger]').forEach(trigger => {
                trigger.addEventListener('click', function() {
                    applyUserOrdersFilter(this.getAttribute('data-order-filter-trigger') || 'all');
                });
            });

            const deliveredModal = document.getElementById('deliveredOrderModal');
            const deliveredModalBox = document.getElementById('deliveredOrderModalBox');
            const ordersListContainer = document.getElementById('ordersCardsList');
            const deliveredStatuses = ['Delivered', 'Completed', 'Picked Up'];

            function closeDeliveredModal() {
                deliveredModal?.classList.add('hidden');
            }

            document.getElementById('closeDeliveredOrderModal')?.addEventListener('click', closeDeliveredModal);
            document.getElementById('closeDeliveredOrderModalBtn')?.addEventListener('click', closeDeliveredModal);

            deliveredModal?.addEventListener('click', function(e) {
                if (deliveredModalBox && !deliveredModalBox.contains(e.target)) {
                    closeDeliveredModal();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && deliveredModal && !deliveredModal.classList.contains('hidden')) {
                    closeDeliveredModal();
                }
            });

            ordersListContainer?.addEventListener('click', function(e) {
                const card = e.target.closest('.delivered-order-card');
                if (!card || !deliveredModal) return;

                let orderData = null;
                try {
                    orderData = JSON.parse(card.getAttribute('data-delivered-order') || '{}');
                } catch (err) {
                    return;
                }

                if (!deliveredStatuses.includes(orderData.status)) return;

                document.getElementById('modalOrderNumber').textContent = orderData.order_number || '';
                document.getElementById('modalOrderStatusText').textContent = orderData.status || 'Delivered';
                document.getElementById('modalOrderDate').textContent = orderData.date || '';
                document.getElementById('modalOrderLocation').textContent = orderData.pickup_location || '';
                document.getElementById('modalOrderPayment').textContent = orderData.payment_method || 'COD';
                document.getElementById('modalOrderTotal').textContent = `PKR ${orderData.total_amount || '0'}`;

                const slotEl = document.getElementById('modalOrderSlot');
                if (slotEl) {
                    if (orderData.pickup_slot) {
                        slotEl.textContent = `Pickup Slot: ${orderData.pickup_slot}`;
                        slotEl.classList.remove('hidden');
                    } else {
                        slotEl.classList.add('hidden');
                    }
                }

                const itemsContainer = document.getElementById('modalOrderItems');
                if (itemsContainer) {
                    const items = Array.isArray(orderData.items) ? orderData.items : [];
                    if (items.length === 0) {
                        itemsContainer.innerHTML = `<p class="px-3.5 py-2.5 bg-white rounded-xl border border-[#E8DDCF] text-[#2A1F1B]/65">Custom bakery batch</p>`;
                    } else {
                        itemsContainer.innerHTML = items.map(item => `
                            <div class="flex items-center justify-between px-3.5 py-2.5 bg-white rounded-xl border border-[#E8DDCF]">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="px-2 py-0.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-lg font-semibold text-[#3D261E] shrink-0">${escapeHtml(item.quantity)}x</span>
                                    <span class="font-medium text-[#3D261E] truncate">${escapeHtml(item.name)}</span>
                                </div>
                                <span class="font-semibold text-[#C97D36] shrink-0">PKR ${escapeHtml(item.line_total)}</span>
                            </div>
                        `).join('');
                    }
                }

                deliveredModal.classList.remove('hidden');
            });

            // ================= SAVED TREATS REMOVAL IN PORTAL =================
            const portalSavedContainer = document.getElementById('portalSavedGridContainer');
            portalSavedContainer?.addEventListener('click', async function(e) {
                const btn = e.target.closest('.portal-unsave-btn');
                if (!btn || !savedToggleTemplate) return;

                const productId = btn.getAttribute('data-portal-unsave-id');
                if (!productId) return;

                btn.disabled = true;
                try {
                    const url = savedToggleTemplate.replace('__ID__', encodeURIComponent(productId));
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();

                    if (res.ok && data.success) {
                        const card = btn.closest('.saved-treat-card');
                        card?.remove();

                        const newCount = data.count ?? document.querySelectorAll('.saved-treat-card').length;
                        const sidebarSavedBadge = document.getElementById('sidebarSavedBadgeCount');
                        const headingCount = document.getElementById('portalSavedHeadingCount');
                        const overviewSavedCount = document.getElementById('overviewSavedCountDisplay');

                        if (sidebarSavedBadge) sidebarSavedBadge.textContent = newCount;
                        if (headingCount) headingCount.textContent = newCount;
                        if (overviewSavedCount) overviewSavedCount.textContent = newCount;

                        if (newCount === 0 && portalSavedContainer) {
                            portalSavedContainer.innerHTML = `
                                <div class="text-center py-16 px-6 bg-white rounded-3xl border border-[#E8DDCF] space-y-4">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-[#FDF1EB] text-[#C86B52] flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    </div>
                                    <div class="space-y-1">
                                        <h4 class="font-serif text-xl text-[#3D261E]">No Saved Treats Yet</h4>
                                        <p class="text-xs text-[#2A1F1B]/65 max-w-sm mx-auto">Tap the heart icon on any treat in our bakery collection to save it here.</p>
                                    </div>
                                    <a href="${productsUrl}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full transition-all shadow-xs">
                                        <span>Browse Treats →</span>
                                    </a>
                                </div>
                            `;
                        }
                    }
                } catch (err) {
                    btn.disabled = false;
                }
            });

            // ================= DYNAMIC DAILY FIBER TRACKER STATE (PDF VALUES) =================
            const todayDate = new Date();
            const todayISO = [
                todayDate.getFullYear(),
                String(todayDate.getMonth() + 1).padStart(2, '0'),
                String(todayDate.getDate()).padStart(2, '0')
            ].join('-');
            const storageKey = `nutribake_fiber_log_${userKey}_${todayISO}`;

            const dateLabel = document.getElementById('trackerTodayDateLabel');
            if (dateLabel) {
                dateLabel.textContent = todayDate.toLocaleDateString(undefined, {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric'
                });
            }

            const slider = document.getElementById('dynamicFiberSlider');
            const displayVal = document.getElementById('fiberDisplayVal');
            const protocolTarget = document.getElementById('userProtocolTarget');
            const saveBtn = document.getElementById('saveDietaryTargetBtn');
            const successIndicator = document.getElementById('saveSuccessIndicator');

            function getDefaultInitialLogs() {
                return [
                    {
                        id: 'seed-1',
                        name: 'Banana Flour Cupcakes',
                        note: 'Morning Snack (1 cupcake · 40g)',
                        servings: 1,
                        fiber: 0.8,
                        sugars: 11.2,
                        calories: 168,
                        protein: 1.8,
                        loggedAt: '08:30 AM'
                    },
                    {
                        id: 'seed-2',
                        name: 'Cocolina Cookies',
                        note: 'Afternoon Tea (1 cookie · 15g)',
                        servings: 1,
                        fiber: 0.8,
                        sugars: 2.7,
                        calories: 73,
                        protein: 1.1,
                        loggedAt: '01:15 PM'
                    },
                    {
                        id: 'seed-3',
                        name: 'NutriBalls',
                        note: 'Energy Bite (1 ball · 20g)',
                        servings: 1,
                        fiber: 1.8,
                        sugars: 7.0,
                        calories: 80,
                        protein: 1.7,
                        loggedAt: '04:00 PM'
                    }
                ];
            }

            function loadFiberLogs() {
                try {
                    const raw = localStorage.getItem(storageKey);
                    if (raw === null) {
                        const initial = getDefaultInitialLogs();
                        localStorage.setItem(storageKey, JSON.stringify(initial));
                        return initial;
                    }
                    const parsed = JSON.parse(raw);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    return getDefaultInitialLogs();
                }
            }

            let fiberLogs = loadFiberLogs();

            function saveFiberLogs() {
                try {
                    localStorage.setItem(storageKey, JSON.stringify(fiberLogs));
                } catch (e) {
                    console.warn('Unable to persist fiber logs locally');
                }
            }

            function getCurrentTarget() {
                return parseFloat(slider?.value) || defaultFiberTarget;
            }

            function renderFiberTracker() {
                const targetVal = getCurrentTarget();

                const totals = fiberLogs.reduce((acc, item) => {
                    const s = Number(item.servings) || 1;
                    acc.servings += s;
                    acc.fiber += (Number(item.fiber) || 0) * s;
                    acc.sugars += (Number(item.sugars) || 0) * s;
                    acc.calories += (Number(item.calories) || 0) * s;
                    acc.protein += (Number(item.protein) || 0) * s;
                    return acc;
                }, {
                    servings: 0,
                    fiber: 0,
                    sugars: 0,
                    calories: 0,
                    protein: 0
                });

                const totalFiber = Math.round(totals.fiber * 10) / 10;
                const totalSugars = Math.round(totals.sugars * 10) / 10;
                const totalCalories = Math.round(totals.calories);
                const totalProtein = Math.round(totals.protein * 10) / 10;
                const percent = targetVal > 0 ? Math.min(100, Math.round((totalFiber / targetVal) * 100)) : 0;
                const entryCount = fiberLogs.length;

                const sidebarBadge = document.getElementById('sidebarFiberBadgeCount');
                if (sidebarBadge) {
                    sidebarBadge.textContent = entryCount;
                    sidebarBadge.classList.toggle('bg-[#EEF3EB]', entryCount > 0);
                    sidebarBadge.classList.toggle('text-[#5E7252]', entryCount > 0);
                }

                const overviewFiber = document.getElementById('overviewFiberIntakeDisplay');
                const overviewPercent = document.getElementById('overviewPercentLabel');
                const overviewBar = document.getElementById('overviewProgressBar');
                const overviewSummary = document.getElementById('overviewLoggedItemsSummary');
                const overviewProtein = document.getElementById('overviewProteinDisplay');

                if (overviewFiber) overviewFiber.textContent = `${totalFiber.toFixed(1)}g`;
                if (overviewPercent) overviewPercent.innerHTML = `${percent}% of <span class="target-val-label">${targetVal}g</span>`;
                if (overviewBar) overviewBar.style.width = `${percent}%`;
                if (overviewSummary) {
                    const label = entryCount === 1 ? 'treat' : 'treats';
                    overviewSummary.textContent = `${entryCount} ${label} logged today`;
                }
                if (overviewProtein) overviewProtein.textContent = `${totalProtein.toFixed(1)}g`;

                const trackerTotalFiber = document.getElementById('trackerTotalFiber');
                const trackerSugars = document.getElementById('trackerSugars');
                const trackerCalories = document.getElementById('trackerCalories');
                const trackerProtein = document.getElementById('trackerProtein');
                const trackerTargetStatus = document.getElementById('trackerTargetStatus');
                const trackerProgressBar = document.getElementById('trackerProgressBar');
                const clearBtn = document.getElementById('clearTodayLogBtn');

                if (trackerTotalFiber) trackerTotalFiber.textContent = `${totalFiber.toFixed(1)}g`;
                if (trackerSugars) trackerSugars.textContent = `${totalSugars.toFixed(1)}g`;
                if (trackerCalories) trackerCalories.textContent = `${totalCalories} kcal`;
                if (trackerProtein) trackerProtein.textContent = `${totalProtein.toFixed(1)}g`;
                if (trackerTargetStatus) trackerTargetStatus.textContent = `${totalFiber.toFixed(1)}g / ${targetVal}g (${percent}%)`;
                if (trackerProgressBar) trackerProgressBar.style.width = `${percent}%`;
                if (clearBtn) clearBtn.classList.toggle('hidden', entryCount === 0);

                const container = document.getElementById('loggedTreatsContainer');
                if (container) {
                    if (entryCount === 0) {
                        container.innerHTML = `
                            <div class="py-8 text-center space-y-2">
                                <p class="text-xs text-[#2A1F1B]/65">No servings logged yet today.</p>
                                <button type="button" onclick="openLogTreatModal()" class="px-4 py-1.5 bg-[#FAF0E4] hover:bg-[#3D261E] hover:text-white text-[#3D261E] text-xs font-semibold rounded-full transition-colors cursor-pointer">
                                    + Log Your First Treat
                                </button>
                            </div>
                        `;
                    } else {
                        container.innerHTML = fiberLogs.map(item => {
                            const s = Number(item.servings) || 1;
                            const itemFiber = Math.round((Number(item.fiber) || 0) * s * 10) / 10;
                            const itemProtein = Math.round((Number(item.protein) || 0) * s * 10) / 10;
                            const itemCalories = Math.round((Number(item.calories) || 0) * s);
                            const servingBadge = s !== 1 ? `<span class="ml-1.5 text-[10px] font-semibold px-1.5 py-0.5 rounded-md bg-[#FAF0E4] text-[#C97D36]">${s}x</span>` : '';

                            return `
                                <div class="pt-3 first:pt-0 flex items-center justify-between gap-3 text-xs">
                                    <div class="min-w-0">
                                        <div class="flex items-center flex-wrap">
                                            <strong class="font-serif text-sm text-[#3D261E]">${escapeHtml(item.name)}</strong>
                                            ${servingBadge}
                                        </div>
                                        <span class="text-[11px] text-[#2A1F1B]/60 block">
                                            ${escapeHtml(item.note || 'Logged Serving')}${item.loggedAt ? ' · ' + escapeHtml(item.loggedAt) : ''}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <div class="text-right">
                                            <span class="font-semibold text-[#5E7252] block">+${itemFiber.toFixed(1)}g fibre</span>
                                            <span class="text-[11px] text-[#2A1F1B]/55">${itemProtein.toFixed(1)}g protein · ${itemCalories} kcal</span>
                                        </div>
                                        <button type="button" data-remove-id="${escapeHtml(item.id)}" class="remove-fiber-entry p-1.5 rounded-lg text-[#2A1F1B]/45 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer" title="Remove entry" aria-label="Remove ${escapeHtml(item.name)}">✕</button>
                                    </div>
                                </div>
                            `;
                        }).join('');
                    }
                }
            }

            document.getElementById('loggedTreatsContainer')?.addEventListener('click', function(e) {
                const btn = e.target.closest('.remove-fiber-entry');
                if (!btn) return;
                const idToRemove = btn.getAttribute('data-remove-id');
                fiberLogs = fiberLogs.filter(item => String(item.id) !== String(idToRemove));
                saveFiberLogs();
                renderFiberTracker();
            });

            document.getElementById('clearTodayLogBtn')?.addEventListener('click', function() {
                fiberLogs = [];
                saveFiberLogs();
                renderFiberTracker();
            });

            const logSelect = document.getElementById('logTreatSelect');
            const logServings = document.getElementById('logTreatServings');
            const macroPreview = document.getElementById('logTreatMacroPreview');

            window.updateModalMacroPreview = function() {
                if (!logSelect || !macroPreview) return;
                const opt = logSelect.options[logSelect.selectedIndex];
                if (!opt) return;
                const servings = Math.max(0.5, parseFloat(logServings?.value) || 1);
                const fiber = ((parseFloat(opt.dataset.fiber) || 0) * servings).toFixed(1);
                const sugars = ((parseFloat(opt.dataset.sugars) || 0) * servings).toFixed(1);
                const cal = Math.round((parseFloat(opt.dataset.calories) || 0) * servings);
                const prot = ((parseFloat(opt.dataset.protein) || 0) * servings).toFixed(1);

                macroPreview.innerHTML = `
                    <span class="text-[#5E7252] font-semibold">+${fiber}g fibre</span>
                    <span class="text-[#A96345]">${sugars}g sugar</span>
                    <span>${cal} kcal</span>
                    <span>${prot}g protein</span>
                `;
            };

            logSelect?.addEventListener('change', window.updateModalMacroPreview);
            logServings?.addEventListener('input', window.updateModalMacroPreview);

            slider?.addEventListener('input', function() {
                const val = this.value;
                if (displayVal) displayVal.textContent = val + 'g / day';
                if (protocolTarget) protocolTarget.textContent = val + 'g';
                renderFiberTracker();
            });

            saveBtn?.addEventListener('click', async function() {
                const val = slider?.value || defaultFiberTarget;
                if (targetRouteUrl) {
                    try {
                        await fetch(targetRouteUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                target: val
                            })
                        });
                    } catch (e) {
                        console.log('Target saved locally');
                    }
                }

                if (successIndicator) {
                    successIndicator.classList.remove('hidden');
                    setTimeout(() => successIndicator.classList.add('hidden'), 2500);
                }
            });

            document.getElementById('logTreatForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!logSelect) return;

                const selectedOpt = logSelect.options[logSelect.selectedIndex];
                const timeInput = document.getElementById('logTreatTime');
                const servings = Math.max(0.5, parseFloat(logServings?.value) || 1);

                const newEntry = {
                    id: 'log-' + Date.now() + '-' + Math.random().toString(36).slice(2, 6),
                    name: selectedOpt.value,
                    note: (timeInput?.value || '').trim() || 'Logged Serving',
                    servings: servings,
                    fiber: parseFloat(selectedOpt.dataset.fiber) || 0.8,
                    sugars: parseFloat(selectedOpt.dataset.sugars) || 7.0,
                    calories: parseFloat(selectedOpt.dataset.calories) || 100,
                    protein: parseFloat(selectedOpt.dataset.protein) || 1.5,
                    loggedAt: new Date().toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    })
                };

                fiberLogs.unshift(newEntry);
                saveFiberLogs();
                renderFiberTracker();

                if (logServings) logServings.value = '1';
                closeLogTreatModal();
            });

            renderFiberTracker();
        });
    </script>
</body>

</html>