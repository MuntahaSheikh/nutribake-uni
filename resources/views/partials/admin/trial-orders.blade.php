@php
$adminOrders = $orders ?? \App\Models\Order::latest()->get();

$prepStatuses = ['Pending', 'Pending Formulation', 'Lab Blended', 'Sensory Checked', 'Processing'];
$transitStatuses = ['Dispatched', 'Ready for Pickup', 'Shipped'];
$doneStatuses = ['Delivered', 'Completed', 'Picked Up'];

$totalOrdersCount = $adminOrders->count();
$inPrepCount = $adminOrders->filter(fn($o) => in_array($o->status ?? 'Pending Formulation', $prepStatuses))->count();
$inTransitCount = $adminOrders->filter(fn($o) => in_array($o->status ?? '', $transitStatuses))->count();
$deliveredCount = $adminOrders->filter(fn($o) => in_array($o->status ?? '', $doneStatuses))->count();
$totalOrdersRevenue = $adminOrders->sum('total_amount');
@endphp

<!-- Admin Orders Fulfillment Panel -->
<div
    id="admin-section-orders"
    class="admin-panel space-y-6 hidden animate-in fade-in duration-150"
    data-csrf-token="{{ csrf_token() }}"
    data-status-url-template="{{ route('admin.orders.status', ['id' => '__ID__']) }}"
    data-notes-url-template="{{ route('admin.orders.notes', ['id' => '__ID__']) }}">

    <!-- 1. Clean Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E8DDCF] pb-5">
        <div>
            <span class="text-xs font-semibold text-[#5E7252] block">Order Fulfillment</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-normal text-[#3D261E] tracking-tight mt-0.5">
                Orders &amp; Delivery Queue
            </h2>
        </div>

        <div class="flex items-center gap-2.5 self-start sm:self-auto">
            <span class="text-xs font-semibold text-[#3D261E] bg-[#FAF0E4] px-3.5 py-2 rounded-full border border-[#E8DDCF]">
                Revenue: PKR {{ number_format($totalOrdersRevenue, 0) }}
            </span>
            <button type="button" onclick="printTrialManifest()" class="px-4 py-2 bg-[#3D261E] hover:bg-[#C97D36] text-[#FAF7F2] rounded-full text-xs font-semibold inline-flex items-center gap-1.5 transition-all shadow-xs cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <rect width="12" height="8" x="6" y="14" />
                </svg>
                <span>Print Manifest</span>
            </button>
        </div>
    </div>

    <!-- 2. Clickable 4-Stage Summary Cards (Click any card to filter) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: All -->
        <button type="button" data-status-group="all" class="order-kpi-card text-left p-5 bg-white border-2 border-[#3D261E] rounded-2xl shadow-xs space-y-2 transition-all cursor-pointer">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#3D261E]">All Orders</span>
                <span class="w-8 h-8 rounded-xl bg-[#FAF0E4] text-[#3D261E] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                        <path d="M3 6h18" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                </span>
            </div>
            <div class="flex items-baseline justify-between">
                <span id="kpiOrdersTotal" class="font-serif text-3xl font-medium text-[#3D261E]">{{ $totalOrdersCount }}</span>
                <span class="text-[11px] text-[#2A1F1B]/55 font-medium">View all</span>
            </div>
        </button>

        <!-- Card 2: In Preparation -->
        <button type="button" data-status-group="prep" class="order-kpi-card text-left p-5 bg-white border border-[#E8DDCF] hover:border-amber-400 rounded-2xl shadow-xs space-y-2 transition-all cursor-pointer">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-amber-800">In Preparation</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </span>
            </div>
            <div class="flex items-baseline justify-between">
                <span id="kpiOrdersPrep" class="font-serif text-3xl font-medium text-[#3D261E]">{{ $inPrepCount }}</span>
                <span class="text-[11px] text-amber-700 font-medium">Preparing</span>
            </div>
        </button>

        <!-- Card 3: Dispatched / Ready -->
        <button type="button" data-status-group="transit" class="order-kpi-card text-left p-5 bg-white border border-[#E8DDCF] hover:border-[#C97D36] rounded-2xl shadow-xs space-y-2 transition-all cursor-pointer">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#C97D36]">Dispatched / Ready</span>
                <span class="w-8 h-8 rounded-xl bg-[#FDF1EB] text-[#C97D36] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 18H3c-.6 0-1-.4-1-1V7c0-.6.4-1 1-1h10c.6 0 1 .4 1 1v11" />
                        <path d="M14 9h4l4 4v4c0 .6-.4 1-1 1h-2" />
                        <circle cx="7" cy="18" r="2" />
                        <circle cx="17" cy="18" r="2" />
                    </svg>
                </span>
            </div>
            <div class="flex items-baseline justify-between">
                <span id="kpiOrdersTransit" class="font-serif text-3xl font-medium text-[#C97D36]">{{ $inTransitCount }}</span>
                <span class="text-[11px] text-[#A96345] font-medium">Ready / Transit</span>
            </div>
        </button>

        <!-- Card 4: Delivered -->
        <button type="button" data-status-group="done" class="order-kpi-card text-left p-5 bg-white border border-[#E8DDCF] hover:border-[#5E7252] rounded-2xl shadow-xs space-y-2 transition-all cursor-pointer">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#5E7252]">Delivered</span>
                <span class="w-8 h-8 rounded-xl bg-[#EEF3EB] text-[#5E7252] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </span>
            </div>
            <div class="flex items-baseline justify-between">
                <span id="kpiOrdersDelivered" class="font-serif text-3xl font-medium text-[#5E7252]">{{ $deliveredCount }}</span>
                <span class="text-[11px] text-[#5E7252] font-medium">Completed</span>
            </div>
        </button>
    </div>

    <!-- 3. Search & Quick Filter Bar -->
    <div class="flex flex-col lg:flex-row gap-3 justify-between items-stretch lg:items-center">
        <div class="relative flex-1 max-w-md">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#3D261E]/40">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.34-4.34" />
            </svg>
            <input id="ordersSearchInput" placeholder="Search order #, customer name, email or treat..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-[#E8DDCF] rounded-full text-xs text-[#2A1F1B] placeholder-[#2A1F1B]/45 focus:outline-none focus:border-[#C97D36]" type="text">
        </div>

        <div class="flex items-center gap-1 p-1 bg-white rounded-full border border-[#E8DDCF] overflow-x-auto text-xs font-semibold no-scrollbar">
            <button type="button" class="order-status-filter px-4 py-1.5 rounded-full whitespace-nowrap transition-all bg-[#3D261E] text-white cursor-pointer" data-status-group="all">
                All (<span id="filterCountAll">{{ $totalOrdersCount }}</span>)
            </button>
            <button type="button" class="order-status-filter px-4 py-1.5 rounded-full whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer" data-status-group="prep">
                In Preparation (<span id="filterCountPrep">{{ $inPrepCount }}</span>)
            </button>
            <button type="button" class="order-status-filter px-4 py-1.5 rounded-full whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer" data-status-group="transit">
                Dispatched / Ready (<span id="filterCountTransit">{{ $inTransitCount }}</span>)
            </button>
            <button type="button" class="order-status-filter px-4 py-1.5 rounded-full whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer" data-status-group="done">
                Delivered (<span id="filterCountDone">{{ $deliveredCount }}</span>)
            </button>
        </div>
    </div>

    <!-- 4. Clean Order Cards -->
    <div class="space-y-4" id="ordersListContainer">
        @forelse($adminOrders as $order)
        @php
            $orderNumber = $order->order_number ?: ('NB-' . $order->id);
            $recipientName = $order->recipient_name ?? $order->customer_name ?? $order->name ?? 'NutriBake Customer';
            $recipientEmail = $order->recipient_email ?? $order->email ?? 'N/A';
            $recipientPhone = $order->recipient_phone ?? $order->phone ?? 'Not provided';
            $pickupLocation = $order->pickup_location ?? $order->shipping_address ?? 'University of Sindh, Jamshoro';
            $pickupSlot = $order->pickup_slot ?? null;
            $paymentMethod = strtoupper($order->payment_method ?? 'COD');
            $orderStatus = $order->status ?? 'Lab Blended';

            $initials = collect(explode(' ', trim($recipientName)))
                ->filter()
                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                ->take(2)
                ->implode('') ?: 'NB';

            $orderItems = is_array($order->items)
                ? $order->items
                : (json_decode($order->items ?? '[]', true) ?: []);

            $totalUnits = collect($orderItems)->sum(fn($item) => (int) ($item['quantity'] ?? 1));
            $itemNamesString = collect($orderItems)->pluck('name')->filter()->implode(' ');

            $statusGroup = in_array($orderStatus, $doneStatuses)
                ? 'done'
                : (in_array($orderStatus, $transitStatuses) ? 'transit' : 'prep');

            $cardBorderAccent = $statusGroup === 'done'
                ? 'border-l-[#5E7252]'
                : ($statusGroup === 'transit' ? 'border-l-[#C97D36]' : 'border-l-amber-500');

            $selectClass = $statusGroup === 'done'
                ? 'bg-[#EEF3EB] border-[#C9D9C0] text-[#4E6342]'
                : ($statusGroup === 'transit'
                    ? 'bg-[#FDF1EB] border-[#F2D3C5] text-[#A96345]'
                    : 'bg-amber-50 border-amber-200 text-amber-800');

            $dotClass = $statusGroup === 'done'
                ? 'bg-[#5E7252]'
                : ($statusGroup === 'transit'
                    ? 'bg-[#C97D36]'
                    : 'bg-amber-500 animate-pulse');

            $orderNotes = $order->notes ?? $order->dispatch_notes ?? 'No dispatch notes added yet.';
            $workflowOptions = [
                'Pending Formulation',
                'Lab Blended',
                'Sensory Checked',
                'Ready for Pickup',
                'Dispatched',
                'Delivered',
                'Completed',
                'Cancelled',
            ];
            if (!in_array($orderStatus, $workflowOptions)) {
                array_unshift($workflowOptions, $orderStatus);
            }
        @endphp

        <div class="order-card-item bg-white border border-[#DFD0BC] border-l-4 {{ $cardBorderAccent }} rounded-3xl shadow-xs hover:shadow-md transition-all duration-200 overflow-hidden"
            data-order-id="{{ $order->id }}"
            data-order-number="{{ $orderNumber }}"
            data-search="{{ strtolower($orderNumber . ' ' . $recipientName . ' ' . $recipientEmail . ' ' . $pickupLocation . ' ' . $itemNamesString . ' ' . $orderStatus) }}"
            data-status="{{ $orderStatus }}"
            data-status-group="{{ $statusGroup }}"
            id="order-card-{{ $order->id }}">

            <!-- Card Header -->
            <div class="px-5 sm:px-6 py-4 bg-[#FAF7F2]/70 border-b border-[#E8DDCF] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-sm font-bold text-[#3D261E] bg-white px-3 py-1 rounded-xl border border-[#DFD0BC]">
                        {{ $orderNumber }}
                    </span>
                    <button type="button" onclick="copyWaybillText('{{ addslashes($orderNumber) }}')" class="text-[#2A1F1B]/45 hover:text-[#C97D36] transition-colors cursor-pointer" title="Copy Order ID">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                        </svg>
                    </button>
                    <span class="text-xs text-[#2A1F1B]/60">
                        {{ $order->created_at ? $order->created_at->format('d M Y · h:i A') : '' }}
                        @if($pickupSlot) · {{ $pickupSlot }} @endif
                    </span>
                </div>

                <!-- 1-Click Quick Action + Status Dropdown -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <!-- 1-Click Next Step Button -->
                    <button
                        type="button"
                        data-order-id="{{ $order->id }}"
                        data-next-status="{{ $statusGroup === 'prep' ? 'Ready for Pickup' : ($statusGroup === 'transit' ? 'Delivered' : '') }}"
                        class="quick-advance-btn px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all cursor-pointer shadow-2xs {{ $statusGroup === 'done' ? 'hidden' : ($statusGroup === 'prep' ? 'bg-[#C97D36] hover:bg-[#3D261E] text-white' : 'bg-[#5E7252] hover:bg-[#3D261E] text-white') }}">
                        {{ $statusGroup === 'prep' ? 'Mark Ready / Dispatch →' : ($statusGroup === 'transit' ? 'Mark Delivered ✓' : '') }}
                    </button>

                    <!-- Full Status Dropdown -->
                    <div class="relative inline-flex items-center">
                        <select
                            data-order-id="{{ $order->id }}"
                            class="order-status-select appearance-none pl-7 pr-8 py-1.5 border text-xs font-semibold rounded-full focus:outline-none cursor-pointer transition-all {{ $selectClass }}">
                            @foreach($workflowOptions as $opt)
                            <option value="{{ $opt }}" {{ $orderStatus === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                        <span class="status-indicator-dot absolute left-2.5 w-2 h-2 rounded-full pointer-events-none {{ $dotClass }}"></span>
                        <span class="absolute right-3 pointer-events-none text-current opacity-60 text-[10px]">▼</span>
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <!-- Customer & Pickup (5 cols) -->
                <div class="lg:col-span-5 flex flex-col justify-between space-y-3 lg:pr-5 lg:border-r border-[#E8DDCF]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl shrink-0 bg-[#FAF0E4] border border-[#EAD2B9] text-[#C97D36] font-serif font-semibold text-sm flex items-center justify-center">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-serif text-base font-medium text-[#3D261E] leading-tight truncate">{{ $recipientName }}</h4>
                            <p class="text-xs text-[#2A1F1B]/60 truncate">{{ $recipientEmail }} · {{ $recipientPhone }}</p>
                        </div>
                    </div>

                    <div class="p-3 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl flex items-start gap-2 text-xs text-[#2A1F1B]/80">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C97D36] shrink-0 mt-0.5">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <span class="leading-relaxed">{{ $pickupLocation }}</span>
                    </div>
                </div>

                <!-- Ordered Treats & Total (7 cols) -->
                <div class="lg:col-span-7 flex flex-col justify-between space-y-3">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-[11px] font-semibold text-[#2A1F1B]/55">
                            <span>Items ({{ max(1, $totalUnits) }})</span>
                            <span>Payment: {{ $paymentMethod }}</span>
                        </div>

                        <div class="space-y-1.5">
                            @forelse($orderItems as $item)
                            <div class="flex items-center justify-between px-3.5 py-2 bg-[#FAF7F2] rounded-xl border border-[#E8DDCF]/80 text-xs">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="font-bold px-2 py-0.5 bg-white border border-[#E8DDCF] rounded-lg text-[#3D261E] shrink-0">
                                        {{ $item['quantity'] ?? 1 }}x
                                    </span>
                                    <span class="font-medium text-[#3D261E] truncate">{{ $item['name'] ?? 'Bakery Treat' }}</span>
                                </div>
                                <span class="font-semibold text-[#C97D36] shrink-0">
                                    PKR {{ number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 1)), 0) }}
                                </span>
                            </div>
                            @empty
                            <div class="px-3.5 py-2 bg-[#FAF7F2] rounded-xl border border-[#E8DDCF]/80 text-xs text-[#2A1F1B]/65">
                                Custom bakery batch
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-2 border-t border-[#F2E9DE] flex items-center justify-between text-xs">
                        <span class="text-[#2A1F1B]/55 font-medium">Order Total</span>
                        <span class="font-serif text-lg font-semibold text-[#3D261E]">
                            PKR {{ number_format((float) ($order->total_amount ?? 0), 0) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Footer Note Row -->
            <div class="px-5 sm:px-6 py-3 bg-[#FAF7F2]/80 border-t border-[#E8DDCF] flex items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-[11px] font-semibold text-[#A96345] shrink-0">Note:</span>
                    <span id="notes-{{ $order->id }}" class="text-xs text-[#2A1F1B]/75 truncate">{{ $orderNotes }}</span>
                </div>
                <button type="button" data-note-order-id="{{ $order->id }}" class="edit-order-note-btn text-xs font-semibold text-[#C97D36] hover:text-[#3D261E] shrink-0 cursor-pointer">
                    Edit Note
                </button>
            </div>
        </div>
        @empty
        <div class="text-center py-16 px-6 bg-white rounded-3xl border border-[#E8DDCF] shadow-xs space-y-2">
            <h4 class="font-serif text-xl text-[#3D261E]">No Orders Yet</h4>
            <p class="text-xs text-[#2A1F1B]/65">Customer orders placed from checkout will appear here automatically.</p>
        </div>
        @endforelse
    </div>

    <!-- Empty Filter State -->
    <div id="ordersFilterEmptyState" class="hidden text-center py-12 px-6 bg-white rounded-3xl border border-[#E8DDCF] space-y-1">
        <h4 class="font-serif text-lg text-[#3D261E]">No Matching Orders</h4>
        <p class="text-xs text-[#2A1F1B]/60">No orders found in this status or search filter.</p>
    </div>
</div>

<!-- ================= PURE JS FOR ADMIN ORDERS ================= -->
<script>
    (function() {
        function initAdminOrdersPanel() {
            const ordersSection = document.getElementById('admin-section-orders');
            if (!ordersSection || ordersSection.dataset.initialized === 'true') return;
            ordersSection.dataset.initialized = 'true';

            const statusUrlTemplate = ordersSection.dataset.statusUrlTemplate || '';
            const notesUrlTemplate = ordersSection.dataset.notesUrlTemplate || '';
            const csrfToken =
                ordersSection.dataset.csrfToken ||
                document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                '';

            const searchInput = document.getElementById('ordersSearchInput');
            const filterBtns = document.querySelectorAll('.order-status-filter');
            const kpiCards = document.querySelectorAll('.order-kpi-card');
            const filterEmptyState = document.getElementById('ordersFilterEmptyState');
            let currentGroupFilter = 'all';

            const transitStatuses = ['Dispatched', 'Ready for Pickup', 'Shipped'];
            const doneStatuses = ['Delivered', 'Completed', 'Picked Up'];

            function getStatusGroup(status) {
                if (doneStatuses.includes(status)) return 'done';
                if (transitStatuses.includes(status)) return 'transit';
                return 'prep';
            }

            function notify(type, title, message) {
                if (typeof showToast === 'function') {
                    showToast(type, title, message);
                } else if (type === 'error') {
                    alert(`${title}: ${message}`);
                }
            }

            function recalculateOrderCounters() {
                const cards = [...document.querySelectorAll('.order-card-item')];
                const total = cards.length;
                const prep = cards.filter(c => c.dataset.statusGroup === 'prep').length;
                const transit = cards.filter(c => c.dataset.statusGroup === 'transit').length;
                const done = cards.filter(c => c.dataset.statusGroup === 'done').length;

                const setText = (id, val) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = val;
                };

                setText('sidebarOrdersBadge', total);
                setText('kpiOrdersTotal', total);
                setText('kpiOrdersPrep', prep);
                setText('kpiOrdersTransit', transit);
                setText('kpiOrdersDelivered', done);
                setText('filterCountAll', total);
                setText('filterCountPrep', prep);
                setText('filterCountTransit', transit);
                setText('filterCountDone', done);
            }

            function setFilterGroup(group) {
                currentGroupFilter = group || 'all';

                filterBtns.forEach(btn => {
                    const active = btn.getAttribute('data-status-group') === currentGroupFilter;
                    btn.className = active
                        ? 'order-status-filter px-4 py-1.5 rounded-full whitespace-nowrap transition-all bg-[#3D261E] text-white cursor-pointer'
                        : 'order-status-filter px-4 py-1.5 rounded-full whitespace-nowrap transition-all text-[#2A1F1B]/70 hover:text-[#3D261E] hover:bg-[#FAF0E4]/60 cursor-pointer';
                });

                kpiCards.forEach(card => {
                    const active = card.getAttribute('data-status-group') === currentGroupFilter;
                    card.classList.toggle('border-2', active);
                    card.classList.toggle('border-[#3D261E]', active);
                    card.classList.toggle('border', !active);
                    card.classList.toggle('border-[#E8DDCF]', !active);
                });

                applyOrdersFilter();
            }

            function applyOrdersFilter() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                const cards = [...document.querySelectorAll('.order-card-item')];
                let visibleCount = 0;

                cards.forEach(card => {
                    const searchData = (card.getAttribute('data-search') || '').toLowerCase();
                    const group = card.getAttribute('data-status-group') || 'prep';

                    const matchesQuery = !query || searchData.includes(query);
                    const matchesGroup = currentGroupFilter === 'all' || group === currentGroupFilter;
                    const show = matchesQuery && matchesGroup;

                    card.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                if (filterEmptyState) {
                    filterEmptyState.classList.toggle('hidden', !(cards.length > 0 && visibleCount === 0));
                }
            }

            searchInput?.addEventListener('input', applyOrdersFilter);

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => setFilterGroup(btn.getAttribute('data-status-group')));
            });

            kpiCards.forEach(card => {
                card.addEventListener('click', () => setFilterGroup(card.getAttribute('data-status-group')));
            });

            function applyCardStatusStyles(card, newStatus) {
                const group = getStatusGroup(newStatus);
                card.setAttribute('data-status', newStatus);
                card.setAttribute('data-status-group', group);

                const select = card.querySelector('.order-status-select');
                const dot = card.querySelector('.status-indicator-dot');
                const quickBtn = card.querySelector('.quick-advance-btn');

                if (select) select.value = newStatus;

                card.classList.remove('border-l-[#5E7252]', 'border-l-[#C97D36]', 'border-l-amber-500');

                if (group === 'done') {
                    card.classList.add('border-l-[#5E7252]');
                    if (select) select.className = 'order-status-select appearance-none pl-7 pr-8 py-1.5 border text-xs font-semibold rounded-full focus:outline-none cursor-pointer transition-all bg-[#EEF3EB] border-[#C9D9C0] text-[#4E6342]';
                    if (dot) dot.className = 'status-indicator-dot absolute left-2.5 w-2 h-2 rounded-full pointer-events-none bg-[#5E7252]';
                    if (quickBtn) quickBtn.classList.add('hidden');
                } else if (group === 'transit') {
                    card.classList.add('border-l-[#C97D36]');
                    if (select) select.className = 'order-status-select appearance-none pl-7 pr-8 py-1.5 border text-xs font-semibold rounded-full focus:outline-none cursor-pointer transition-all bg-[#FDF1EB] border-[#F2D3C5] text-[#A96345]';
                    if (dot) dot.className = 'status-indicator-dot absolute left-2.5 w-2 h-2 rounded-full pointer-events-none bg-[#C97D36]';
                    if (quickBtn) {
                        quickBtn.className = 'quick-advance-btn px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all cursor-pointer shadow-2xs bg-[#5E7252] hover:bg-[#3D261E] text-white';
                        quickBtn.dataset.nextStatus = 'Delivered';
                        quickBtn.textContent = 'Mark Delivered ✓';
                    }
                } else {
                    card.classList.add('border-l-amber-500');
                    if (select) select.className = 'order-status-select appearance-none pl-7 pr-8 py-1.5 border text-xs font-semibold rounded-full focus:outline-none cursor-pointer transition-all bg-amber-50 border-amber-200 text-amber-800';
                    if (dot) dot.className = 'status-indicator-dot absolute left-2.5 w-2 h-2 rounded-full pointer-events-none bg-amber-500 animate-pulse';
                    if (quickBtn) {
                        quickBtn.className = 'quick-advance-btn px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all cursor-pointer shadow-2xs bg-[#C97D36] hover:bg-[#3D261E] text-white';
                        quickBtn.dataset.nextStatus = 'Ready for Pickup';
                        quickBtn.textContent = 'Mark Ready / Dispatch →';
                    }
                }
            }

            async function saveOrderStatus(card, orderId, newStatus) {
                const prevStatus = card?.dataset.status || 'Lab Blended';
                const select = card?.querySelector('.order-status-select');
                const quickBtn = card?.querySelector('.quick-advance-btn');

                applyCardStatusStyles(card, newStatus);
                recalculateOrderCounters();
                applyOrdersFilter();

                if (!statusUrlTemplate) return;

                if (select) select.disabled = true;
                if (quickBtn) quickBtn.disabled = true;

                try {
                    const url = statusUrlTemplate.replace('__ID__', encodeURIComponent(orderId));
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            _method: 'PATCH',
                            status: newStatus
                        })
                    });

                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.success) {
                        throw new Error(data.message || `HTTP ${res.status}`);
                    }

                    notify('success', 'Order Updated', data.message);
                } catch (err) {
                    console.error('Order status update failed:', err);
                    applyCardStatusStyles(card, prevStatus);
                    recalculateOrderCounters();
                    applyOrdersFilter();
                    notify('error', 'Update Failed', err.message || 'Could not update order status.');
                } finally {
                    if (select) select.disabled = false;
                    if (quickBtn) quickBtn.disabled = false;
                }
            }

            // Status Dropdown Change
            ordersSection.addEventListener('change', function(e) {
                const select = e.target.closest('.order-status-select');
                if (!select) return;
                const card = select.closest('.order-card-item');
                saveOrderStatus(card, select.dataset.orderId, select.value);
            });

            // 1-Click Quick Advance + Edit Note
            ordersSection.addEventListener('click', async function(e) {
                const quickBtn = e.target.closest('.quick-advance-btn');
                if (quickBtn) {
                    const nextStatus = quickBtn.dataset.nextStatus;
                    const card = quickBtn.closest('.order-card-item');
                    if (nextStatus && card) {
                        saveOrderStatus(card, quickBtn.dataset.orderId, nextStatus);
                    }
                    return;
                }

                const noteBtn = e.target.closest('.edit-order-note-btn');
                if (!noteBtn) return;

                const orderId = noteBtn.dataset.noteOrderId;
                const notesElem = document.getElementById(`notes-${orderId}`);
                const prevText = notesElem ? notesElem.textContent.trim() : '';
                const updated = prompt('Edit dispatch note:', prevText);

                if (updated === null || updated.trim() === '') return;

                const cleanNote = updated.trim();
                if (notesElem) notesElem.textContent = cleanNote;

                if (notesUrlTemplate) {
                    try {
                        const url = notesUrlTemplate.replace('__ID__', encodeURIComponent(orderId));
                        const res = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                _method: 'PATCH',
                                notes: cleanNote
                            })
                        });
                        const data = await res.json().catch(() => ({}));
                        if (!res.ok || !data.success) {
                            throw new Error(data.message || `HTTP ${res.status}`);
                        }
                        notify('success', 'Note Saved', data.message);
                    } catch (err) {
                        if (notesElem) notesElem.textContent = prevText;
                        notify('error', 'Update Failed', err.message || 'Could not save note.');
                    }
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAdminOrdersPanel);
        } else {
            initAdminOrdersPanel();
        }
    })();

    function copyWaybillText(waybillText) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(waybillText);
        }
        if (typeof showToast === 'function') {
            showToast('success', 'Copied!', `Order ID ${waybillText} copied to clipboard.`);
        }
    }

    function printTrialManifest() {
        window.print();
    }
</script>