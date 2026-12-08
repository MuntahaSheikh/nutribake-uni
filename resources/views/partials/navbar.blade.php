@php
$navSavedTreats = Auth::check()
    ? Auth::user()->savedTreats()->latest('saved_treats.created_at')->get()
    : collect();
$navSavedTreatsCount = $navSavedTreats->count();
@endphp

<!-- Announcement bar -->
<aside aria-label="Announcement" class="bg-[#3D261E] text-[#FAF7F2] py-1.5 px-4 text-center text-[11px] font-medium tracking-wide flex items-center justify-center gap-2 flex-wrap">
    <span class="inline-flex items-center gap-1 text-[#E49A44]">
        <span class="animate-pulse">✦</span>
        <span>Pilot Bakery Formulations</span>
    </span>
    <span class="hidden sm:inline text-[#FAF7F2]/40">•</span>
    <span class="hidden sm:inline text-[#FAF7F2]/85">1 Packet = 6 Pieces · Order 1 to 5 Packets (6–30 Pieces)</span>
    <span class="text-[#FAF7F2]/40">•</span>
    <a href="{{ route('nutrition') }}" class="text-[#E49A44] hover:text-[#FAF7F2] underline underline-offset-2 transition-colors font-semibold">View Nutrition Docs →</a>
</aside>

<!-- Header -->
<header class="sticky top-0 z-40 w-full bg-[#FAF7F2]/95 backdrop-blur-md py-4 border-b border-[#E8DDCF]/60">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between gap-4">

        <!-- Logo -->
        <a href="{{ url('/') }}" class="group flex items-center text-left transition-transform hover:scale-[1.01]" aria-label="NutriBake Home">
            <span class="inline-flex items-center gap-2.5">
                <span class="relative w-10 h-10 rounded-xl flex items-center justify-center border border-[#3A2721]/15 bg-[#FAF5ED] shadow-xs shrink-0 p-1 transition-transform duration-300 group-hover:scale-105">
                    <img alt="NutriBake Logo" class="w-full h-full object-contain" src="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}" onerror="this.onerror=null;this.src='{{ asset('NB-logo.png') }}'">
                </span>
                <span class="flex flex-col text-left">
                    <span class="flex items-baseline gap-1.5">
                        <span class="font-serif text-2xl tracking-[-0.02em] font-normal text-[#3D261E] leading-none group-hover:text-[#A96345] transition-colors">
                            Nutri<span class="italic font-light text-[#A96345] pl-0.5">Bake</span>
                        </span>
                        <span class="font-mono text-[8.5px] uppercase tracking-wider font-semibold text-[#657258] hidden sm:inline-block bg-[#657258]/10 border border-[#657258]/25 px-1.5 py-0.5 rounded">PILOT</span>
                    </span>
                </span>
            </span>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-1 lg:gap-1.5 bg-[#E5D4C0] p-1 sm:p-1.5 rounded-full border border-[#D1BFA9] shadow-[inset_0_1px_2px_rgba(61,38,30,0.06)]" aria-label="Main navigation">
            <a href="{{ route('products') }}" class="text-[11.5px] lg:text-xs px-2.5 sm:px-3 lg:px-4 py-1 sm:py-1.5 rounded-full font-medium whitespace-nowrap transition-all {{ Request::routeIs('products') ? 'bg-[#3D261E] text-[#FAF5ED] font-semibold shadow-xs' : 'text-[#3D261E]/80 hover:text-[#3D261E] hover:bg-[#FAF7F2]' }}">Products</a>
            <a href="{{ route('nutrition') }}" class="text-[11.5px] lg:text-xs px-2.5 sm:px-3 lg:px-4 py-1 sm:py-1.5 rounded-full font-medium whitespace-nowrap transition-all {{ Request::routeIs('nutrition') ? 'bg-[#3D261E] text-[#FAF5ED] font-semibold shadow-xs' : 'text-[#3D261E]/80 hover:text-[#3D261E] hover:bg-[#FAF7F2]' }}">Nutrition</a>
            <a href="{{ route('recommendations') }}" class="text-[11.5px] lg:text-xs px-2.5 sm:px-3 lg:px-4 py-1 sm:py-1.5 rounded-full font-medium whitespace-nowrap transition-all {{ Request::routeIs('recommendations') ? 'bg-[#3D261E] text-[#FAF5ED] font-semibold shadow-xs' : 'text-[#3D261E]/80 hover:text-[#3D261E] hover:bg-[#FAF7F2]' }}">Recommendations</a>
            <a href="{{ route('about') }}" class="text-[11.5px] lg:text-xs px-2.5 sm:px-3 lg:px-4 py-1 sm:py-1.5 rounded-full font-medium whitespace-nowrap transition-all {{ Request::routeIs('about') ? 'bg-[#3D261E] text-[#FAF5ED] font-semibold shadow-xs' : 'text-[#3D261E]/80 hover:text-[#3D261E] hover:bg-[#FAF7F2]' }}">About</a>
        </nav>

        <!-- Header Actions -->
        <div class="flex items-center gap-2 sm:gap-3">
            <!-- 1. Search Button -->
            <button type="button" id="openSearchModal" class="hidden lg:flex items-center gap-1.5 rounded-full border border-[#E6D9CC]/80 bg-white/70 px-3 py-2 text-xs text-[#3D261E]/75 transition-all hover:bg-white hover:text-[#3D261E] shadow-sm cursor-pointer" title="Search treats" aria-label="Search products">
                <span class="text-base leading-none">⌕</span>
                <span class="text-[11.5px] text-[#2A1F1B]/60">Search treats...</span>
            </button>

            <!-- 2. Saved Treats Button with Live Dropdown -->
            <div class="relative"
                id="savedTreatsWrapper"
                data-authenticated="{{ Auth::check() ? 'true' : 'false' }}"
                data-toggle-url-template="{{ Auth::check() ? route('saved-treats.toggle', ['id' => '__ID__']) : '' }}">

                <button
                    type="button"
                    id="savedTreatsButton"
                    class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#E6D9CC]/80 bg-white/70 text-[#3D261E] transition-all hover:scale-105 hover:bg-[#FDF1EB] cursor-pointer"
                    title="View your saved treats"
                    aria-label="View saved treats"
                    aria-haspopup="true"
                    aria-expanded="false">
                    <span class="text-lg leading-none text-[#C86B52]">♥</span>
                    <span id="navSavedBadge" class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-[#C86B52] text-[9px] font-bold leading-none text-white {{ $navSavedTreatsCount === 0 ? 'hidden' : '' }}">{{ $navSavedTreatsCount }}</span>
                </button>

                <div id="savedTreatsDropdown" class="hidden absolute -right-12 sm:right-0 mt-2 w-72 sm:w-80 bg-white rounded-2xl border border-[#E6DDCF] z-50 shadow-xl text-left overflow-hidden">
                    <div class="px-4 py-3 border-b border-[#F4ECE2] bg-[#FAF7F2]/70 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#3D261E]">Saved Treats</p>
                            <p class="text-[10px] text-[#5E7252] font-medium">Your favorite pilot formulations</p>
                        </div>
                        <span id="navSavedDropdownCount" class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-full bg-[#FDF1EB] text-[#C86B52] border border-[#F2D5CC]">
                            {{ $navSavedTreatsCount }} {{ $navSavedTreatsCount === 1 ? 'item' : 'items' }}
                        </span>
                    </div>

                    <div id="navSavedDropdownList" class="max-h-64 overflow-y-auto divide-y divide-[#F4ECE2]">
                        @forelse($navSavedTreats->take(5) as $treat)
                        <div class="px-4 py-3 hover:bg-[#FAF7F2] flex items-center gap-3 transition-colors group">
                            <a href="{{ route('nutrition') }}?product={{ urlencode($treat->name) }}" class="flex items-center gap-3 flex-1 min-w-0">
                                <img
                                    src="{{ asset($treat->image) }}"
                                    alt="{{ $treat->name }}"
                                    class="w-11 h-11 object-cover rounded-xl border border-[#E8DDCF] bg-[#FAF7F2] shrink-0"
                                    onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                                <div class="flex-1 min-w-0">
                                    <p class="font-serif text-xs font-medium text-[#3D261E] group-hover:text-[#C97D36] truncate transition-colors">{{ $treat->name }}</p>
                                    <div class="flex items-center gap-2 mt-0.5 text-[10.5px]">
                                        <span class="text-[#5E7252] font-semibold">{{ $treat->dietary_fiber }}g fibre</span>
                                        <span class="text-[#2A1F1B]/30">•</span>
                                        <span class="font-mono font-bold text-[#C97D36]">PKR {{ number_format($treat->price, 0) }} / pkt</span>
                                    </div>
                                </div>
                            </a>
                            <button
                                type="button"
                                data-unsave-id="{{ $treat->id }}"
                                class="nav-unsave-btn p-1.5 rounded-lg text-[#C86B52] hover:bg-rose-50 hover:text-rose-700 transition-colors cursor-pointer"
                                title="Remove from saved"
                                aria-label="Remove {{ $treat->name }}">✕</button>
                        </div>
                        @empty
                        <div class="px-4 py-6 text-center space-y-1">
                            <p class="text-xs font-medium text-[#3D261E]">No saved treats yet</p>
                            <p class="text-[11px] text-[#2A1F1B]/60">Tap ♥ on any treat in Products to save it here.</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="p-3 border-t border-[#F4ECE2] bg-[#FAF7F2]">
                        <a href="{{ route('userportal') }}?tab=saved" class="w-full py-2.5 px-4 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-xl transition-all flex items-center justify-center gap-1.5 shadow-xs">
                            <span>Go to Saved Treats</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. DYNAMIC SHOPPING CART BUTTON -->
            <button type="button" onclick="toggleCartDrawer()" class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#E6D9CC]/80 bg-white/70 text-[#3D261E] transition-all hover:scale-105 hover:bg-[#FAF0E4] shadow-xs cursor-pointer" title="View your shopping basket" aria-label="View shopping basket">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#3D261E]">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                    <path d="M3 6h18"></path>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span id="navCartBadge" class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-[#C97D36] text-[9.5px] font-bold leading-none text-white shadow-xs" style="display: none;">0</span>
            </button>

            <!-- 4. Authentication State Trigger -->
            @auth
            <div class="relative hidden lg:block" id="userMenuWrapper">
                <button type="button" id="userMenuButton" class="w-8 h-8 rounded-full bg-[#3D261E] text-[#FAF5ED] flex items-center justify-center text-xs font-serif {{ Request::routeIs('userportal') ? 'ring-2 ring-[#C97D36] ring-offset-2 ring-offset-[#FAF7F2]' : '' }} hover:bg-[#C97D36] transition-all shadow-sm focus:outline-none cursor-pointer" aria-haspopup="true" aria-expanded="false" aria-label="Account options">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>

                <div id="userDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-2xl border border-[#E6D9CC] py-2 z-50 shadow-xl text-left transition-all duration-200">
                    <div class="px-4 py-2 border-b border-[#F4ECE2]">
                        <p class="text-xs font-semibold text-[#3D261E] truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-[#5E7252] font-medium capitalize mt-0.5">🌱 {{ Auth::user()->role }} Portal</p>
                    </div>

                    <a href="{{ route('userportal') }}" class="w-full text-left px-4 py-2.5 text-xs text-[#2A1F1B] hover:bg-[#FAF7F2] flex items-center gap-2.5 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36]">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span>My Treats &amp; Fiber Log</span>
                    </a>

                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin') }}" class="w-full text-left px-4 py-2.5 text-xs text-[#2A1F1B] hover:bg-[#FAF7F2] flex items-center gap-2.5 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#3D261E]">
                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                            <path d="M12 8v4"></path>
                            <path d="M12 16h.01"></path>
                        </svg>
                        <span>Laboratory Admin</span>
                    </a>
                    @endif

                    <div class="border-t border-[#F4ECE2] my-1"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-xs text-rose-700 hover:bg-rose-50 flex items-center gap-2 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-rose-700">
                                <path d="m16 17 5-5-5-5"></path>
                                <path d="M21 12H9"></path>
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            </svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
            @else
            <button type="button" onclick="openAuthModal('signin')" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-[#E6D9CC]/80 bg-white/80 hover:bg-[#FAF0E4] text-[#3D261E] text-xs font-semibold transition-all shadow-2xs cursor-pointer">
                <span>Sign In</span>
            </button>
            @endauth

            <!-- 5. Get Started Button -->
            <a href="{{ route('recommendations') }}" class="btn-sweet hidden items-center gap-1.5 bg-[#3D261E] px-4 py-2 text-xs font-semibold tracking-wide text-[#FAF7F2] shadow-sm transition-all hover:bg-[#C97D36] sm:px-5 lg:inline-flex">
                Get Started <span aria-hidden="true">→</span>
            </a>

            <!-- 6. Mobile Menu Button -->
            <button id="menuToggle" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[#3D261E] transition-colors hover:bg-black/5 lg:hidden cursor-pointer" aria-label="Toggle Navigation" aria-expanded="false" type="button">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5h16M4 12h16M4 19h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <nav id="mobileMenu" class="hidden md:hidden px-5 pt-4 pb-2 border-t border-[#E8DDCF] bg-[#FAF7F2]" aria-label="Mobile navigation">
        <div class="flex flex-col gap-1">
            @auth
            <div class="p-3 bg-[#FAF0E4] rounded-xl flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-[#3D261E] block">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] text-[#5E7252] block capitalize">{{ Auth::user()->role }} Portal</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-rose-700 font-bold hover:underline cursor-pointer">Sign Out</button>
                </form>
            </div>
            @else
            <button type="button" onclick="openAuthModal('signin')" class="text-left rounded-xl px-4 py-3 text-sm text-[#C97D36] font-semibold bg-[#FAF0E4] cursor-pointer">
                Sign In / Register
            </button>
            @endauth

            <button type="button" id="openSearchModalMobile" class="text-left rounded-xl px-4 py-3 text-sm text-[#3D261E]/80 hover:bg-[#E5D4C0] flex items-center justify-between cursor-pointer">
                <span>Search Treats...</span>
                <span class="text-xs">⌕</span>
            </button>

            <button type="button" onclick="toggleCartDrawer()" class="text-left rounded-xl px-4 py-3 text-sm text-[#3D261E]/80 hover:bg-[#E5D4C0] flex items-center justify-between cursor-pointer">
                <span>🛍️ Shopping Basket</span>
                <span id="mobileCartBadge" class="text-xs font-bold font-mono bg-[#C97D36] text-white px-2.5 py-0.5 rounded-full" style="display: none;">0</span>
            </button>

            <a class="rounded-xl px-4 py-3 text-sm {{ Request::routeIs('products') ? 'bg-[#E5D4C0] font-semibold text-[#3D261E]' : 'hover:bg-[#E5D4C0] text-[#3D261E]/80' }}" href="{{ route('products') }}">Products</a>
            <a class="rounded-xl px-4 py-3 text-sm {{ Request::routeIs('nutrition') ? 'bg-[#E5D4C0] font-semibold text-[#3D261E]' : 'hover:bg-[#E5D4C0] text-[#3D261E]/80' }}" href="{{ route('nutrition') }}">Nutrition</a>
            <a class="rounded-xl px-4 py-3 text-sm {{ Request::routeIs('recommendations') ? 'bg-[#E5D4C0] font-semibold text-[#3D261E]' : 'hover:bg-[#E5D4C0] text-[#3D261E]/80' }}" href="{{ route('recommendations') }}">Recommendations</a>
            <a class="rounded-xl px-4 py-3 text-sm {{ Request::routeIs('about') ? 'bg-[#E5D4C0] font-semibold text-[#3D261E]' : 'hover:bg-[#E5D4C0] text-[#3D261E]/80' }}" href="{{ route('about') }}">About</a>
            <a class="rounded-xl px-4 py-3 text-sm {{ Request::routeIs('userportal') ? 'bg-[#E5D4C0] font-semibold text-[#3D261E]' : 'hover:bg-[#E5D4C0] text-[#3D261E]/80' }}" href="{{ route('userportal') }}">User Portal</a>
        </div>
    </nav>
</header>

<!-- ================= CART SLIDE-OVER DRAWER ================= -->
<div id="cartDrawer" class="hidden fixed inset-0 z-50 overflow-hidden" aria-modal="true" role="dialog">
    <div class="absolute inset-0 bg-[#29211E]/50 backdrop-blur-xs transition-opacity" onclick="toggleCartDrawer()"></div>
    <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
        <div class="w-screen max-w-md bg-[#FAF7F2] border-l border-[#E8DDCF] shadow-2xl flex flex-col justify-between">
            <div class="p-5 border-b border-[#E8DDCF] flex items-center justify-between bg-white">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">🛍️</span>
                    <div>
                        <h3 class="font-serif text-lg font-medium text-[#3D261E]">Your Fresh Bakery Basket</h3>
                        <p class="text-[11px] text-[#2A1F1B]/60">1 packet = 6 pieces · Min 1 / Max 5 packets per order</p>
                    </div>
                </div>
                <button type="button" onclick="toggleCartDrawer()" class="p-1.5 rounded-lg text-[#2A1F1B]/60 hover:text-[#3D261E] hover:bg-[#FAF7F2] cursor-pointer">✕</button>
            </div>

            <div id="cartItemsList" class="flex-1 overflow-y-auto p-5 space-y-3.5 divide-y divide-[#E8DDCF]/50"></div>

            <div class="p-5 border-t border-[#E8DDCF] bg-white space-y-3">
                <div class="flex items-center justify-between font-mono">
                    <span class="text-xs uppercase text-[#2A1F1B]/60 font-bold">Subtotal:</span>
                    <span id="cartSubtotal" class="font-serif text-xl font-bold text-[#3D261E]">PKR 0</span>
                </div>
                <p class="text-[10.5px] text-[#5E7252] font-semibold flex items-center gap-1">
                    <span>✓</span>
                    <span>Food-grade airtight packet packaging for self-pickup</span>
                </p>
                <button type="button" onclick="checkoutCart()" class="w-full py-3.5 bg-[#3D261E] hover:bg-[#C97D36] text-white font-semibold rounded-2xl text-xs transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                    <span>Proceed to Order Checkout</span>
                    <span>→</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================= SEARCH MODAL ================= -->
<div id="searchModal" class="hidden fixed inset-0 z-50 flex items-start justify-center pt-8 sm:pt-24 px-3 sm:px-4 bg-[#29211E]/60 backdrop-blur-xs transition-opacity duration-200" aria-modal="true" role="dialog">
    <div id="searchModalBox" class="w-full max-w-2xl bg-white/95 backdrop-blur-xl border border-[#E8DDCF] rounded-2xl sm:rounded-3xl overflow-hidden flex flex-col max-h-[85vh] sm:max-h-[80vh] shadow-[0_25px_60px_-15px_rgba(61,38,30,0.18)]">

        <div class="p-3.5 sm:p-5 border-b border-[#E8DDCF] flex items-center gap-2.5 sm:gap-3 bg-white/80">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36] shrink-0 stroke-[2]" aria-hidden="true">
                <path d="m21 21-4.34-4.34"></path>
                <circle cx="11" cy="11" r="8"></circle>
            </svg>
            <input id="modalSearchInput" placeholder="Search NutriBalls, Cocolina Cookies, Banana Flour Cupcakes..." class="w-full bg-transparent text-[#3D261E] text-sm sm:text-base placeholder-[#2A1F1B]/40 focus:outline-none font-normal" type="text" autocomplete="off">
            <button type="button" id="closeSearchModal" class="btn-sweet text-[11px] font-semibold px-2.5 sm:px-3 py-1 rounded-full border border-[#E6D9CC] bg-[#FAF7F2] text-[#3D261E] hover:bg-[#3D261E] hover:text-white transition-all shadow-2xs shrink-0 cursor-pointer">ESC</button>
        </div>

        <div class="px-3.5 sm:px-5 py-2.5 sm:py-3 border-b border-[#E8DDCF]/60 flex items-center gap-2 overflow-x-auto text-xs no-scrollbar bg-[#FAF7F2]/50">
            <span class="text-[#2A1F1B]/50 shrink-0 font-bold text-[11px] uppercase tracking-wider">Quick:</span>
            <button type="button" class="quick-filter-btn btn-sweet px-3 py-1 rounded-full bg-white border border-[#E8DDCF] text-[#3D261E] hover:bg-[#3D261E] hover:text-white transition-all whitespace-nowrap text-xs font-medium shadow-2xs cursor-pointer" data-query="nutriballs">✨ NutriBalls</button>
            <button type="button" class="quick-filter-btn btn-sweet px-3 py-1 rounded-full bg-white border border-[#E8DDCF] text-[#3D261E] hover:bg-[#3D261E] hover:text-white transition-all whitespace-nowrap text-xs font-medium shadow-2xs cursor-pointer" data-query="cookie">🍪 Cocolina Cookies</button>
            <button type="button" class="quick-filter-btn btn-sweet px-3 py-1 rounded-full bg-white border border-[#E8DDCF] text-[#3D261E] hover:bg-[#3D261E] hover:text-white transition-all whitespace-nowrap text-xs font-medium shadow-2xs cursor-pointer" data-query="cupcake">🧁 Banana Flour Cupcakes</button>
            <button type="button" class="quick-filter-btn btn-sweet px-3 py-1 rounded-full bg-white border border-[#E8DDCF] text-[#3D261E] hover:bg-[#3D261E] hover:text-white transition-all whitespace-nowrap text-xs font-medium shadow-2xs cursor-pointer" data-query="banana">🍌 Banana Flour</button>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-[11px] uppercase font-bold text-[#5E7252] bg-[#EEF3EB] px-3 py-0.5 rounded-full border border-[#D4E0CD]">Pilot Formulations</span>
                <a href="{{ route('products') }}" class="btn-sweet text-xs font-semibold text-[#3D261E] hover:text-[#C97D36] flex items-center gap-1.5 transition-colors">
                    <span>View full catalog</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <div class="space-y-2" id="modalItemsList">
                <div class="modal-search-item p-3 flex items-center gap-4 hover:bg-[#FAF7F2] rounded-2xl cursor-pointer transition-all border border-transparent hover:border-[#E8DDCF] group shadow-2xs hover:shadow-xs" onclick="window.location.href='{{ route('nutrition') }}?product=NutriBalls';" data-keywords="nutriballs nutri balls dates almonds walnuts mixed seeds coconut energy bites fibre 1.8g">
                    <img alt="NutriBalls" class="w-14 h-14 object-cover shrink-0 rounded-xl border border-[#E8DDCF] shadow-2xs" src="{{ asset('assets/images/nutribake_nutriballs_1789159111855-CUMMIgFB.jpg') }}">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-serif text-base text-[#3D261E] group-hover:text-[#C97D36] transition-colors truncate font-medium">NutriBalls</h4>
                        <p class="text-xs text-[#2A1F1B]/65 truncate mt-0.5">1 Packet (6 pcs) • <span class="text-[#5E7252] font-semibold">1.6–2 g fibre / 20 g</span></p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#3D261E]/40 group-hover:text-[#C97D36] group-hover:translate-x-1 transition-all shrink-0">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </div>

                <div class="modal-search-item p-3 flex items-center gap-4 hover:bg-[#FAF7F2] rounded-2xl cursor-pointer transition-all border border-transparent hover:border-[#E8DDCF] group shadow-2xs hover:shadow-xs" onclick="window.location.href='{{ route('nutrition') }}?product=Cocolina+Cookies';" data-keywords="cocolina cookies semolina suji desiccated coconut all-purpose flour butter milk cardamom fibre 0.8g">
                    <img alt="Cocolina Cookies" class="w-14 h-14 object-cover shrink-0 rounded-xl border border-[#E8DDCF] shadow-2xs" src="{{ asset('assets/images/nutribake_cookies_1789159094420-DReMtL44.jpg') }}">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-serif text-base text-[#3D261E] group-hover:text-[#C97D36] transition-colors truncate font-medium">Cocolina Cookies</h4>
                        <p class="text-xs text-[#2A1F1B]/65 truncate mt-0.5">1 Packet (6 pcs) • <span class="text-[#5E7252] font-semibold">0.8 g fibre / 15 g</span></p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#3D261E]/40 group-hover:text-[#C97D36] group-hover:translate-x-1 transition-all shrink-0">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </div>

                <div class="modal-search-item p-3 flex items-center gap-4 hover:bg-[#FAF7F2] rounded-2xl cursor-pointer transition-all border border-transparent hover:border-[#E8DDCF] group shadow-2xs hover:shadow-xs" onclick="window.location.href='{{ route('nutrition') }}?product=Banana+Flour+Cupcakes';" data-keywords="banana flour cupcakes butter sugar eggs vanilla milk fibre 0.8g">
                    <img alt="Banana Flour Cupcakes" class="w-14 h-14 object-cover shrink-0 rounded-xl border border-[#E8DDCF] shadow-2xs" src="{{ asset('assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp') }}">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-serif text-base text-[#3D261E] group-hover:text-[#C97D36] transition-colors truncate font-medium">Banana Flour Cupcakes</h4>
                        <p class="text-xs text-[#2A1F1B]/65 truncate mt-0.5">1 Packet (6 pcs) • <span class="text-[#5E7252] font-semibold">0.8 g fibre / 40 g</span></p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#3D261E]/40 group-hover:text-[#C97D36] group-hover:translate-x-1 transition-all shrink-0">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ================= INCLUDED AUTH MODAL ================= -->
@include('partials.auth-modal')

<!-- ================= GLOBAL JAVASCRIPT (NAVBAR, PACKET CART, STOCK GUARD, SAVED TREATS, SEARCH) ================= -->
<script>
    const PIECES_PER_PACKET = 6;
    const MAX_PACKETS_PER_ORDER = 5;

    let globalCart = JSON.parse(localStorage.getItem('nutribake_cart') || '[]');

    function getTotalCartPackets() {
        return globalCart.reduce((acc, item) => acc + (parseInt(item.quantity, 10) || 0), 0);
    }

    function saveCart() {
        localStorage.setItem('nutribake_cart', JSON.stringify(globalCart));
        updateCartUI();
        window.dispatchEvent(new CustomEvent('nutribake:cart-updated', {
            detail: { cart: globalCart }
        }));
    }

    window.toggleCartDrawer = function() {
        const drawer = document.getElementById('cartDrawer');
        if (drawer) {
            drawer.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden', !drawer.classList.contains('hidden'));
            renderCartDrawer();
        }
    };

    window.addToCart = function(product, openDrawer = false, addPackets = 1) {
        const qtyToAdd = Math.max(1, parseInt(addPackets, 10) || 1);
        const existing = globalCart.find(item => item.id == product.id);
        const maxStock = product.stock !== undefined && product.stock !== null
            ? parseInt(product.stock, 10)
            : (existing && existing.stock !== undefined && existing.stock !== null ? parseInt(existing.stock, 10) : null);
        const currentItemQty = existing ? existing.quantity : 0;
        const totalPackets = getTotalCartPackets();

        if (totalPackets + qtyToAdd > MAX_PACKETS_PER_ORDER) {
            const msg = `Maximum ${MAX_PACKETS_PER_ORDER} packets (${MAX_PACKETS_PER_ORDER * PIECES_PER_PACKET} pieces) allowed per order.`;
            if (typeof showToast === 'function') {
                showToast('error', 'Order Limit Reached', msg);
            } else {
                alert(msg);
            }
            return false;
        }

        if (maxStock !== null && currentItemQty + qtyToAdd > maxStock) {
            const msg = maxStock <= 0
                ? `${product.name} is out of stock.`
                : `Only ${maxStock} packet(s) (${maxStock * PIECES_PER_PACKET} pieces) available for ${product.name}.`;
            if (typeof showToast === 'function') {
                showToast('error', 'Stock Limit Reached', msg);
            } else {
                alert(msg);
            }
            return false;
        }

        if (existing) {
            existing.quantity += qtyToAdd;
            if (maxStock !== null) existing.stock = maxStock;
        } else {
            globalCart.push({
                id: product.id,
                name: product.name,
                price: parseFloat(product.price) || 0,
                image: product.image,
                fiber: product.fiber || '0.8',
                stock: maxStock,
                quantity: qtyToAdd
            });
        }
        saveCart();

        if (typeof showToast === 'function') {
            showToast('success', 'Added to Basket', `${qtyToAdd} ${qtyToAdd === 1 ? 'packet' : 'packets'} (${qtyToAdd * PIECES_PER_PACKET} pcs) of ${product.name} added!`);
        }

        if (openDrawer) {
            const drawer = document.getElementById('cartDrawer');
            if (drawer && drawer.classList.contains('hidden')) {
                toggleCartDrawer();
            }
        }

        return true;
    };

    window.updateCartQty = function(productId, delta) {
        const item = globalCart.find(i => i.id == productId);
        if (!item) return;

        const nextQty = item.quantity + delta;
        const totalPackets = getTotalCartPackets();

        if (delta > 0) {
            if (totalPackets + delta > MAX_PACKETS_PER_ORDER) {
                const msg = `Maximum ${MAX_PACKETS_PER_ORDER} packets (${MAX_PACKETS_PER_ORDER * PIECES_PER_PACKET} pieces) allowed per order.`;
                if (typeof showToast === 'function') showToast('error', 'Order Limit', msg);
                else alert(msg);
                return;
            }
            if (item.stock !== null && item.stock !== undefined && nextQty > parseInt(item.stock, 10)) {
                const msg = `Only ${item.stock} packet(s) (${item.stock * PIECES_PER_PACKET} pieces) available for ${item.name}.`;
                if (typeof showToast === 'function') showToast('error', 'Stock Limit', msg);
                else alert(msg);
                return;
            }
        }

        item.quantity = nextQty;
        if (item.quantity <= 0) {
            globalCart = globalCart.filter(i => i.id != productId);
        }
        saveCart();
        renderCartDrawer();
    };

    function renderCartDrawer() {
        const container = document.getElementById('cartItemsList');
        const subtotalEl = document.getElementById('cartSubtotal');
        if (!container) return;

        if (globalCart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-16 space-y-2">
                    <span class="text-4xl block">🧺</span>
                    <p class="font-serif text-base text-[#3D261E]">Your basket is empty</p>
                    <p class="text-xs text-[#2A1F1B]/60 max-w-xs mx-auto">1 packet = 6 pieces. Order between 1 and 5 packets (6–30 pieces) per order.</p>
                </div>
            `;
            if (subtotalEl) subtotalEl.textContent = 'PKR 0';
            return;
        }

        let total = 0;
        let totalPackets = 0;
        container.innerHTML = globalCart.map(item => {
            const lineTotal = item.price * item.quantity;
            const pieces = item.quantity * PIECES_PER_PACKET;
            total += lineTotal;
            totalPackets += item.quantity;
            return `
                <div class="pt-3.5 first:pt-0 flex items-center justify-between gap-3">
                    <img src="${item.image}" alt="${item.name}" class="w-14 h-14 object-cover rounded-xl border border-[#E8DDCF] bg-white shrink-0">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-serif text-sm font-medium text-[#3D261E] truncate">${item.name}</h4>
                        <span class="text-[11px] font-mono text-[#C97D36] font-bold block">PKR ${item.price} / pkt</span>
                        <span class="text-[10px] text-[#5E7252] font-semibold">${item.quantity} ${item.quantity === 1 ? 'pkt' : 'pkts'} (${pieces} pcs)</span>
                    </div>
                    <div class="flex items-center gap-1.5 bg-white border border-[#E8DDCF] rounded-lg p-1">
                        <button type="button" onclick="updateCartQty(${item.id}, -1)" class="w-5 h-5 flex items-center justify-center text-xs font-bold hover:bg-[#FAF0E4] rounded cursor-pointer">-</button>
                        <span class="text-xs font-mono font-bold px-1.5">${item.quantity}</span>
                        <button type="button" onclick="updateCartQty(${item.id}, 1)" class="w-5 h-5 flex items-center justify-center text-xs font-bold hover:bg-[#FAF0E4] rounded cursor-pointer">+</button>
                    </div>
                </div>
            `;
        }).join('') + `
            <div class="pt-3 text-[11px] text-[#2A1F1B]/65 flex items-center justify-between border-t border-[#E8DDCF]/60">
                <span>Total: <strong>${totalPackets} ${totalPackets === 1 ? 'packet' : 'packets'} (${totalPackets * PIECES_PER_PACKET} pcs)</strong></span>
                <span class="text-[#A96345] font-semibold">Max 5 pkts / order</span>
            </div>
        `;

        if (subtotalEl) subtotalEl.textContent = `PKR ${total.toLocaleString()}`;
    }

    function updateCartUI() {
        const totalItems = getTotalCartPackets();
        const navBadge = document.getElementById('navCartBadge');
        const mobileBadge = document.getElementById('mobileCartBadge');

        if (navBadge) {
            navBadge.textContent = totalItems;
            navBadge.style.display = totalItems > 0 ? 'flex' : 'none';
        }
        if (mobileBadge) {
            mobileBadge.textContent = totalItems;
            mobileBadge.style.display = totalItems > 0 ? 'inline-block' : 'none';
        }
    }

    window.checkoutCart = function() {
        const totalPackets = getTotalCartPackets();
        if (!globalCart || globalCart.length === 0 || totalPackets < 1) {
            alert("Your basket is empty. Please add at least 1 packet (6 pieces) to your cart.");
            return;
        }
        if (totalPackets > MAX_PACKETS_PER_ORDER) {
            alert(`Maximum ${MAX_PACKETS_PER_ORDER} packets (${MAX_PACKETS_PER_ORDER * PIECES_PER_PACKET} pieces) allowed per order.`);
            return;
        }

        @auth
        window.location.href = "{{ route('checkout') }}";
        @else
        const drawer = document.getElementById('cartDrawer');
        if (drawer && !drawer.classList.contains('hidden')) {
            drawer.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        if (typeof openAuthModal === 'function') {
            openAuthModal('signin', 'checkout');
        } else {
            window.location.href = "{{ route('checkout') }}";
        }
        @endauth
    };

    document.addEventListener('DOMContentLoaded', function() {
        updateCartUI();

        const savedWrapper = document.getElementById('savedTreatsWrapper');
        const savedTreatsBtn = document.getElementById('savedTreatsButton');
        const savedTreatsDropdown = document.getElementById('savedTreatsDropdown');
        const navSavedBadge = document.getElementById('navSavedBadge');
        const navSavedDropdownCount = document.getElementById('navSavedDropdownCount');
        const navSavedDropdownList = document.getElementById('navSavedDropdownList');

        const isNavAuth = savedWrapper?.dataset.authenticated === 'true';
        const navToggleUrlTemplate = savedWrapper?.dataset.toggleUrlTemplate || '';
        const navCsrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const userMenuBtn = document.getElementById('userMenuButton');
        const userDropdown = document.getElementById('userDropdown');
        const userMenuWrapper = document.getElementById('userMenuWrapper');

        function escapeHtmlSafe(str) {
            const div = document.createElement('div');
            div.textContent = String(str ?? '');
            return div.innerHTML;
        }

        function closeAllDropdowns() {
            if (savedTreatsDropdown && savedTreatsBtn) {
                savedTreatsDropdown.classList.add('hidden');
                savedTreatsBtn.setAttribute('aria-expanded', 'false');
            }
            if (userDropdown && userMenuBtn) {
                userDropdown.classList.add('hidden');
                userMenuBtn.setAttribute('aria-expanded', 'false');
            }
        }

        window.syncSavedTreatsDropdown = function(treats) {
            const list = Array.isArray(treats) ? treats : [];
            const count = list.length;

            if (navSavedBadge) {
                navSavedBadge.textContent = count;
                navSavedBadge.classList.toggle('hidden', count === 0);
            }

            if (navSavedDropdownCount) {
                navSavedDropdownCount.textContent = `${count} ${count === 1 ? 'item' : 'items'}`;
            }

            if (navSavedDropdownList) {
                if (count === 0) {
                    navSavedDropdownList.innerHTML = `
                        <div class="px-4 py-6 text-center space-y-1">
                            <p class="text-xs font-medium text-[#3D261E]">No saved treats yet</p>
                            <p class="text-[11px] text-[#2A1F1B]/60">Tap ♥ on any treat in Products to save it here.</p>
                        </div>
                    `;
                } else {
                    navSavedDropdownList.innerHTML = list.slice(0, 5).map(treat => `
                        <div class="px-4 py-3 hover:bg-[#FAF7F2] flex items-center gap-3 transition-colors group">
                            <a href="${escapeHtmlSafe(treat.nutrition_url || '#')}" class="flex items-center gap-3 flex-1 min-w-0">
                                <img
                                    src="${escapeHtmlSafe(treat.image)}"
                                    alt="${escapeHtmlSafe(treat.name)}"
                                    class="w-11 h-11 object-cover rounded-xl border border-[#E8DDCF] bg-[#FAF7F2] shrink-0"
                                    onerror="this.src='/assets/images/nutribake_cupcakes_1789159074122-BxGXnKml.webp'">
                                <div class="flex-1 min-w-0">
                                    <p class="font-serif text-xs font-medium text-[#3D261E] group-hover:text-[#C97D36] truncate transition-colors">${escapeHtmlSafe(treat.name)}</p>
                                    <div class="flex items-center gap-2 mt-0.5 text-[10.5px]">
                                        <span class="text-[#5E7252] font-semibold">${escapeHtmlSafe(treat.dietary_fiber)}g fibre</span>
                                        <span class="text-[#2A1F1B]/30">•</span>
                                        <span class="font-mono font-bold text-[#C97D36]">PKR ${Math.round(Number(treat.price) || 0).toLocaleString()} / pkt</span>
                                    </div>
                                </div>
                            </a>
                            <button
                                type="button"
                                data-unsave-id="${escapeHtmlSafe(treat.id)}"
                                class="nav-unsave-btn p-1.5 rounded-lg text-[#C86B52] hover:bg-rose-50 hover:text-rose-700 transition-colors cursor-pointer"
                                title="Remove from saved"
                                aria-label="Remove ${escapeHtmlSafe(treat.name)}">✕</button>
                        </div>
                    `).join('');
                }
            }
        };

        navSavedDropdownList?.addEventListener('click', async function(e) {
            const btn = e.target.closest('.nav-unsave-btn');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();

            const productId = btn.getAttribute('data-unsave-id');
            if (!productId) return;

            if (isNavAuth && navToggleUrlTemplate) {
                try {
                    const url = navToggleUrlTemplate.replace('__ID__', encodeURIComponent(productId));
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': navCsrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if (res.ok && data.success) {
                        window.syncSavedTreatsDropdown(data.saved_treats || []);
                        window.dispatchEvent(new CustomEvent('nutribake:saved-updated', {
                            detail: { savedIds: data.saved_ids || [] }
                        }));
                    }
                } catch (err) {}
            } else {
                let guestSaved = [];
                try {
                    guestSaved = JSON.parse(localStorage.getItem('nutribake_guest_saved_treats') || '[]');
                } catch (err) {
                    guestSaved = [];
                }
                guestSaved = guestSaved.filter(item => String(item.id) !== String(productId));
                localStorage.setItem('nutribake_guest_saved_treats', JSON.stringify(guestSaved));
                window.syncSavedTreatsDropdown(guestSaved);
                window.dispatchEvent(new CustomEvent('nutribake:saved-updated', {
                    detail: { savedIds: guestSaved.map(i => i.id) }
                }));
            }
        });

        if (!isNavAuth) {
            try {
                const guestSaved = JSON.parse(localStorage.getItem('nutribake_guest_saved_treats') || '[]');
                window.syncSavedTreatsDropdown(guestSaved);
            } catch (e) {}
        }

        if (savedTreatsBtn && savedTreatsDropdown) {
            savedTreatsBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isHidden = savedTreatsDropdown.classList.contains('hidden');
                closeAllDropdowns();
                savedTreatsDropdown.classList.toggle('hidden', !isHidden);
                savedTreatsBtn.setAttribute('aria-expanded', String(isHidden));
            });
        }

        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isHidden = userDropdown.classList.contains('hidden');
                closeAllDropdowns();
                userDropdown.classList.toggle('hidden', !isHidden);
                userMenuBtn.setAttribute('aria-expanded', String(isHidden));
            });
        }

        document.addEventListener('click', function(e) {
            const clickedInsideSaved = savedWrapper && savedWrapper.contains(e.target);
            const clickedInsideUser = userMenuWrapper && userMenuWrapper.contains(e.target);
            if (!clickedInsideSaved && !clickedInsideUser) {
                closeAllDropdowns();
            }
        });

        const menuToggle = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        if (menuToggle && mobileMenu) {
            menuToggle.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        }

        const openModalBtn = document.getElementById('openSearchModal');
        const openModalBtnMobile = document.getElementById('openSearchModalMobile');
        const closeModalBtn = document.getElementById('closeSearchModal');
        const searchModal = document.getElementById('searchModal');
        const searchModalBox = document.getElementById('searchModalBox');
        const modalSearchInput = document.getElementById('modalSearchInput');
        const modalItems = document.querySelectorAll('.modal-search-item');
        const quickBtns = document.querySelectorAll('.quick-filter-btn');

        function openSearch() {
            closeAllDropdowns();
            if (searchModal) {
                searchModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                setTimeout(() => modalSearchInput?.focus(), 50);
            }
        }

        function closeSearch() {
            if (searchModal) {
                searchModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                if (modalSearchInput) modalSearchInput.value = '';
                filterModalItems('');
            }
        }

        openModalBtn?.addEventListener('click', openSearch);
        openModalBtnMobile?.addEventListener('click', openSearch);
        closeModalBtn?.addEventListener('click', closeSearch);

        searchModal?.addEventListener('click', function(e) {
            if (searchModalBox && !searchModalBox.contains(e.target)) {
                closeSearch();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAllDropdowns();
                if (!searchModal?.classList.contains('hidden')) {
                    closeSearch();
                }
            }
        });

        function filterModalItems(query) {
            const term = query.trim().toLowerCase();
            modalItems.forEach(item => {
                const keywords = (item.dataset.keywords || '').toLowerCase();
                if (!term || keywords.includes(term)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        modalSearchInput?.addEventListener('input', function() {
            filterModalItems(this.value);
        });

        quickBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const query = this.dataset.query || '';
                if (modalSearchInput) {
                    modalSearchInput.value = query;
                    modalSearchInput.focus();
                }
                filterModalItems(query);
            });
        });
    });
</script>