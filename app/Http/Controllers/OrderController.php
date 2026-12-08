<?php

namespace App\Http\Controllers;

use App\Mail\AdminNewOrderMail;
use App\Mail\LowStockAlertMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OpenWaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public const PIECES_PER_PACKET = 6;
    public const MIN_PACKETS_PER_ORDER = 1;
    public const MAX_PACKETS_PER_ORDER = 5;

    public const PICKUP_LOCATIONS = [
        'NutriBake Food Science Lab (University of Sindh, Jamshoro)',
        'Main Campus Student Activity Center Counter',
        'Faculty Cafeteria Collection Desk',
    ];

    public const PICKUP_SLOTS = [
        'Morning (09:00 AM - 12:00 PM)',
        'Afternoon (12:00 PM - 03:00 PM)',
        'Evening (03:00 PM - 05:30 PM)',
    ];

    public function checkout()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('pages.checkout');
    }

    protected function generateSequentialPickupOrderNumber(): string
    {
        $prefix = 'NBL-P' . date('y') . '-';

        $lastOrderNumber = Order::where('order_number', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByRaw('LENGTH(order_number) DESC')
            ->orderByDesc('order_number')
            ->value('order_number');

        $nextSequence = 1;
        if ($lastOrderNumber && preg_match('/-(\d+)$/', $lastOrderNumber, $matches)) {
            $nextSequence = ((int) $matches[1]) + 1;
        }

        do {
            $orderNumber = $prefix . str_pad((string) $nextSequence, 3, '0', STR_PAD_LEFT);
            $nextSequence++;
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    protected function getAdminNotificationRecipients(): array
    {
        $configured = trim((string) config('mail.admin_order_email', env('ADMIN_ORDER_EMAIL', '')));
        $recipients = $configured !== ''
            ? array_map('trim', explode(',', $configured))
            : User::where('role', 'admin')->whereNotNull('email')->pluck('email')->all();

        return array_values(array_unique(array_filter(
            $recipients,
            fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL)
        )));
    }

    protected function sendAdminOrderEmail(Order $order, ?array $validRecipients = null): void
    {
        try {
            $validRecipients ??= $this->getAdminNotificationRecipients();

            if (empty($validRecipients)) {
                Log::warning('Admin order email skipped: no valid admin email configured.');
                return;
            }

            Mail::to($validRecipients)->send(new AdminNewOrderMail($order));
        } catch (\Throwable $e) {
            Log::warning('Failed to send admin order email: ' . $e->getMessage(), [
                'order_number' => $order->order_number,
            ]);
        }
    }

    /**
     * Send Warning (< 5), Critical Warning (< 2), or Sold Out (0) email per product.
     */
    protected function sendLowStockAlertEmails(array $products, ?array $validRecipients = null): void
    {
        if (empty($products)) {
            return;
        }

        $validRecipients ??= $this->getAdminNotificationRecipients();

        if (empty($validRecipients)) {
            Log::warning('Low stock alert email skipped: no valid admin email configured.');
            return;
        }

        foreach ($products as $product) {
            try {
                Mail::to($validRecipients)->send(new LowStockAlertMail($product));
            } catch (\Throwable $e) {
                Log::warning('Failed to send stock alert email: ' . $e->getMessage(), [
                    'product_id'     => $product->id,
                    'product_name'   => $product->name,
                    'stock_quantity' => $product->stock_quantity,
                ]);
            }
        }
    }

    /**
     * Process & Save Pickup Checkout Order (1 to 5 packets = 6 to 30 pieces)
     */
    public function processCheckout(Request $request, OpenWaService $openWa)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in to complete your checkout.'
            ], 401);
        }

        $request->merge([
            'recipient_name'  => trim((string) $request->input('recipient_name')),
            'recipient_email' => trim((string) $request->input('recipient_email')),
            'recipient_phone' => trim((string) $request->input('recipient_phone')),
            'delivery_notes'  => $request->filled('delivery_notes') ? trim((string) $request->input('delivery_notes')) : null,
        ]);

        $validated = $request->validate([
            'recipient_name'   => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[A-Za-z\s.\'-]+$/',
            ],
            'recipient_email'  => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'regex:/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/',
            ],
            'recipient_phone'  => [
                'required',
                'string',
                'max:20',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $raw = trim((string) $value);
                    if (!preg_match('/^[+\d\s-]+$/', $raw)) {
                        $fail('Phone number may only contain digits, spaces, hyphens, or a leading +.');
                        return;
                    }

                    $cleaned = preg_replace('/[\s-]+/', '', $raw);
                    $isValid = preg_match('/^(?:(?:\+92|0092|92)3\d{9}|03\d{9}|0[1-9]\d{8,9}|\+[1-9]\d{9,14})$/', $cleaned);
                    $isRepeatedDigits = preg_match('/(\d)\1{8,}/', $cleaned);

                    if (!$isValid || $isRepeatedDigits) {
                        $fail('Please enter a valid phone number (e.g. 0300 1234567 or +92 300 1234567).');
                    }
                },
            ],
            'pickup_location'  => ['required', 'string', Rule::in(self::PICKUP_LOCATIONS)],
            'pickup_slot'      => ['required', 'string', Rule::in(self::PICKUP_SLOTS)],
            'payment_method'   => 'required|string|in:cod,bank,voucher',
            'delivery_notes'   => 'nullable|string|max:500',
            'terms_accepted'   => 'accepted',
            'items'            => 'required|array|min:1',
            'items.*.id'       => 'required',
            'items.*.name'     => 'required|string|max:255',
            'items.*.price'    => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:' . self::MIN_PACKETS_PER_ORDER . '|max:' . self::MAX_PACKETS_PER_ORDER,
            'items.*.image'    => 'nullable|string|max:500',
            'items.*.fiber'    => 'nullable|string|max:50',
        ], [
            'recipient_name.required'  => 'Full name is required.',
            'recipient_name.min'       => 'Full name must be at least 3 characters.',
            'recipient_name.max'       => 'Full name cannot exceed 100 characters.',
            'recipient_name.regex'     => 'Full name may only contain letters, spaces, dots, hyphens, or apostrophes.',
            'recipient_email.required' => 'Email address is required.',
            'recipient_email.email'    => 'Please enter a valid email address.',
            'recipient_email.regex'    => 'Please enter a valid email address (e.g. name@domain.com).',
            'recipient_phone.required' => 'Contact phone number is required.',
            'pickup_location.required' => 'Please select a pickup counter.',
            'pickup_location.in'       => 'Please choose a valid NutriBake pickup hub.',
            'pickup_slot.required'     => 'Please select a preferred pickup slot.',
            'pickup_slot.in'           => 'Please choose a valid pickup time slot.',
            'payment_method.required'  => 'Please select a payment method.',
            'terms_accepted.accepted'  => 'You must confirm your self-pickup details before placing the order.',
            'items.*.quantity.min'     => 'Minimum order is 1 packet (6 pieces).',
            'items.*.quantity.max'     => 'Maximum 5 packets (30 pieces) allowed per order.',
        ]);

        // Enforce total order packet limit: min 1 packet (6 pcs), max 5 packets (30 pcs)
        $totalPackets = collect($validated['items'])->sum(fn($i) => (int) $i['quantity']);
        if ($totalPackets < self::MIN_PACKETS_PER_ORDER || $totalPackets > self::MAX_PACKETS_PER_ORDER) {
            return response()->json([
                'success' => false,
                'message' => 'Orders must contain between 1 packet (6 pieces) and 5 packets (30 pieces) in total.',
                'errors'  => [
                    'items' => ['Orders must contain between 1 packet (6 pieces) and 5 packets (30 pieces) in total.'],
                ],
            ], 422);
        }

        $pickupNote = 'Pickup Only | Slot: ' . $validated['pickup_slot'];
        if (!empty($validated['delivery_notes'])) {
            $pickupNote .= ' | Notes: ' . $validated['delivery_notes'];
        }

        $alertProducts = [];

        $order = DB::transaction(function () use ($validated, $pickupNote, &$alertProducts) {
            $totalAmount = 0;
            $normalizedItems = [];

            // Lock all requested products in a single query
            $productIds = collect($validated['items'])->pluck('id')->unique()->values()->all();
            $productsById = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($validated['items'] as $item) {
                $product = $productsById->get((int) $item['id']) ?? $productsById->get($item['id']);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => ["Product \"{$item['name']}\" is no longer available."],
                    ]);
                }

                $packets = (int) $item['quantity'];
                $pieces = $packets * self::PIECES_PER_PACKET;
                $availablePackets = (int) $product->stock_quantity;

                if ($availablePackets < $packets) {
                    throw ValidationException::withMessages([
                        'items' => ["Insufficient stock for {$product->name}. Only {$availablePackets} packet(s) (" . ($availablePackets * self::PIECES_PER_PACKET) . " pieces) available."],
                    ]);
                }

                // Update in-memory & persist without extra refresh() query
                $newStock = $availablePackets - $packets;
                $product->stock_quantity = $newStock;
                $product->save();

                if (LowStockAlertMail::resolveAlertLevel($newStock) !== null) {
                    $alertProducts[$product->id] = $product;
                }

                $unitPrice = (float) $product->price;
                $lineTotal = $unitPrice * $packets;
                $totalAmount += $lineTotal;

                $normalizedItems[] = [
                    'id'         => $product->id,
                    'name'       => $product->name,
                    'price'      => $unitPrice,
                    'quantity'   => $packets,
                    'pieces'     => $pieces,
                    'line_total' => $lineTotal,
                    'image'      => $item['image'] ?? $product->image,
                    'fiber'      => $item['fiber'] ?? $product->dietary_fiber,
                ];
            }

            $orderNumber = $this->generateSequentialPickupOrderNumber();

            return Order::create([
                'user_id'         => Auth::id(),
                'order_number'    => $orderNumber,
                'recipient_name'  => $validated['recipient_name'],
                'recipient_email' => $validated['recipient_email'],
                'recipient_phone' => $validated['recipient_phone'],
                'pickup_location' => $validated['pickup_location'],
                'pickup_slot'     => $validated['pickup_slot'],
                'payment_method'  => $validated['payment_method'],
                'total_amount'    => $totalAmount,
                'items'           => $normalizedItems,
                'status'          => 'Lab Blended',
                'notes'           => $pickupNote,
            ]);
        });

        $lowStockList = array_values($alertProducts);

        // Send WhatsApp & emails after returning HTTP response so checkout feels instant
        dispatch(function () use ($order, $lowStockList, $openWa) {
            try {
                $openWa->notifyNewOrder($order);
            } catch (\Throwable $e) {
                Log::warning('Failed to send WhatsApp notification: ' . $e->getMessage(), [
                    'order_number' => $order->order_number,
                ]);
            }

            $recipients = $this->getAdminNotificationRecipients();
            $this->sendAdminOrderEmail($order, $recipients);
            $this->sendLowStockAlertEmails($lowStockList, $recipients);
        })->afterResponse();

        return response()->json([
            'success'         => true,
            'message'         => 'Order confirmed and reserved for self-pickup!',
            'order_number'    => $order->order_number,
            'order_id'        => $order->id,
            'pickup_location' => $order->pickup_location,
            'pickup_slot'     => $order->pickup_slot,
            'total_packets'   => $totalPackets,
            'total_pieces'    => $totalPackets * self::PIECES_PER_PACKET,
            'total'           => number_format($order->total_amount, 0),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'age_range'           => 'required|string|max:50',
            'activity_level'      => 'required|string|max:50',
            'dietary_preferences' => 'nullable|array',
            'nutrition_focus'     => 'required|string|max:50',
            'fiber_goal'          => 'required|numeric|min:3|max:7',
            'recommended_product' => 'required|string|max:255',
        ]);

        do {
            $orderNumber = 'NB-' . date('Y') . '-TR-' . random_int(1000, 9999);
        } while (Order::where('order_number', $orderNumber)->exists());

        $dietary = !empty($validated['dietary_preferences'])
            ? implode(', ', $validated['dietary_preferences'])
            : 'None';

        $order = Order::create([
            'user_id'         => Auth::id(),
            'order_number'    => $orderNumber,
            'recipient_name'  => Auth::user()?->name ?? 'Recommendation Guest',
            'recipient_email' => Auth::user()?->email ?? 'guest@nutribake.local',
            'recipient_phone' => 'N/A',
            'pickup_location' => 'NutriBake Food Science Lab (University of Sindh, Jamshoro)',
            'pickup_slot'     => 'Pending',
            'payment_method'  => 'cod',
            'total_amount'    => 0,
            'items'           => [[
                'name'       => $validated['recommended_product'],
                'fiber_goal' => $validated['fiber_goal'],
                'quantity'   => 1,
                'pieces'     => 6,
            ]],
            'status'          => 'Pending Formulation',
            'notes'           => "Quiz Match | Age: {$validated['age_range']} | Activity: {$validated['activity_level']} | Focus: {$validated['nutrition_focus']} | Dietary: {$dietary} | Fiber Goal: {$validated['fiber_goal']}g",
        ]);

        return response()->json([
            'success'      => true,
            'message'      => 'Your personalized recommendation has been recorded successfully!',
            'order_number' => $order->order_number,
        ]);
    }

    public function adminUpdateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|max:60',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $validated['status'];
        $order->save();

        return response()->json([
            'success' => true,
            'message' => "Order {$order->order_number} updated to \"{$order->status}\".",
            'order'   => $order->fresh(),
        ]);
    }

    public function adminUpdateNotes(Request $request, $id)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($id);
        $noteText = trim($validated['notes'] ?? '');

        if (Schema::hasColumn('orders', 'notes')) {
            $order->notes = $noteText;
            $order->save();
        } elseif (Schema::hasColumn('orders', 'dispatch_notes')) {
            $order->dispatch_notes = $noteText;
            $order->save();
        }

        return response()->json([
            'success' => true,
            'message' => "Dispatch note saved for {$order->order_number}.",
            'notes'   => $noteText,
        ]);
    }
}