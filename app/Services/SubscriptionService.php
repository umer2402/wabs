<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Subscription;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SubscriptionService
{
    public function current(Business $business): ?Subscription
    {
        return $business->subscriptions()
            ->with('plan')
            ->where('status', 'active')
            ->orderByDesc('end_date')
            ->first();
    }

    public function hasActiveSubscription(Business $business): bool
    {
        $subscription = $this->current($business);

        if (! $subscription || ! $subscription->end_date) {
            return false;
        }

        return $subscription->end_date->copy()->endOfDay()->greaterThanOrEqualTo(
            now($business->timezone ?: config('app.timezone'))
        );
    }

    public function usageForMonth(Business $business, string $resource, ?Carbon $at = null): int
    {
        $at ??= now($business->timezone ?: config('app.timezone'));
        $start = $at->copy()->startOfMonth();
        $end = $at->copy()->endOfMonth();

        return match ($resource) {
            'orders' => $business->orders()
                ->whereBetween('order_date', [$start->toDateString(), $end->toDateString()])
                ->count(),
            'products' => $business->products()->count(),
            'users' => $business->users()->count(),
            'whatsapp_messages' => $business->whatsappMessages()
                ->whereBetween('created_at', [$start, $end])
                ->count(),
            default => 0,
        };
    }

    public function limitFor(Business $business, string $resource): ?int
    {
        $subscription = $this->current($business);

        if (! $subscription) {
            return null;
        }

        return match ($resource) {
            'orders' => $subscription->orderLimit(),
            'products' => $subscription->productLimit(),
            'users' => $subscription->userLimit(),
            'whatsapp_messages' => $subscription->whatsappMessageLimit(),
            default => null,
        };
    }

    public function canCreate(Business $business, string $resource): bool
    {
        if (! $this->hasActiveSubscription($business)) {
            return false;
        }

        $limit = $this->limitFor($business, $resource);

        if ($limit === null) {
            return true;
        }

        return $this->usageForMonth($business, $resource) < $limit;
    }

    public function remaining(Business $business, string $resource): ?int
    {
        $limit = $this->limitFor($business, $resource);

        if ($limit === null) {
            return null;
        }

        return max(0, $limit - $this->usageForMonth($business, $resource));
    }

    public function enforce(Business $business, string $resource): void
    {
        if (! $this->hasActiveSubscription($business)) {
            throw ValidationException::withMessages([
                'subscription' => 'The current subscription is expired or inactive.',
            ]);
        }

        if ($this->canCreate($business, $resource)) {
            return;
        }

        throw ValidationException::withMessages([
            'subscription' => $this->limitReachedMessage($resource),
        ]);
    }

    public function limitReachedMessage(string $resource): string
    {
        return match ($resource) {
            'orders' => 'The monthly order limit has been reached for the current subscription.',
            'products' => 'The product limit has been reached for the current subscription.',
            'users' => 'The staff user limit has been reached for the current subscription.',
            'whatsapp_messages' => 'The monthly WhatsApp message limit has been reached for the current subscription.',
            default => 'The current subscription limit has been reached.',
        };
    }
}
