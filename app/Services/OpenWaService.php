<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenWaService
{
    public function notifyNewOrder(Order $order): bool
    {
        $enabled = filter_var(config('services.openwa.enabled'), FILTER_VALIDATE_BOOLEAN);
        $groupId = trim((string) config('services.openwa.group_id'));

        if (!$enabled || $groupId === '') {
            Log::warning('OpenWA skipped: disabled or missing group_id.', [
                'enabled'  => $enabled,
                'group_id' => $groupId,
            ]);
            return false;
        }

        $message = $this->formatOrderMessage($order);

        return $this->sendGroupMessage($groupId, $message);
    }

    public function sendGroupMessage(string $groupId, string $message): bool
    {
        $baseUrl = rtrim((string) config('services.openwa.base_url'), '/');
        $endpoint = '/' . ltrim((string) config('services.openwa.send_endpoint'), '/');
        $apiKey = trim((string) config('services.openwa.api_key'));
        $sessionId = trim((string) config('services.openwa.session'));

        if ($baseUrl === '') {
            Log::warning('OpenWA skipped: OPENWA_BASE_URL is empty.');
            return false;
        }

        if ($endpoint === '/' && $sessionId !== '') {
            $endpoint = "/sessions/{$sessionId}/messages/send-text";
        }

        $url = $baseUrl . $endpoint;

        $payloadCandidates = [
            ['to' => $groupId, 'text' => $message],
            ['chatId' => $groupId, 'text' => $message],
            ['jid' => $groupId, 'text' => $message],
            ['to' => $groupId, 'message' => $message],
        ];

        try {
            foreach ($payloadCandidates as $index => $payload) {
                $request = Http::connectTimeout(5)->timeout(15)->acceptJson();

                if ($apiKey !== '') {
                    $request = $request->withHeaders([
                        'x-api-key'     => $apiKey,
                        'Authorization' => 'Bearer ' . $apiKey,
                    ]);
                }

                $response = $request->post($url, $payload);

                if ($response->successful()) {
                    Log::info('OpenWA WhatsApp order notification sent.', [
                        'url'    => $url,
                        'keys'   => array_keys($payload),
                        'status' => $response->status(),
                    ]);
                    return true;
                }

                if (in_array($response->status(), [400, 422], true) && $index < count($payloadCandidates) - 1) {
                    Log::info('OpenWA payload rejected, trying next schema.', [
                        'keys'   => array_keys($payload),
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);
                    continue;
                }

                Log::error('OpenWA WhatsApp notification failed.', [
                    'url'    => $url,
                    'keys'   => array_keys($payload),
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return false;
            }
        } catch (\Throwable $e) {
            Log::error('OpenWA WhatsApp request exception: ' . $e->getMessage(), [
                'url' => $url,
            ]);
            return false;
        }

        return false;
    }

    protected function formatOrderMessage(Order $order): string
    {
        $items = is_array($order->items)
            ? $order->items
            : (json_decode($order->items ?? '[]', true) ?: []);

        $itemLines = collect($items)->values()->map(function ($item, $index) {
            $num = $index + 1;
            $qty = (int) ($item['quantity'] ?? 1);
            $pieces = (int) ($item['pieces'] ?? ($qty * 6));
            $pktLabel = $qty === 1 ? 'pkt' : 'pkts';
            $name = $item['name'] ?? 'Bakery Treat';
            $lineTotal = number_format((float) ($item['line_total'] ?? (($item['price'] ?? 0) * $qty)), 0);
            return "{$num}. *{$qty} {$pktLabel} ({$pieces} pcs)* {$name} — *PKR {$lineTotal}*";
        })->implode("\n");

        if ($itemLines === '') {
            $itemLines = "1. Custom Bakery Batch";
        }

        $paymentMap = [
            'cod'     => 'Cash on Pickup (COD)',
            'bank'    => 'Bank Transfer / Raast / EasyPaisa',
            'voucher' => 'Academic Grant / Clinical Voucher',
        ];
        $rawPayment = strtolower((string) ($order->payment_method ?? 'cod'));
        $paymentLabel = $paymentMap[$rawPayment] ?? strtoupper($rawPayment);

        $total = number_format((float) $order->total_amount, 0);
        $orderDate = $order->created_at
            ? $order->created_at->format('d M Y, h:i A')
            : now()->format('d M Y, h:i A');

        $rawNotes = trim((string) ($order->notes ?? ''));
        $customerNote = '';
        if (str_contains($rawNotes, 'Notes:')) {
            $parts = explode('Notes:', $rawNotes, 2);
            $customerNote = trim($parts[1] ?? '');
        } elseif ($rawNotes !== '' && !str_starts_with($rawNotes, 'Pickup Only')) {
            $customerNote = $rawNotes;
        }

        $lines = [
            "*NUTRIBAKE • NEW ORDER*",
            "*Order No:* `{$order->order_number}`",
            "*Date:* {$orderDate}",
            "",
            "*Customer:* {$order->recipient_name}",
            "*Phone:* {$order->recipient_phone}",
            "",
            "*Items:*",
            $itemLines,
            "",
            "*Pickup:* {$order->pickup_location}",
            "*Slot:* {$order->pickup_slot}",
            "*Payment:* {$paymentLabel}",
            "*Total:* *PKR {$total}*",
        ];

        if ($customerNote !== '') {
            $lines[] = "*Note:* _{$customerNote}_";
        }

        return implode("\n", $lines);
    }
}
