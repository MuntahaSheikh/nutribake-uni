@extends('layouts.app')

@section('title', 'Pickup Checkout & Fulfillment | NutriBake')
@section('meta_description', 'Secure pickup order checkout for NutriBake functional prebiotic bakery treats.')

@push('styles')
<style>
    @keyframes nbSpinSlow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes nbSpinReverse {
        from { transform: rotate(360deg); }
        to { transform: rotate(0deg); }
    }

    @keyframes nbShimmerSlide {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(220%); }
    }

    @keyframes nbPulseGlow {
        0%, 100% { transform: scale(1); opacity: 0.95; }
        50% { transform: scale(1.05); opacity: 1; }
    }

    .nb-spin-slow {
        animation: nbSpinSlow 2.6s linear infinite;
    }

    .nb-spin-reverse {
        animation: nbSpinReverse 3.8s linear infinite;
    }

    .nb-shimmer-bar {
        animation: nbShimmerSlide 1.5s ease-in-out infinite;
    }

    .nb-pulse-glow {
        animation: nbPulseGlow 2s ease-in-out infinite;
    }
</style>
@endpush

@section('content')
<div class="py-9 sm:py-16 px-4 sm:px-8 lg:px-12 max-w-7xl mx-auto space-y-8 sm:space-y-12">

    <!-- 1. Header -->
    <div class="max-w-2xl space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#EEF3EB] border border-[#D4E0CD] text-[#5E7252] rounded-full text-xs font-semibold">
            <span>Self-Pickup Laboratory Fulfillment</span>
        </div>
        <h1 class="font-serif text-3xl sm:text-5xl font-normal text-[#3D261E] tracking-tight leading-tight">
            Pickup <span class="italic text-[#C97D36]">Checkout</span>.
        </h1>
        <p class="text-sm text-[#2A1F1B]/75 leading-relaxed">
            Review your fresh prebiotic bakes, choose your campus pickup hub and time slot, and reserve your laboratory batch.
        </p>
    </div>

    <!-- Empty Cart Fallback State (Hidden if Cart has items) -->
    <div id="checkoutEmptyState" class="hidden text-center py-20 bg-white rounded-3xl border border-[#E8DDCF] shadow-sm space-y-4 max-w-lg mx-auto">
        <span class="text-4xl block">🧺</span>
        <h3 class="font-serif text-2xl text-[#3D261E]">Your Shopping Basket is Empty</h3>
        <p class="text-xs text-[#2A1F1B]/70 max-w-sm mx-auto">Please select your favorite functional treats from our catalog before proceeding to checkout.</p>
        <div class="pt-2">
            <a href="{{ route('products') }}" class="px-6 py-3 bg-[#3D261E] hover:bg-[#C97D36] text-white text-xs font-semibold rounded-full shadow-sm transition-all inline-block">
                Explore Bakery Collection →
            </a>
        </div>
    </div>

    <!-- 2. Main 2-Column Checkout Layout -->
    <div id="checkoutMainContainer" class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 items-start">

        <!-- ================= LEFT COLUMN: CHECKOUT FORM ================= -->
        <div class="lg:col-span-7 space-y-6">
            <form id="checkoutOrderForm" class="space-y-6" novalidate>
                @csrf

                <!-- Section 1: Contact Details -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E8DDCF] shadow-sm space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-[#E8DDCF]">
                        <span class="w-6 h-6 rounded-full bg-[#FAF0E4] text-[#C97D36] font-mono text-xs font-bold flex items-center justify-center">1</span>
                        <h3 class="font-serif text-lg font-medium text-[#3D261E]">Recipient &amp; Contact Details</h3>
                    </div>

                    <div class="space-y-4 text-xs font-mono">
                        <div>
                            <label for="recipient_name" class="block uppercase font-bold text-[#3D261E] mb-1">Full Name *</label>
                            <input id="recipient_name" type="text" name="recipient_name" autocomplete="name" maxlength="100" value="{{ Auth::user()->name }}" placeholder="e.g. Dr. Ayesha Noor" class="checkout-input w-full p-3 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl text-xs font-sans text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                            <p data-error-for="recipient_name" class="field-error hidden mt-1.5 text-[11px] font-sans font-medium text-rose-600"></p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="recipient_email" class="block uppercase font-bold text-[#3D261E] mb-1">Email Address *</label>
                                <input id="recipient_email" type="email" name="recipient_email" autocomplete="email" maxlength="255" value="{{ Auth::user()->email }}" placeholder="ayesha@usindh.edu.pk" class="checkout-input w-full p-3 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl text-xs font-sans text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                                <p data-error-for="recipient_email" class="field-error hidden mt-1.5 text-[11px] font-sans font-medium text-rose-600"></p>
                            </div>
                            <div>
                                <label for="recipient_phone" class="block uppercase font-bold text-[#3D261E] mb-1">Contact Phone Number *</label>
                                <input id="recipient_phone" type="tel" name="recipient_phone" autocomplete="tel" inputmode="tel" maxlength="20" placeholder="0300 1234567 or +92 300 1234567" class="checkout-input w-full p-3 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl text-xs font-sans text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                                <p data-error-for="recipient_phone" class="field-error hidden mt-1.5 text-[11px] font-sans font-medium text-rose-600"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pickup Delivery Only -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E8DDCF] shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-[#E8DDCF]">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-[#FAF0E4] text-[#C97D36] font-mono text-xs font-bold flex items-center justify-center">2</span>
                            <h3 class="font-serif text-lg font-medium text-[#3D261E]">Pickup Delivery Hub</h3>
                        </div>
                        <span class="font-mono text-[10px] font-bold uppercase px-2.5 py-1 rounded-full bg-[#EEF3EB] text-[#5E7252]">
                            Pickup Only
                        </span>
                    </div>

                    <div class="p-3.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl text-xs text-[#2A1F1B]/80">
                        Doorstep courier delivery is currently disabled to preserve fresh resistant starch (RS2) integrity. All orders are fulfilled via <strong>Self-Pickup</strong>.
                    </div>

                    <div class="space-y-4 text-xs font-mono">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="pickup_location" class="block uppercase font-bold text-[#3D261E] mb-1">Select Pickup Counter *</label>
                                <select id="pickup_location" name="pickup_location" class="checkout-input w-full p-3 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl text-xs font-sans text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                                    <option value="NutriBake Food Science Lab (University of Sindh, Jamshoro)" selected>NutriBake Food Science Lab (Jamshoro)</option>
                                    <option value="Main Campus Student Activity Center Counter">Main Campus Student Center Counter</option>
                                    <option value="Faculty Cafeteria Collection Desk">Faculty Cafeteria Collection Desk</option>
                                </select>
                                <p data-error-for="pickup_location" class="field-error hidden mt-1.5 text-[11px] font-sans font-medium text-rose-600"></p>
                            </div>
                            <div>
                                <label for="pickup_slot" class="block uppercase font-bold text-[#3D261E] mb-1">Preferred Pickup Slot *</label>
                                <select id="pickup_slot" name="pickup_slot" class="checkout-input w-full p-3 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl text-xs font-sans text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                                    <option value="Morning (09:00 AM - 12:00 PM)" selected>Morning (09:00 AM - 12:00 PM)</option>
                                    <option value="Afternoon (12:00 PM - 03:00 PM)">Afternoon (12:00 PM - 03:00 PM)</option>
                                    <option value="Evening (03:00 PM - 05:30 PM)">Evening (03:00 PM - 05:30 PM)</option>
                                </select>
                                <p data-error-for="pickup_slot" class="field-error hidden mt-1.5 text-[11px] font-sans font-medium text-rose-600"></p>
                            </div>
                        </div>

                        <div>
                            <label for="delivery_notes" class="block uppercase font-bold text-[#3D261E] mb-1">Pickup Notes (Optional)</label>
                            <input id="delivery_notes" type="text" name="delivery_notes" maxlength="500" placeholder="e.g. Someone else will collect with my Order ID." class="checkout-input w-full p-3 bg-[#FAF7F2] border border-[#E8DDCF] rounded-2xl text-xs font-sans text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                            <p data-error-for="delivery_notes" class="field-error hidden mt-1.5 text-[11px] font-sans font-medium text-rose-600"></p>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Payment Method -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E8DDCF] shadow-sm space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-[#E8DDCF]">
                        <span class="w-6 h-6 rounded-full bg-[#FAF0E4] text-[#C97D36] font-mono text-xs font-bold flex items-center justify-center">3</span>
                        <h3 class="font-serif text-lg font-medium text-[#3D261E]">Payment &amp; Fulfillment Protocol</h3>
                    </div>

                    <div class="space-y-3 font-sans text-xs" id="paymentMethodGroup">
                        <label class="payment-option flex items-center justify-between p-4 rounded-2xl border border-[#C97D36] bg-[#FAF7F2] cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="cod" checked class="accent-[#C97D36] w-4 h-4">
                                <div>
                                    <span class="font-semibold text-[#3D261E] block text-sm">Cash on Pickup</span>
                                    <span class="text-[#2A1F1B]/60 text-[11px]">Pay at the pickup counter when collecting your sealed batch</span>
                                </div>
                            </div>
                            <span class="font-mono text-xs font-bold text-[#5E7252]">✓ Standard</span>
                        </label>

                        <label class="payment-option flex items-center justify-between p-4 rounded-2xl border border-[#E8DDCF] hover:bg-[#FAF7F2] cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="bank" class="accent-[#C97D36] w-4 h-4">
                                <div>
                                    <span class="font-semibold text-[#3D261E] block text-sm">Direct Bank / Raast / EasyPaisa</span>
                                    <span class="text-[#2A1F1B]/60 text-[11px]">Account details will be provided for advance transfer</span>
                                </div>
                            </div>
                            <span class="font-mono text-[10px] text-[#2A1F1B]/50">Digital</span>
                        </label>

                        <label class="payment-option flex items-center justify-between p-4 rounded-2xl border border-[#E8DDCF] hover:bg-[#FAF7F2] cursor-pointer transition-colors">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="voucher" class="accent-[#C97D36] w-4 h-4">
                                <div>
                                    <span class="font-semibold text-[#3D261E] block text-sm">Academic Grant / Clinical Trial Voucher</span>
                                    <span class="text-[#2A1F1B]/60 text-[11px]">University of Sindh study participant allowance</span>
                                </div>
                            </div>
                            <span class="font-mono text-[10px] text-[#5E7252]">Grant Funded</span>
                        </label>
                    </div>
                    <p data-error-for="payment_method" class="field-error hidden text-[11px] font-sans font-medium text-rose-600"></p>
                </div>

                <!-- Terms agreement -->
                <div class="space-y-1.5 px-1">
                    <div class="flex items-start gap-2.5 text-xs text-[#2A1F1B]/70 font-sans">
                        <input type="checkbox" id="termsCheck" name="terms_accepted" class="mt-0.5 accent-[#C97D36] rounded">
                        <label for="termsCheck" class="cursor-pointer">
                            I confirm my pickup details and understand that this order is for <strong>Self-Pickup only</strong> from the selected NutriBake hub.
                        </label>
                    </div>
                    <p data-error-for="terms_accepted" class="field-error hidden text-[11px] font-sans font-medium text-rose-600 pl-6"></p>
                </div>

                <!-- Inline Error Banner -->
                <div id="checkoutErrorBox" class="hidden p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium"></div>

                <button type="submit" id="submitOrderBtn" class="w-full py-4 bg-[#3D261E] hover:bg-[#C97D36] disabled:bg-[#3D261E]/85 disabled:cursor-wait text-white font-semibold rounded-2xl text-sm transition-all shadow-md flex items-center justify-center gap-2.5 cursor-pointer active:scale-95">
                    <span>Confirm Pickup Order &amp; Reserve Batch</span>
                    <span>→</span>
                </button>
            </form>
        </div>

        <!-- ================= RIGHT COLUMN: LIVE BASKET SUMMARY ================= -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white p-6 sm:p-7 rounded-3xl border border-[#E8DDCF] shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-[#E8DDCF] pb-4">
                    <h3 class="font-serif text-lg font-medium text-[#3D261E]">Order Summary</h3>
                    <span id="checkoutItemCount" class="font-mono text-xs font-bold text-[#5E7252] bg-[#EEF3EB] px-2.5 py-0.5 rounded-full">0 Items</span>
                </div>

                <!-- Items Container (Populated via JS) -->
                <div id="checkoutItemsList" class="space-y-3 max-h-80 overflow-y-auto divide-y divide-[#E8DDCF]/50 pr-1">
                    <!-- Dynamic Cart Items -->
                </div>

                <!-- Pricing Breakdown -->
                <div class="space-y-2.5 pt-3 border-t border-[#E8DDCF] text-xs font-mono">
                    <div class="flex justify-between text-[#2A1F1B]/75">
                        <span>Items Subtotal:</span>
                        <span id="checkoutSubtotal" class="font-bold text-[#3D261E]">PKR 0</span>
                    </div>
                    <div class="flex justify-between text-[#2A1F1B]/75">
                        <span>Fulfillment (Self-Pickup):</span>
                        <span id="checkoutDelivery" class="font-bold text-[#5E7252]">FREE (Pickup Only)</span>
                    </div>
                    <div class="pt-2 border-t border-[#E8DDCF] flex justify-between text-sm sm:text-base font-serif font-bold text-[#3D261E]">
                        <span>Grand Total:</span>
                        <span id="checkoutGrandTotal" class="text-[#C97D36] font-mono">PKR 0</span>
                    </div>
                </div>

                <!-- Quality Seals -->
                <div class="p-4 bg-[#FAF7F2] rounded-2xl border border-[#E8DDCF] space-y-2 text-xs font-sans text-[#2A1F1B]/75">
                    <div class="flex items-center gap-2 font-semibold text-[#5E7252]">
                        <span>🌱</span>
                        <span>Clinical Food Science Standard</span>
                    </div>
                    <p class="text-[11px] leading-relaxed">
                        Every batch is individually numbered and prepared fresh for your chosen pickup slot to preserve prebiotic banana flour granules.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ================= PREMIUM ORDER PROCESSING OVERLAY ================= -->
<div id="checkoutProcessingModal" role="status" aria-live="polite" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#241611]/60 backdrop-blur-md">
    <div class="w-full max-w-md bg-[#FAF5ED] border border-[#E6D9CC] rounded-3xl p-7 sm:p-9 shadow-[0_24px_60px_rgba(36,22,17,0.35)] text-center space-y-6">

        <!-- Bespoke Dual-Ring Bakery Batch Emblem -->
        <div class="relative w-24 h-24 mx-auto flex items-center justify-center">
            <!-- Outer Caramel Gold Ring -->
            <svg class="absolute inset-0 w-full h-full nb-spin-slow" viewBox="0 0 100 100" fill="none" aria-hidden="true">
                <circle cx="50" cy="50" r="45" stroke="#EADFD2" stroke-width="2.5" />
                <circle cx="50" cy="50" r="45" stroke="#C97D36" stroke-width="3" stroke-linecap="round" stroke-dasharray="78 210" />
            </svg>

            <!-- Inner Sage Counter-Spin Ring -->
            <svg class="absolute inset-2.5 w-[calc(100%-20px)] h-[calc(100%-20px)] nb-spin-reverse" viewBox="0 0 100 100" fill="none" aria-hidden="true">
                <circle cx="50" cy="50" r="44" stroke="#5E7252" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="48 230" opacity="0.85" />
            </svg>

            <!-- Center Espresso Medallion -->
            <div class="w-13 h-13 rounded-full bg-[#3D261E] text-[#FAF5ED] flex items-center justify-center shadow-md nb-pulse-glow">
                <svg class="w-6 h-6 text-[#E5A96D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16.5 9.4 7.55 4.24" />
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                    <polyline points="3.29 7 12 12 20.71 7" />
                    <line x1="12" y1="22" x2="12" y2="12" />
                </svg>
            </div>
        </div>

        <!-- Headline -->
        <div class="space-y-1.5">
            <span class="font-mono text-[10px] uppercase tracking-[0.2em] font-bold text-[#C97D36] block">
                Laboratory Fulfillment
            </span>
            <h3 class="font-serif text-2xl sm:text-[26px] text-[#3D261E] font-normal leading-tight">
                Reserving Your Fresh <span class="italic">Batch</span>...
            </h3>
            <p class="text-xs text-[#2A1F1B]/70 max-w-xs mx-auto leading-relaxed">
                Please hold for a moment while we lock your packets and notify our bakery counter.
            </p>
        </div>

        <!-- Live Multi-Step Progress List -->
        <div id="processingSteps" class="bg-white/85 border border-[#E6D9CC] rounded-2xl p-4 space-y-2.5 text-left text-xs font-sans">
            <div class="processing-step flex items-center gap-2.5" data-step="0">
                <span class="step-indicator w-4 h-4 rounded-full flex items-center justify-center shrink-0"></span>
                <span class="step-label">Verifying packet inventory &amp; pickup slot</span>
            </div>
            <div class="processing-step flex items-center gap-2.5" data-step="1">
                <span class="step-indicator w-4 h-4 rounded-full flex items-center justify-center shrink-0"></span>
                <span class="step-label">Generating laboratory batch reference ID</span>
            </div>
            <div class="processing-step flex items-center gap-2.5" data-step="2">
                <span class="step-indicator w-4 h-4 rounded-full flex items-center justify-center shrink-0"></span>
                <span class="step-label">Confirming reservation with pickup hub</span>
            </div>
        </div>

        <!-- Shimmer Progress Bar -->
        <div class="w-full h-1.5 bg-[#EADFD2] rounded-full overflow-hidden">
            <div class="h-full w-1/2 rounded-full bg-gradient-to-r from-[#3D261E] via-[#C97D36] to-[#5E7252] nb-shimmer-bar"></div>
        </div>
    </div>
</div>

<!-- ================= ORDER SUCCESS CONFIRMATION MODAL ================= -->
<div id="orderSuccessModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A1A14]/60 backdrop-blur-xs animate-in fade-in duration-200">
    <div class="w-full max-w-lg bg-[#FAF7F2] border border-[#E8DDCF] rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl text-center">
        <div class="w-16 h-16 rounded-full bg-[#EEF3EB] border border-[#D4E0CD] text-[#5E7252] flex items-center justify-center text-3xl mx-auto shadow-sm">
            ✓
        </div>
        <div class="space-y-1.5">
            <span class="font-mono text-[10px] uppercase font-bold text-[#5E7252] tracking-wider">Pickup Batch Reserved</span>
            <h3 class="font-serif text-2xl sm:text-3xl text-[#3D261E] font-normal">Thank You For Your Order</h3>
            <p class="text-xs text-[#2A1F1B]/75 max-w-sm mx-auto leading-relaxed">
                Your order is queued for preparation at our university laboratory pickup counter.
            </p>
        </div>

        <div class="p-4 bg-white border border-[#E8DDCF] rounded-2xl font-mono text-xs space-y-2 text-left">
            <div class="flex justify-between gap-4">
                <span class="text-[#2A1F1B]/60">Pickup Reference ID:</span>
                <strong id="successOrderNum" class="text-[#C97D36]">NB-2026-TR-XXXX</strong>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-[#2A1F1B]/60">Total Amount:</span>
                <strong id="successOrderTotal">PKR 0</strong>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-[#2A1F1B]/60">Fulfillment:</span>
                <span class="text-[#5E7252] font-bold">Self-Pickup Only</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-[#2A1F1B]/60">Pickup Hub:</span>
                <span id="successPickupLocation" class="text-[#3D261E] font-semibold text-right"></span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-[#2A1F1B]/60">Pickup Slot:</span>
                <span id="successPickupSlot" class="text-[#3D261E] font-semibold text-right"></span>
            </div>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
            <a href="{{ route('userportal') }}?tab=orders" class="w-full sm:flex-1 py-3 bg-[#3D261E] hover:bg-[#C97D36] text-white rounded-full text-xs font-semibold transition-all">
                View in User Portal →
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cart = JSON.parse(localStorage.getItem('nutribake_cart') || '[]');
        const emptyState = document.getElementById('checkoutEmptyState');
        const mainContainer = document.getElementById('checkoutMainContainer');
        const itemsList = document.getElementById('checkoutItemsList');
        const itemCount = document.getElementById('checkoutItemCount');
        const subtotalEl = document.getElementById('checkoutSubtotal');
        const deliveryEl = document.getElementById('checkoutDelivery');
        const grandTotalEl = document.getElementById('checkoutGrandTotal');
        const form = document.getElementById('checkoutOrderForm');
        const submitBtn = document.getElementById('submitOrderBtn');
        const errorBox = document.getElementById('checkoutErrorBox');
        const processingModal = document.getElementById('checkoutProcessingModal');
        const processingStepEls = [...document.querySelectorAll('#processingSteps .processing-step')];

        // 1. Guard against empty cart
        if (!cart || cart.length === 0) {
            emptyState?.classList.remove('hidden');
            mainContainer?.classList.add('hidden');
            return;
        }

        // 2. Render Cart Items in Checkout Summary
        let subtotal = 0;
        const totalItemsCount = cart.reduce((acc, i) => acc + i.quantity, 0);

        itemsList.innerHTML = cart.map(item => {
            const lineTotal = item.price * item.quantity;
            subtotal += lineTotal;
            return `
                <div class="pt-3 first:pt-0 flex items-center justify-between gap-3 text-xs">
                    <img src="${item.image}" alt="${item.name}" class="w-12 h-12 object-cover rounded-xl border border-[#E8DDCF] bg-white shrink-0">
                    <div class="flex-1 min-w-0 font-sans">
                        <h4 class="font-serif font-medium text-[#3D261E] text-xs truncate">${item.name}</h4>
                        <span class="font-mono text-[11px] text-[#C97D36] font-bold">PKR ${item.price} &times; ${item.quantity}</span>
                    </div>
                    <span class="font-mono font-bold text-xs text-[#3D261E]">PKR ${lineTotal.toLocaleString()}</span>
                </div>
            `;
        }).join('');

        // Pickup Only: Always 0 delivery fee
        const deliveryFee = 0;
        const grandTotal = subtotal + deliveryFee;

        if (itemCount) itemCount.textContent = `${totalItemsCount} ${totalItemsCount === 1 ? 'Item' : 'Items'}`;
        if (subtotalEl) subtotalEl.textContent = `PKR ${subtotal.toLocaleString()}`;
        if (deliveryEl) deliveryEl.textContent = 'FREE (Pickup Only)';
        if (grandTotalEl) grandTotalEl.textContent = `PKR ${grandTotal.toLocaleString()}`;

        // Payment radio card highlight
        const paymentRadios = form?.querySelectorAll('input[name="payment_method"]') || [];
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                document.querySelectorAll('.payment-option').forEach(opt => {
                    const checked = opt.querySelector('input[type="radio"]')?.checked;
                    opt.classList.toggle('border-[#C97D36]', !!checked);
                    opt.classList.toggle('bg-[#FAF7F2]', !!checked);
                    opt.classList.toggle('border-[#E8DDCF]', !checked);
                });
                clearFieldError('payment_method');
            });
        });

        // 3. Processing Overlay Step Animation Helpers
        let stepTimer = null;

        function renderProcessingStep(activeIndex) {
            processingStepEls.forEach((row, idx) => {
                const indicator = row.querySelector('.step-indicator');
                const label = row.querySelector('.step-label');
                if (!indicator || !label) return;

                if (idx < activeIndex) {
                    indicator.className = 'step-indicator w-4 h-4 rounded-full flex items-center justify-center shrink-0 bg-[#EEF3EB] text-[#5E7252] text-[10px] font-bold';
                    indicator.textContent = '✓';
                    label.className = 'step-label text-[#5E7252] font-medium';
                } else if (idx === activeIndex) {
                    indicator.className = 'step-indicator w-4 h-4 rounded-full flex items-center justify-center shrink-0 bg-[#FAF0E4]';
                    indicator.innerHTML = '<span class="w-2 h-2 rounded-full bg-[#C97D36] animate-ping"></span>';
                    label.className = 'step-label text-[#3D261E] font-semibold';
                } else {
                    indicator.className = 'step-indicator w-4 h-4 rounded-full flex items-center justify-center shrink-0 bg-[#F3ECE2]';
                    indicator.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-[#C8B8A6]"></span>';
                    label.className = 'step-label text-[#2A1F1B]/45';
                }
            });
        }

        function showProcessingOverlay() {
            let currentStep = 0;
            renderProcessingStep(currentStep);
            processingModal?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            clearInterval(stepTimer);
            stepTimer = setInterval(() => {
                if (currentStep < processingStepEls.length - 1) {
                    currentStep++;
                    renderProcessingStep(currentStep);
                }
            }, 1000);
        }

        function hideProcessingOverlay(unlockBody = true) {
            clearInterval(stepTimer);
            stepTimer = null;
            processingModal?.classList.add('hidden');
            if (unlockBody) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        // 4. Field-level Validation Helpers
        const validators = {
            recipient_name(value) {
                const v = (value || '').trim();
                if (!v) return 'Full name is required.';
                if (v.length < 3) return 'Full name must be at least 3 characters.';
                if (v.length > 100) return 'Full name cannot exceed 100 characters.';
                if (!/^[A-Za-z\s.'-]+$/.test(v)) return 'Full name may only contain letters, spaces, dots, hyphens, or apostrophes.';
                return '';
            },
            recipient_email(value) {
                const v = (value || '').trim();
                if (!v) return 'Email address is required.';
                if (v.length > 255) return 'Email address is too long.';
                if (!/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(v)) {
                    return 'Please enter a valid email address (e.g. name@domain.com).';
                }
                return '';
            },
            recipient_phone(value) {
                const v = (value || '').trim();
                if (!v) return 'Contact phone number is required.';
                if (!/^[+\d\s-]+$/.test(v)) {
                    return 'Phone number may only contain digits, spaces, hyphens, or a leading +.';
                }
                const cleaned = v.replace(/[\s-]+/g, '');
                const validPattern = /^(?:(?:\+92|0092|92)3\d{9}|03\d{9}|0[1-9]\d{8,9}|\+[1-9]\d{9,14})$/;
                if (!validPattern.test(cleaned) || /(\d)\1{8,}/.test(cleaned)) {
                    return 'Please enter a valid phone number (e.g. 0300 1234567 or +92 300 1234567).';
                }
                return '';
            },
            pickup_location(value) {
                if (!(value || '').trim()) return 'Please select a pickup counter.';
                return '';
            },
            pickup_slot(value) {
                if (!(value || '').trim()) return 'Please select a preferred pickup slot.';
                return '';
            },
            delivery_notes(value) {
                const v = (value || '').trim();
                if (v.length > 500) return 'Pickup notes cannot exceed 500 characters.';
                return '';
            },
            payment_method() {
                const selected = form?.querySelector('input[name="payment_method"]:checked');
                if (!selected) return 'Please select a payment method.';
                return '';
            },
            terms_accepted() {
                const checkbox = document.getElementById('termsCheck');
                if (!checkbox?.checked) {
                    return 'You must confirm your self-pickup details before placing the order.';
                }
                return '';
            }
        };

        function setFieldError(fieldName, message) {
            const errorEl = form?.querySelector(`[data-error-for="${fieldName}"]`);
            const inputEl = form?.querySelector(`[name="${fieldName}"]`);

            if (errorEl) {
                if (message) {
                    errorEl.textContent = message;
                    errorEl.classList.remove('hidden');
                } else {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                }
            }

            if (inputEl && inputEl.type !== 'radio' && inputEl.type !== 'checkbox') {
                inputEl.classList.toggle('border-rose-400', !!message);
                inputEl.classList.toggle('focus:border-rose-500', !!message);
                inputEl.classList.toggle('border-[#E8DDCF]', !message);
                inputEl.classList.toggle('focus:border-[#C97D36]', !message);
                inputEl.setAttribute('aria-invalid', message ? 'true' : 'false');
            }
        }

        function clearFieldError(fieldName) {
            setFieldError(fieldName, '');
        }

        function validateSingleField(fieldName) {
            const validator = validators[fieldName];
            if (!validator) return true;
            const inputEl = form?.querySelector(`[name="${fieldName}"]`);
            const errorMsg = validator(inputEl ? inputEl.value : '');
            setFieldError(fieldName, errorMsg);
            return !errorMsg;
        }

        function validateAllFields() {
            const fieldOrder = [
                'recipient_name',
                'recipient_email',
                'recipient_phone',
                'pickup_location',
                'pickup_slot',
                'delivery_notes',
                'payment_method',
                'terms_accepted'
            ];

            let firstInvalidField = null;
            let allValid = true;

            fieldOrder.forEach(name => {
                const valid = validateSingleField(name);
                if (!valid) {
                    allValid = false;
                    if (!firstInvalidField) firstInvalidField = name;
                }
            });

            if (firstInvalidField) {
                const el = form?.querySelector(`[name="${firstInvalidField}"]`);
                el?.focus({ preventScroll: false });
                el?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            return allValid;
        }

        // Attach blur & live input validation
        ['recipient_name', 'recipient_email', 'recipient_phone', 'pickup_location', 'pickup_slot', 'delivery_notes'].forEach(name => {
            const el = form?.querySelector(`[name="${name}"]`);
            if (!el) return;

            el.addEventListener('blur', () => validateSingleField(name));
            el.addEventListener('input', () => {
                const errorEl = form?.querySelector(`[data-error-for="${name}"]`);
                if (errorEl && !errorEl.classList.contains('hidden')) {
                    validateSingleField(name);
                }
            });
            el.addEventListener('change', () => validateSingleField(name));
        });

        document.getElementById('termsCheck')?.addEventListener('change', () => {
            validateSingleField('terms_accepted');
        });

        // 5. Process Checkout via AJAX
        form?.addEventListener('submit', async function(e) {
            e.preventDefault();
            errorBox?.classList.add('hidden');

            if (!validateAllFields()) {
                if (errorBox) {
                    errorBox.textContent = 'Please fix the highlighted fields before confirming your order.';
                    errorBox.classList.remove('hidden');
                }
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="w-4 h-4 animate-spin text-[#E5A96D]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.25" stroke-width="3" />
                    <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                </svg>
                <span>Reserving Pickup Batch...</span>
            `;
            showProcessingOverlay();

            const formData = new FormData(form);
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                formData.get('_token');

            const payload = {
                recipient_name: (formData.get('recipient_name') || '').trim(),
                recipient_email: (formData.get('recipient_email') || '').trim(),
                recipient_phone: (formData.get('recipient_phone') || '').trim(),
                pickup_location: formData.get('pickup_location'),
                pickup_slot: formData.get('pickup_slot'),
                payment_method: formData.get('payment_method'),
                delivery_notes: (formData.get('delivery_notes') || '').trim(),
                terms_accepted: document.getElementById('termsCheck')?.checked ? true : false,
                total_amount: grandTotal,
                items: cart
            };

            try {
                const res = await fetch("{{ route('checkout.process') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                if (res.status === 401) {
                    hideProcessingOverlay(true);
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                const data = await res.json();

                if (res.ok && data.success) {
                    renderProcessingStep(processingStepEls.length);
                    hideProcessingOverlay(false);

                    localStorage.removeItem('nutribake_cart');
                    if (typeof window.updateCartUI === 'function') {
                        window.updateCartUI();
                    }

                    document.getElementById('successOrderNum').textContent = data.order_number;
                    document.getElementById('successOrderTotal').textContent = `PKR ${data.total}`;
                    document.getElementById('successPickupLocation').textContent = data.pickup_location;
                    document.getElementById('successPickupSlot').textContent = data.pickup_slot;
                    document.getElementById('orderSuccessModal')?.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                } else {
                    hideProcessingOverlay(true);

                    if (data.errors) {
                        Object.entries(data.errors).forEach(([field, messages]) => {
                            if (Array.isArray(messages) && messages.length > 0) {
                                setFieldError(field, messages[0]);
                            }
                        });
                    }

                    const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                    if (errorBox) {
                        errorBox.textContent = firstError || data.message || 'Please check your inputs and try again.';
                        errorBox.classList.remove('hidden');
                    }
                }
            } catch (err) {
                console.error(err);
                hideProcessingOverlay(true);
                if (errorBox) {
                    errorBox.textContent = 'Server error occurred while placing your order. Please try again.';
                    errorBox.classList.remove('hidden');
                }
            } finally {
                if (!processingModal?.classList.contains('hidden')) {
                    hideProcessingOverlay(true);
                }
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span>Confirm Pickup Order &amp; Reserve Batch</span><span>→</span>';
            }
        });
    });
</script>
@endsection