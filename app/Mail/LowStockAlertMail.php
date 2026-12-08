<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LowStockAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public Product $product;
    public int $remainingPackets;
    public int $remainingPieces;
    public string $alertLevel;
    public array $alertConfig;

    public function __construct(Product $product)
    {
        $this->product = $product;
        $this->remainingPackets = max(0, (int) $product->stock_quantity);
        $this->remainingPieces = $this->remainingPackets * 6;
        $this->alertLevel = self::resolveAlertLevel($this->remainingPackets) ?? 'warning';
        $this->alertConfig = $this->buildAlertConfig();
    }

    public static function resolveAlertLevel(int $quantity): ?string
    {
        if ($quantity <= 0) {
            return 'sold_out';
        }

        if ($quantity < 2) {
            return 'critical';
        }

        if ($quantity < 5) {
            return 'warning';
        }

        return null;
    }

    protected function buildAlertConfig(): array
    {
        return match ($this->alertLevel) {
            'sold_out' => [
                'subject'      => "SOLD OUT (0 Inventory): Add New Stock for {$this->product->name} — NutriBake",
                'badge'        => '0 INVENTORY · ITEM SOLD OUT',
                'badge_bg'     => '#F9EAE8',
                'badge_text'   => '#8C2D25',
                'accent_color' => '#B84339',
                'headline'     => 'Item Sold Out (0 Inventory) — Add New Stock',
                'message'      => "<strong>{$this->product->name}</strong> now has <strong>0 inventory</strong> remaining and is currently marked as <strong>Sold Out</strong> on the storefront. Customers cannot place orders for this product until new stock is added.",
                'rule_label'   => '0 packets remaining (Sold Out)',
                'cta_text'     => 'Add New Stock in Admin Portal →',
            ],
            'critical' => [
                'subject'      => "CRITICAL WARNING: Update Inventory for {$this->product->name} (Only {$this->remainingPackets} pkt left) — NutriBake",
                'badge'        => 'CRITICAL WARNING · BELOW 2 PACKETS',
                'badge_bg'     => '#FDF0EC',
                'badge_text'   => '#9E422B',
                'accent_color' => '#C86B52',
                'headline'     => 'Critical Warning — Update Inventory Immediately',
                'message'      => "Urgent attention needed: <strong>{$this->product->name}</strong> has dropped below <strong>2 packets</strong> (only <strong>{$this->remainingPackets} packet / {$this->remainingPieces} pieces</strong> remaining). Please update its inventory stock right away before it sells out.",
                'rule_label'   => 'Below 2 packets (Critical)',
                'cta_text'     => 'Update Inventory Stock Now →',
            ],
            default => [
                'subject'      => "Warning: Low Stock for {$this->product->name} ({$this->remainingPackets} pkts left) — NutriBake",
                'badge'        => 'LOW STOCK WARNING · BELOW 5 PACKETS',
                'badge_bg'     => '#FDF3E7',
                'badge_text'   => '#8F4F18',
                'accent_color' => '#C97D36',
                'headline'     => 'Low Stock Warning — Refill Recommended',
                'message'      => "Notice: The remaining stock for <strong>{$this->product->name}</strong> has fallen below <strong>5 packets</strong> (<strong>{$this->remainingPackets} packets / {$this->remainingPieces} pieces</strong> remaining). Please prepare a new batch and refill inventory soon.",
                'rule_label'   => 'Below 5 packets (Warning)',
                'cta_text'     => 'Refill Stock in Admin Portal →',
            ],
        };
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->alertConfig['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.low-stock-alert',
        );
    }
}