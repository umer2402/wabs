<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    private const STOCK_DEDUCT_STATUSES = ['Confirmed', 'Packed', 'Shipped', 'Delivered'];

    private const STOCK_RESTORE_STATUSES = ['Cancelled', 'Returned'];

    public function __construct(
        private readonly PhoneNumberService $phoneNumberService,
        private readonly StockService $stockService,
        private readonly SubscriptionService $subscriptionService,
        private readonly ActivityLogService $activityLogService,
    ) {
    }

    public function create(Business $business, array $data, User $user): Order
    {
        $this->subscriptionService->enforce($business, 'orders');

        return DB::transaction(function () use ($business, $data, $user): Order {
            $customer = $this->resolveCustomer($business, $data);
            [$preparedItems, $subtotal] = $this->prepareItems($business, $data['items'] ?? []);

            $discount = (float) ($data['discount'] ?? 0);
            $deliveryCharges = (float) ($data['delivery_charges'] ?? 0);
            $totalAmount = max(0, $subtotal - $discount + $deliveryCharges);

            $order = Order::create([
                'business_id' => $business->id,
                'customer_id' => $customer->id,
                'order_number' => 'PENDING-'.uniqid(),
                'order_date' => $data['order_date'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'delivery_charges' => $deliveryCharges,
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'remaining_amount' => $totalAmount,
                'payment_status' => 'Unpaid',
                'payment_method' => $data['payment_method'],
                'order_status' => $data['order_status'],
                'courier_id' => $data['courier_id'] ?? null,
                'tracking_number' => $data['tracking_number'] ?? null,
                'source_channel' => $data['source_channel'] ?? 'WhatsApp',
                'shipping_city' => $data['shipping_city'] ?? $customer->city,
                'shipping_address' => $data['shipping_address'] ?? $customer->address,
                'customer_note' => $data['customer_note'] ?? null,
                'admin_note' => $data['admin_note'] ?? null,
                'created_by' => $user->id,
            ]);

            $order->update([
                'order_number' => $this->buildOrderNumber($order),
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'purchase_price' => $item['purchase_price'],
                    'total' => $item['total'],
                ]);
            }

            OrderStatusHistory::create([
                'business_id' => $business->id,
                'order_id' => $order->id,
                'old_status' => null,
                'new_status' => $order->order_status,
                'note' => 'Order created.',
                'changed_by' => $user->id,
            ]);

            $order->load('items.product');

            if ($this->shouldDeductStock(null, $order->order_status)) {
                $this->stockService->deductForOrder($order, $user);
            }

            $paidAmount = min((float) ($data['paid_amount'] ?? 0), $order->total_amount);

            if ($paidAmount > 0) {
                Payment::create([
                    'business_id' => $business->id,
                    'order_id' => $order->id,
                    'payment_method' => $data['payment_method'],
                    'amount' => $paidAmount,
                    'notes' => 'Initial payment captured with order creation.',
                    'received_at' => now(),
                    'created_by' => $user->id,
                ]);

                $this->syncPaymentSummary($order);
            }

            $this->refreshCustomerMetrics($customer);

            $this->activityLogService->log(
                'order.created',
                "Order {$order->order_number} created.",
                $business,
                $user,
                ['order_id' => $order->id]
            );

            return $order->fresh([
                'customer',
                'items.product',
                'payments',
                'courier',
                'statusHistories.changedBy',
            ]);
        });
    }

    public function updateStatus(Order $order, array $data, User $user): Order
    {
        return DB::transaction(function () use ($order, $data, $user): Order {
            $order->loadMissing('items.product', 'customer');

            $oldStatus = $order->order_status;
            $newStatus = $data['order_status'];

            $order->update([
                'order_status' => $newStatus,
                'courier_id' => $data['courier_id'] ?? $order->courier_id,
                'tracking_number' => $data['tracking_number'] ?? $order->tracking_number,
                'admin_note' => $data['admin_note'] ?? $order->admin_note,
                'packed_by' => $newStatus === 'Packed' ? $user->id : $order->packed_by,
                'delivered_at' => $newStatus === 'Delivered' ? now() : $order->delivered_at,
                'cancelled_at' => in_array($newStatus, self::STOCK_RESTORE_STATUSES, true) ? now() : $order->cancelled_at,
            ]);

            OrderStatusHistory::create([
                'business_id' => $order->business_id,
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $data['note'] ?? $data['admin_note'] ?? null,
                'changed_by' => $user->id,
            ]);

            if ($this->shouldDeductStock($oldStatus, $newStatus)) {
                $this->stockService->deductForOrder($order, $user);
            }

            if ($this->shouldRestoreStock($oldStatus, $newStatus)) {
                $movementType = $newStatus === 'Returned' ? 'return' : 'adjustment';
                $this->stockService->restoreForOrder($order, $movementType, $user);
            }

            $this->refreshCustomerMetrics($order->customer);

            $this->activityLogService->log(
                'order.status_updated',
                "Order {$order->order_number} moved from {$oldStatus} to {$newStatus}.",
                $order->business,
                $user,
                ['order_id' => $order->id, 'old_status' => $oldStatus, 'new_status' => $newStatus]
            );

            return $order->fresh([
                'customer',
                'items.product',
                'payments',
                'courier',
                'statusHistories.changedBy',
            ]);
        });
    }

    public function syncPaymentSummary(Order $order): Order
    {
        $paidAmount = (float) $order->payments()->sum('amount');
        $remainingAmount = max(0, (float) $order->total_amount - $paidAmount);

        $order->update([
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'payment_status' => $this->resolvePaymentStatus($paidAmount, (float) $order->total_amount),
        ]);

        return $order->fresh();
    }

    public function recordPayment(Order $order, array $data, User $user): Payment
    {
        $payment = Payment::create([
            'business_id' => $order->business_id,
            'order_id' => $order->id,
            'payment_method' => $data['payment_method'],
            'amount' => $data['amount'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'payment_proof' => $data['payment_proof'] ?? null,
            'notes' => $data['notes'] ?? null,
            'received_at' => $data['received_at'] ?? now(),
            'created_by' => $user->id,
        ]);

        $this->syncPaymentSummary($order);

        $this->activityLogService->log(
            'order.payment_recorded',
            "Payment recorded against order {$order->order_number}.",
            $order->business,
            $user,
            ['order_id' => $order->id, 'payment_id' => $payment->id]
        );

        return $payment;
    }

    private function resolveCustomer(Business $business, array $data): Customer
    {
        if (! empty($data['customer_id'])) {
            return Customer::forBusiness($business->id)
                ->findOrFail($data['customer_id']);
        }

        $normalized = $this->phoneNumberService->normalize($data['customer_whatsapp_number']);

        return Customer::create([
            'business_id' => $business->id,
            'customer_name' => $data['customer_name'],
            'whatsapp_number' => $data['customer_whatsapp_number'],
            'whatsapp_normalized' => $normalized,
            'phone' => $data['customer_phone'] ?? null,
            'email' => $data['customer_email'] ?? null,
            'address' => $data['customer_address'] ?? null,
            'city' => $data['customer_city'] ?? null,
            'notes' => $data['customer_notes'] ?? null,
            'status' => 'active',
        ]);
    }

    private function prepareItems(Business $business, array $items): array
    {
        if ($items === []) {
            throw ValidationException::withMessages([
                'items' => 'At least one order item is required.',
            ]);
        }

        $productIds = collect($items)
            ->pluck('product_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $products = Product::forBusiness($business->id)
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $prepared = [];
        $subtotal = 0;

        foreach ($items as $index => $row) {
            $product = $products->get((int) $row['product_id']);

            if (! $product) {
                throw ValidationException::withMessages([
                    "items.$index.product_id" => 'The selected product is invalid.',
                ]);
            }

            $quantity = (int) ($row['quantity'] ?? 0);

            if ($quantity < 1) {
                throw ValidationException::withMessages([
                    "items.$index.quantity" => 'Quantity must be at least 1.',
                ]);
            }

            if ($quantity > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    "items.$index.quantity" => "Only {$product->stock_quantity} units are available for {$product->product_name}.",
                ]);
            }

            $price = (float) ($row['price'] ?? $product->sale_price);
            $total = $quantity * $price;

            $prepared[] = [
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'quantity' => $quantity,
                'price' => $price,
                'purchase_price' => (float) $product->purchase_price,
                'total' => $total,
            ];

            $subtotal += $total;
        }

        return [$prepared, $subtotal];
    }

    private function refreshCustomerMetrics(Customer $customer): void
    {
        $customer->update([
            'lifetime_value' => $customer->orders()
                ->whereNotIn('order_status', ['Cancelled', 'Returned'])
                ->sum('total_amount'),
        ]);
    }

    private function buildOrderNumber(Order $order): string
    {
        return 'ORD-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);
    }

    private function resolvePaymentStatus(float $paidAmount, float $totalAmount): string
    {
        if ($paidAmount <= 0) {
            return 'Unpaid';
        }

        if ($paidAmount >= $totalAmount) {
            return 'Paid';
        }

        return 'Partial';
    }

    private function shouldDeductStock(?string $oldStatus, string $newStatus): bool
    {
        return in_array($newStatus, self::STOCK_DEDUCT_STATUSES, true)
            && ! in_array($oldStatus, self::STOCK_DEDUCT_STATUSES, true);
    }

    private function shouldRestoreStock(?string $oldStatus, string $newStatus): bool
    {
        return in_array($oldStatus, self::STOCK_DEDUCT_STATUSES, true)
            && in_array($newStatus, self::STOCK_RESTORE_STATUSES, true);
    }
}
