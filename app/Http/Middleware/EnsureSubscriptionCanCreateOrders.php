<?php

namespace App\Http\Middleware;

use App\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionCanCreateOrders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function __construct(
        private readonly SubscriptionService $subscriptionService,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $business = $request->attributes->get('currentBusiness') ?? $request->user()?->business;

        abort_unless($business, 403, 'Business context is not available.');

        if (! $this->subscriptionService->hasActiveSubscription($business)) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'The current subscription is expired or inactive.');
        }

        if (! $this->subscriptionService->canCreate($business, 'orders')) {
            return redirect()
                ->route('dashboard')
                ->with('error', $this->subscriptionService->limitReachedMessage('orders'));
        }

        return $next($request);
    }
}
