<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockAdjustment;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function adjust(
        Product $product,
        int $delta,
        string $movementType,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?User $user = null,
        ?string $notes = null,
    ): StockMovement {
        $product->refresh();

        $before = (int) $product->stock_quantity;
        $after = $before + $delta;

        if ($after < 0) {
            throw ValidationException::withMessages([
                'items' => "Insufficient stock for {$product->product_name}.",
            ]);
        }

        $product->update([
            'stock_quantity' => $after,
        ]);

        return StockMovement::create([
            'business_id' => $product->business_id,
            'product_id' => $product->id,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'movement_type' => $movementType,
            'quantity' => $delta,
            'stock_before' => $before,
            'stock_after' => $after,
            'notes' => $notes,
            'created_by' => $user?->id,
        ]);
    }

    public function deductForOrder(Order $order, ?User $user = null): void
    {
        foreach ($order->items as $item) {
            if (! $item->product) {
                continue;
            }

            $this->adjust(
                $item->product,
                -1 * (int) $item->quantity,
                'sale',
                Order::class,
                $order->id,
                $user,
                "Stock deducted for order {$order->order_number}."
            );
        }
    }

    public function restoreForOrder(Order $order, string $movementType = 'return', ?User $user = null): void
    {
        foreach ($order->items as $item) {
            if (! $item->product) {
                continue;
            }

            $this->adjust(
                $item->product,
                (int) $item->quantity,
                $movementType,
                Order::class,
                $order->id,
                $user,
                "Stock restored for order {$order->order_number}."
            );
        }
    }

    public function addForPurchase(Purchase $purchase, ?User $user = null): void
    {
        foreach ($purchase->items as $item) {
            if (! $item->product) {
                continue;
            }

            $this->adjust(
                $item->product,
                (int) $item->quantity,
                'purchase',
                Purchase::class,
                $purchase->id,
                $user,
                "Stock added from purchase {$purchase->reference_no}."
            );
        }
    }

    public function applyAdjustment(StockAdjustment $adjustment, ?User $user = null): StockMovement
    {
        $delta = str_contains(strtolower($adjustment->adjustment_type), 'decrease')
            || str_contains(strtolower($adjustment->adjustment_type), 'damage')
                ? -1 * abs((int) $adjustment->quantity)
                : abs((int) $adjustment->quantity);

        return $this->adjust(
            $adjustment->product,
            $delta,
            'adjustment',
            StockAdjustment::class,
            $adjustment->id,
            $user,
            $adjustment->reason
        );
    }
}
